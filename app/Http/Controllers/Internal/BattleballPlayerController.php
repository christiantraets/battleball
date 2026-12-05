<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\Player;
use App\Models\Tournament;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BattleballPlayerController extends Controller
{
    public function rewind(Request $request, string $year, string $hotel, string $uniqueId): JsonResponse
    {
        $this->authorizeInternalRequest($request);

        $hotelModel = Hotel::query()->where('name', $this->hotelName($hotel))->firstOrFail();
        $player = Player::query()->where('hotel_id', $hotelModel->id)->where('habboId', $uniqueId)->firstOrFail();
        $start = Carbon::createFromDate((int) $year, 1, 1, 'UTC')->startOfDay();
        $end = $start->copy()->addYear();

        $stats = DB::table('participants')
            ->join('games', 'participants.game_id', '=', 'games.id')
            ->leftJoin('teams', 'participants.team_id', '=', 'teams.id')
            ->where('participants.player_id', $player->id)
            ->where('games.creation', '>=', $start->timestamp * 1000)
            ->where('games.creation', '<', $end->timestamp * 1000)
            ->whereNull('participants.deleted_at')
            ->whereNull('games.deleted_at')
            ->selectRaw('COUNT(*) as played')
            ->selectRaw('SUM(CASE WHEN teams.win = 1 THEN 1 ELSE 0 END) as wins')
            ->selectRaw('SUM(CASE WHEN teams.win = 0 THEN 1 ELSE 0 END) as losses')
            ->selectRaw('SUM(CASE WHEN games.ranked = 1 THEN 1 ELSE 0 END) as ranked_games')
            ->selectRaw('MAX(participants.gamescore) as best_score')
            ->first();

        return response()->json([
            'coverage' => 'partial',
            'played' => (int) $stats->played,
            'won' => (int) $stats->wins,
            'lost' => (int) $stats->losses,
            'unknownOutcome' => (int) $stats->played - (int) $stats->wins - (int) $stats->losses,
            'rankedGames' => (int) $stats->ranked_games,
            'bestScore' => $stats->best_score === null ? null : (int) $stats->best_score,
        ]);
    }

    public function show(Request $request, string $hotel, string $name, string $section): JsonResponse
    {
        abort_unless($section === 'battleball', 404);

        $this->authorizeInternalRequest($request);

        $hotelModel = Hotel::query()
            ->where('name', $this->hotelName($hotel))
            ->firstOrFail();

        $player = Player::query()
            ->where('hotel_id', $hotelModel->id)
            ->whereRaw('lower(name) = ?', [strtolower($name)])
            ->firstOrFail();

        $skipSeasonKeys = $this->skipSeasonKeys($request);

        $rankedStats = Tournament::query()
            ->orderBy('start_date')
            ->get()
            ->values()
            ->map(fn (Tournament $tournament, int $index) => $this->tournamentStat($player, $tournament, $index, $skipSeasonKeys))
            ->filter()
            ->values();

        $casualStat = in_array('casual', $skipSeasonKeys, true) ? null : $this->casualStat($player);

        return response()->json([
            'player' => [
                'habbo_id' => $player->habboId,
                'hotel' => strtolower($hotel),
                'name' => $player->name,
                'figure_string' => $player->figureString,
                'motto' => $player->motto,
                'member_since' => $this->dateString($player->memberSince),
                'last_active_at' => $this->dateTimeString($player->lastAccessTime),
            ],
            'stats' => $casualStat ? $rankedStats->push($casualStat) : $rankedStats,
        ]);
    }

    private function authorizeInternalRequest(Request $request): void
    {
        $token = config('services.internal.token');

        if (! $token) {
            return;
        }

        abort_unless(hash_equals($token, (string) $request->bearerToken()), 403);
    }

    private function tournamentStat(Player $player, Tournament $tournament, int $index, array $skipSeasonKeys): ?array
    {
        $seasonNumber = $this->seasonNumber($tournament, $index);
        $seasonKey = 'season-'.$seasonNumber;

        if (in_array($seasonKey, $skipSeasonKeys, true)) {
            return null;
        }

        if (! in_array($seasonNumber, [0, 1], true)) {
            return null;
        }

        $ranked = $this->rankedTournamentStats($player, $tournament);

        if (($ranked['total_games'] ?? 0) === 0) {
            return null;
        }

        $losses = max(0, ($ranked['total_games'] ?? 0) - ($ranked['wins'] ?? 0));

        return [
            'season_key' => $seasonKey,
            'season' => [
                'key' => $seasonKey,
                'name' => 'Ranked Season '.$seasonNumber,
                'status' => $this->seasonStatus($tournament),
                'starts_at' => $this->dateString($tournament->start_date),
                'ends_at' => $this->dateString($tournament->end_date),
            ],
            'rating' => (int) ($ranked['total_elo'] ?? 0),
            'peak_rating' => (int) ($ranked['highest_elo'] ?? $ranked['total_elo'] ?? 0),
            'rank' => $player->tournament_ranks[$tournament->name] ?? null,
            'wins' => (int) ($ranked['wins'] ?? 0),
            'losses' => $losses,
            'ranked_games' => (int) ($ranked['total_games'] ?? 0),
            'casual_games' => 0,
            'winrate' => (float) ($ranked['winratio'] ?? 0),
            'average_score' => (int) ($ranked['average_score'] ?? 0),
            'total_score' => (int) ($ranked['total_score'] ?? 0),
            'tiles_locked' => (int) ($ranked['tiles_locked'] ?? 0),
            'best_match_score' => $ranked['highest_score'] ? (int) $ranked['highest_score'] : null,
            'best_match_tiles' => $ranked['highest_tiles'] ? (int) $ranked['highest_tiles'] : null,
            'mode_breakdown' => [
                [
                    'mode' => 'Ranked',
                    'games' => (int) ($ranked['total_games'] ?? 0),
                    'winrate' => number_format((float) ($ranked['winratio'] ?? 0), 1).'%',
                    'average_score' => (int) ($ranked['average_score'] ?? 0),
                ],
            ],
        ];
    }

    private function casualStat(Player $player): ?array
    {
        $stat = DB::table('participants')
            ->join('games', 'participants.game_id', '=', 'games.id')
            ->leftJoin('teams', 'participants.team_id', '=', 'teams.id')
            ->where('participants.player_id', $player->id)
            ->where('games.ranked', false)
            ->whereNull('participants.deleted_at')
            ->whereNull('games.deleted_at')
            ->selectRaw('
                COUNT(*) as total_games,
                SUM(CASE WHEN teams.win = 1 THEN 1 ELSE 0 END) as wins,
                AVG(participants.gamescore) as average_score,
                SUM(participants.gamescore) as total_score,
                SUM(participants.totaltileslocked) as tiles_locked,
                MAX(participants.gamescore) as best_match_score,
                MAX(participants.totaltileslocked) as best_match_tiles
            ')
            ->first();

        if (! $stat || (int) $stat->total_games === 0) {
            return null;
        }

        $games = (int) $stat->total_games;
        $wins = (int) $stat->wins;
        $losses = max(0, $games - $wins);
        $winrate = $games > 0 ? round($wins / $games * 100, 2) : 0;
        $averageScore = (int) round((float) $stat->average_score);

        return [
            'season_key' => 'casual',
            'season' => [
                'key' => 'casual',
                'name' => 'Casual Play',
                'status' => 'casual',
                'starts_at' => null,
                'ends_at' => null,
            ],
            'rating' => null,
            'peak_rating' => null,
            'rank' => null,
            'wins' => $wins,
            'losses' => $losses,
            'ranked_games' => 0,
            'casual_games' => $games,
            'winrate' => $winrate,
            'average_score' => $averageScore,
            'total_score' => (int) $stat->total_score,
            'tiles_locked' => (int) $stat->tiles_locked,
            'best_match_score' => $stat->best_match_score ? (int) $stat->best_match_score : null,
            'best_match_tiles' => $stat->best_match_tiles ? (int) $stat->best_match_tiles : null,
            'mode_breakdown' => [
                [
                    'mode' => 'Casual',
                    'games' => $games,
                    'winrate' => number_format($winrate, 1).'%',
                    'average_score' => $averageScore,
                ],
            ],
        ];
    }

    private function rankedTournamentStats(Player $player, Tournament $tournament): array
    {
        $startMs = Carbon::parse($tournament->start_date)->startOfDay()->timestamp * 1000;
        $endMs = $tournament->end_date
            ? Carbon::parse($tournament->end_date)->endOfDay()->timestamp * 1000
            : now()->endOfDay()->timestamp * 1000;

        $stat = DB::table('participants')
            ->join('games', 'participants.game_id', '=', 'games.id')
            ->leftJoin('teams', 'participants.team_id', '=', 'teams.id')
            ->where('participants.player_id', $player->id)
            ->where('games.ranked', true)
            ->whereBetween('games.creation', [$startMs, $endMs])
            ->whereNull('participants.deleted_at')
            ->whereNull('games.deleted_at')
            ->selectRaw('
                COUNT(*) as total_games,
                SUM(CASE WHEN teams.win = 1 THEN 1 ELSE 0 END) as wins,
                SUM(participants.gamescore) as total_score,
                AVG(participants.gamescore) as average_score,
                MAX(participants.gamescore) as highest_score,
                MIN(participants.gamescore) as lowest_score,
                SUM(participants.totaltileslocked) as tiles_locked,
                MAX(participants.totaltileslocked) as highest_tiles,
                SUM(participants.ratingadjustment) as adjustment_sum,
                MAX(participants.ratingadjustment) as highest_adjustment
            ')
            ->first();

        $games = (int) ($stat->total_games ?? 0);
        $wins = (int) ($stat->wins ?? 0);
        $usesElo = $this->usesElo($tournament);
        $rating = $usesElo
            ? 1000 + (int) ($stat->adjustment_sum ?? 0) + $player->statCorrection('elo', $tournament->id)
            : (int) ($stat->total_score ?? 0);
        $peakRating = $usesElo
            ? ($stat->highest_adjustment !== null ? 1000 + (int) $stat->highest_adjustment : $rating)
            : ($stat->highest_score !== null ? (int) $stat->highest_score : $rating);

        return [
            'total_games' => $games,
            'wins' => $wins,
            'winratio' => $games > 0 ? round($wins / $games * 100, 2) : 0,
            'total_score' => (int) ($stat->total_score ?? 0),
            'average_score' => $games > 0 ? (int) round((float) $stat->average_score) : 0,
            'highest_score' => $stat->highest_score ? (int) $stat->highest_score : null,
            'lowest_score' => $stat->lowest_score ? (int) $stat->lowest_score : null,
            'total_elo' => $rating,
            'highest_elo' => $peakRating,
            'tiles_locked' => (int) ($stat->tiles_locked ?? 0),
            'highest_tiles' => $stat->highest_tiles ? (int) $stat->highest_tiles : null,
        ];
    }

    private function seasonNumber(Tournament $tournament, int $index): int
    {
        if (preg_match('/season\s*([01])/i', $tournament->name, $matches)) {
            return (int) $matches[1];
        }

        return $index;
    }

    private function seasonStatus(Tournament $tournament): string
    {
        $now = now();

        if (Carbon::parse($tournament->start_date)->lte($now) && (! $tournament->end_date || Carbon::parse($tournament->end_date)->gte($now))) {
            return 'active';
        }

        return 'archived';
    }

    private function usesElo(Tournament $tournament): bool
    {
        return Carbon::parse($tournament->start_date)->gte(Carbon::parse('2025-03-21'));
    }

    private function dateString(mixed $value): ?string
    {
        return $value ? Carbon::parse($value)->toDateString() : null;
    }

    private function skipSeasonKeys(Request $request): array
    {
        return collect(explode(',', (string) $request->query('skip_seasons', '')))
            ->map(fn (string $season) => trim($season))
            ->filter()
            ->values()
            ->all();
    }

    private function dateTimeString(mixed $value): ?string
    {
        return $value ? Carbon::parse($value)->toISOString() : null;
    }

    private function hotelName(string $hotel): string
    {
        return match (strtolower($hotel)) {
            'br', 'com.br' => '.com.br',
            'es' => '.es',
            default => '.com',
        };
    }
}
