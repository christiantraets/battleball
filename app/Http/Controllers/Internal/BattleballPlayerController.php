<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\Player;
use App\Models\Tournament;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BattleballPlayerController extends Controller
{
    public function show(Request $request, string $hotel, string $name, string $section): JsonResponse
    {
        abort_unless($section === 'battleball', 404);

        $this->authorizeInternalRequest($request);

        $player = Player::query()
            ->whereRaw('lower(name) = ?', [strtolower($name)])
            ->firstOrFail();

        $stats = Tournament::query()
            ->orderByDesc('start_date')
            ->get()
            ->map(fn (Tournament $tournament) => $this->tournamentStat($player, $tournament))
            ->filter()
            ->values();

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
            'stats' => $stats,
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

    private function tournamentStat(Player $player, Tournament $tournament): ?array
    {
        $ranked = $player->getRankedStatisticsForTournament($tournament);

        if (($ranked['total_games'] ?? 0) === 0) {
            return null;
        }

        $seasonKey = 'tournament-'.$tournament->id;
        $rank = $player->tournament_ranks[$tournament->name] ?? null;
        $losses = max(0, ($ranked['total_games'] ?? 0) - ($ranked['wins'] ?? 0));

        return [
            'season_key' => $seasonKey,
            'season' => [
                'key' => $seasonKey,
                'name' => $tournament->name,
                'status' => $this->seasonStatus($tournament),
                'starts_at' => $this->dateString($tournament->start_date),
                'ends_at' => $this->dateString($tournament->end_date),
            ],
            'rating' => (int) ($ranked['total_elo'] ?? 0),
            'peak_rating' => (int) ($ranked['highest_elo'] ?? $ranked['total_elo'] ?? 0),
            'rank' => $rank ? (int) $rank : null,
            'wins' => (int) ($ranked['wins'] ?? 0),
            'losses' => $losses,
            'ranked_games' => (int) ($ranked['total_games'] ?? 0),
            'casual_games' => 0,
            'winrate' => (float) ($ranked['winratio'] ?? 0),
            'average_score' => (int) ($ranked['average_score'] ?? 0),
            'total_score' => (int) ($ranked['total_score'] ?? 0),
            'tiles_locked' => (int) $player->total_tiles_locked,
            'best_match_score' => $ranked['highest_score'] ? (int) $ranked['highest_score'] : null,
            'best_match_tiles' => null,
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

    private function seasonStatus(Tournament $tournament): string
    {
        $now = now();

        if (Carbon::parse($tournament->start_date)->lte($now) && (! $tournament->end_date || Carbon::parse($tournament->end_date)->gte($now))) {
            return 'active';
        }

        return 'archived';
    }

    private function dateString(mixed $value): ?string
    {
        return $value ? Carbon::parse($value)->toDateString() : null;
    }

    private function dateTimeString(mixed $value): ?string
    {
        return $value ? Carbon::parse($value)->toISOString() : null;
    }
}
