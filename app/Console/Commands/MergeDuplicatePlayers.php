<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class MergeDuplicatePlayers extends Command
{
    protected $signature = 'players:merge-duplicates {--dry-run : Show what would be merged without writing changes}';

    protected $description = 'Merge duplicate players and move related data to a single keeper player per identity.';

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');

        $this->info($dryRun
            ? 'Running in dry-run mode. No data will be changed.'
            : 'Merging duplicate players.'
        );

        $stats = [
            'groups' => 0,
            'players_merged' => 0,
            'participants_moved' => 0,
            'participants_removed' => 0,
            'disqualifications_moved' => 0,
            'disqualifications_removed' => 0,
            'corrections_moved' => 0,
            'corrections_removed' => 0,
            'badges_moved' => 0,
            'players_deleted' => 0,
        ];

        foreach (['bouncerPlayerId', 'habboId'] as $column) {
            $groups = DB::table('players')
                ->select($column)
                ->whereNotNull($column)
                ->groupBy($column)
                ->havingRaw('COUNT(*) > 1')
                ->pluck($column);

            if ($groups->isEmpty()) {
                $this->line("No duplicate groups found by {$column}.");
                continue;
            }

            foreach ($groups as $value) {
                $stats['groups']++;
                $this->line("Merging duplicate group by {$column}={$value}");

                if ($dryRun) {
                    $players = DB::table('players')
                        ->where($column, $value)
                        ->orderByRaw('CASE WHEN deleted_at IS NULL THEN 0 ELSE 1 END')
                        ->orderByDesc('updated_at')
                        ->orderBy('id')
                        ->get([
                            'id',
                            'name',
                            'habboId',
                            'bouncerPlayerId',
                            'figureString',
                            'motto',
                            'memberSince',
                            'selected_badge_code',
                            'hotel_id',
                            'lastAccessTime',
                            'deleted_at',
                            'updated_at',
                        ]);

                    $keeper = $players->first();
                    $this->line("  Keeper: {$keeper->id} ({$keeper->name})");
                    $simulatedState = [];

                    foreach ($players->slice(1) as $duplicate) {
                        $this->line("  Duplicate: {$duplicate->id} ({$duplicate->name})");
                        $this->simulateMergeIntoKeeper($keeper, $duplicate, $stats, $simulatedState);
                        $stats['players_merged']++;
                        $stats['players_deleted']++;
                    }

                    continue;
                }

                DB::transaction(function () use ($column, $value, &$stats) {
                    $players = DB::table('players')
                        ->where($column, $value)
                        ->orderByRaw('CASE WHEN deleted_at IS NULL THEN 0 ELSE 1 END')
                        ->orderByDesc('updated_at')
                        ->orderBy('id')
                        ->get();

                    if ($players->count() < 2) {
                        return;
                    }

                    $keeper = $players->first();

                    foreach ($players->slice(1) as $duplicate) {
                        $this->mergePlayerIntoKeeper($keeper, $duplicate, $stats);
                        $stats['players_merged']++;
                    }
                });
            }
        }

        $this->newLine();
        $this->info('Merge complete.');
        $this->table(
            ['Metric', 'Count'],
            collect($stats)->map(fn ($count, $metric) => [$metric, (string) $count])->values()->all()
        );

        if ($dryRun) {
            $this->warn('Dry-run only. Re-run without --dry-run to apply.');
        }

        return self::SUCCESS;
    }

    private function mergePlayerIntoKeeper(object &$keeper, object $duplicate, array &$stats): void
    {
        if ($keeper->id === $duplicate->id) {
            return;
        }

        $keeperUpdate = [
            'name' => $keeper->name ?: $duplicate->name,
            'habboId' => $keeper->habboId ?: $duplicate->habboId,
            'bouncerPlayerId' => $keeper->bouncerPlayerId ?: $duplicate->bouncerPlayerId,
            'figureString' => $keeper->figureString ?: $duplicate->figureString,
            'motto' => $keeper->motto ?: $duplicate->motto,
            'memberSince' => $keeper->memberSince ?: $duplicate->memberSince,
            'selected_badge_code' => $keeper->selected_badge_code ?: $duplicate->selected_badge_code,
            'hotel_id' => $keeper->hotel_id ?: $duplicate->hotel_id,
            'lastAccessTime' => $this->maxDateTime($keeper->lastAccessTime, $duplicate->lastAccessTime),
            'updated_at' => now(),
        ];

        DB::table('players')->where('id', $keeper->id)->update($keeperUpdate);
        $keeper = (object) array_merge((array) $keeper, $keeperUpdate);

        $duplicateParticipants = DB::table('participants')
            ->where('player_id', $duplicate->id)
            ->get(['id', 'game_id', 'playerId']);

        foreach ($duplicateParticipants as $participant) {
            $keeperParticipantExists = DB::table('participants')
                ->where('player_id', $keeper->id)
                ->where('game_id', $participant->game_id)
                ->where('playerId', $participant->playerId)
                ->exists();

            if ($keeperParticipantExists) {
                DB::table('participants')->where('id', $participant->id)->delete();
                $stats['participants_removed']++;
                continue;
            }

            DB::table('participants')
                ->where('id', $participant->id)
                ->update(['player_id' => $keeper->id]);
            $stats['participants_moved']++;
        }

        $duplicateDisqualifications = DB::table('disqualifications')
            ->where('player_id', $duplicate->id)
            ->get(['id', 'tournament_id']);

        foreach ($duplicateDisqualifications as $disqualification) {
            $keeperDisqualificationExists = DB::table('disqualifications')
                ->where('player_id', $keeper->id)
                ->where('tournament_id', $disqualification->tournament_id)
                ->exists();

            if ($keeperDisqualificationExists) {
                DB::table('disqualifications')->where('id', $disqualification->id)->delete();
                $stats['disqualifications_removed']++;
                continue;
            }

            DB::table('disqualifications')
                ->where('id', $disqualification->id)
                ->update(['player_id' => $keeper->id]);
            $stats['disqualifications_moved']++;
        }

        $duplicateCorrections = DB::table('player_stat_corrections')
            ->where('player_id', $duplicate->id)
            ->get(['id', 'tournament_id', 'type', 'value', 'note']);

        foreach ($duplicateCorrections as $correction) {
            $keeperCorrectionExists = DB::table('player_stat_corrections')
                ->where('player_id', $keeper->id)
                ->where('tournament_id', $correction->tournament_id)
                ->where('type', $correction->type)
                ->where('value', $correction->value)
                ->where(function ($query) use ($correction) {
                    if ($correction->note === null) {
                        $query->whereNull('note');
                    } else {
                        $query->where('note', $correction->note);
                    }
                })
                ->exists();

            if ($keeperCorrectionExists) {
                DB::table('player_stat_corrections')->where('id', $correction->id)->delete();
                $stats['corrections_removed']++;
                continue;
            }

            DB::table('player_stat_corrections')
                ->where('id', $correction->id)
                ->update(['player_id' => $keeper->id]);
            $stats['corrections_moved']++;
        }

        $duplicateBadges = DB::table('player_badges')
            ->where('player_id', $duplicate->id)
            ->get(['badge_code', 'created_at', 'updated_at']);

        foreach ($duplicateBadges as $badge) {
            DB::table('player_badges')->insertOrIgnore([
                'player_id' => $keeper->id,
                'badge_code' => $badge->badge_code,
                'created_at' => $badge->created_at,
                'updated_at' => $badge->updated_at,
            ]);
            $stats['badges_moved']++;
        }

        DB::table('player_badges')->where('player_id', $duplicate->id)->delete();

        DB::table('players')->where('id', $duplicate->id)->delete();
        $stats['players_deleted']++;
    }

    private function simulateMergeIntoKeeper(object &$keeper, object $duplicate, array &$stats, array &$state): void
    {
        if ($keeper->id === $duplicate->id) {
            return;
        }

        $keeperUpdate = [
            'name' => $keeper->name ?: $duplicate->name,
            'habboId' => $keeper->habboId ?: $duplicate->habboId,
            'bouncerPlayerId' => $keeper->bouncerPlayerId ?: $duplicate->bouncerPlayerId,
            'figureString' => $keeper->figureString ?: $duplicate->figureString,
            'motto' => $keeper->motto ?: $duplicate->motto,
            'memberSince' => $keeper->memberSince ?: $duplicate->memberSince,
            'selected_badge_code' => $keeper->selected_badge_code ?: $duplicate->selected_badge_code,
            'hotel_id' => $keeper->hotel_id ?: $duplicate->hotel_id,
            'lastAccessTime' => $this->maxDateTime($keeper->lastAccessTime, $duplicate->lastAccessTime),
        ];

        $keeper = (object) array_merge((array) $keeper, $keeperUpdate);
        $this->initializeKeeperState($keeper->id, $state);

        $duplicateParticipants = DB::table('participants')
            ->where('player_id', $duplicate->id)
            ->get(['game_id', 'playerId']);

        foreach ($duplicateParticipants as $participant) {
            $participantKey = "{$participant->game_id}|{$participant->playerId}";
            if (isset($state[$keeper->id]['participants'][$participantKey])) {
                $stats['participants_removed']++;
                continue;
            }

            $state[$keeper->id]['participants'][$participantKey] = true;
            $stats['participants_moved']++;
        }

        $duplicateDisqualifications = DB::table('disqualifications')
            ->where('player_id', $duplicate->id)
            ->pluck('tournament_id');

        foreach ($duplicateDisqualifications as $tournamentId) {
            if (isset($state[$keeper->id]['disqualifications'][$tournamentId])) {
                $stats['disqualifications_removed']++;
                continue;
            }

            $state[$keeper->id]['disqualifications'][$tournamentId] = true;
            $stats['disqualifications_moved']++;
        }

        $duplicateCorrections = DB::table('player_stat_corrections')
            ->where('player_id', $duplicate->id)
            ->get(['tournament_id', 'type', 'value', 'note']);

        foreach ($duplicateCorrections as $correction) {
            $correctionKey = implode('|', [
                $correction->tournament_id,
                $correction->type,
                (string) $correction->value,
                $correction->note ?? '__NULL__',
            ]);

            if (isset($state[$keeper->id]['corrections'][$correctionKey])) {
                $stats['corrections_removed']++;
                continue;
            }

            $state[$keeper->id]['corrections'][$correctionKey] = true;
            $stats['corrections_moved']++;
        }

        $duplicateBadges = DB::table('player_badges')
            ->where('player_id', $duplicate->id)
            ->pluck('badge_code');

        foreach ($duplicateBadges as $badgeCode) {
            if (isset($state[$keeper->id]['badges'][$badgeCode])) {
                continue;
            }

            $state[$keeper->id]['badges'][$badgeCode] = true;
            $stats['badges_moved']++;
        }
    }

    private function initializeKeeperState(string $keeperId, array &$state): void
    {
        if (isset($state[$keeperId])) {
            return;
        }

        $participants = DB::table('participants')
            ->where('player_id', $keeperId)
            ->get(['game_id', 'playerId']);

        $participantKeys = [];
        foreach ($participants as $participant) {
            $participantKeys["{$participant->game_id}|{$participant->playerId}"] = true;
        }

        $disqualifications = DB::table('disqualifications')
            ->where('player_id', $keeperId)
            ->pluck('tournament_id')
            ->flip()
            ->map(fn () => true)
            ->all();

        $corrections = DB::table('player_stat_corrections')
            ->where('player_id', $keeperId)
            ->get(['tournament_id', 'type', 'value', 'note']);

        $correctionKeys = [];
        foreach ($corrections as $correction) {
            $correctionKeys[implode('|', [
                $correction->tournament_id,
                $correction->type,
                (string) $correction->value,
                $correction->note ?? '__NULL__',
            ])] = true;
        }

        $badges = DB::table('player_badges')
            ->where('player_id', $keeperId)
            ->pluck('badge_code')
            ->flip()
            ->map(fn () => true)
            ->all();

        $state[$keeperId] = [
            'participants' => $participantKeys,
            'disqualifications' => $disqualifications,
            'corrections' => $correctionKeys,
            'badges' => $badges,
        ];
    }

    private function maxDateTime($a, $b)
    {
        if (empty($a)) {
            return $b;
        }

        if (empty($b)) {
            return $a;
        }

        return $a >= $b ? $a : $b;
    }
}
