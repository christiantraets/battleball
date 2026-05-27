<?php

namespace App\Livewire;

use App\Models\Player;
use App\Models\Tournament;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class PlayerStatsSummary extends Component
{
    public string $playerId;

    public function placeholder()
    {
        return <<<'HTML'
        <div class="card yellow mb-3">
            <div class="card-body">
                <h4 class="card-title">Statistics</h4>
                <div class="loading-overlay-active">
                    <img src="assets/images/progress_habbos.gif" alt="Loading" style="width: 100px;">
                </div>
            </div>
        </div>
        HTML;
    }

    public function render()
    {
        $stats = Cache::remember(
            "player-stats-summary:{$this->playerId}",
            now()->addMinutes(10),
            fn () => $this->buildStats()
        );

        return view('livewire.player-stats-summary', $stats);
    }

    private function buildStats(): array
    {
        $player = Player::findOrFail($this->playerId);
        $latestTournament = Tournament::orderByDesc('start_date')->first();

        return [
            'latestRankedStats' => $latestTournament
                ? $this->getLatestRankedStats($latestTournament)
                : null,
            'totalGames' => $player->participants()->count(),
            'totalScore' => $player->participants()->sum('gamescore'),
            'totalDuration' => $this->formatDuration(
                $player->games()->sum('duration')
            ),
            'frequentlyPlayedWithPlayers' => $player->frequently_played_with_players,
        ];
    }

    private function getLatestRankedStats(Tournament $tournament): array
    {
        $startMs = Carbon::parse($tournament->start_date)->startOfDay()->timestamp * 1000;
        $endMs = $tournament->end_date
            ? Carbon::parse($tournament->end_date)->endOfDay()->timestamp * 1000
            : now()->endOfDay()->timestamp * 1000;

        $summary = DB::table('participants')
            ->join('games', 'participants.game_id', '=', 'games.id')
            ->where('participants.player_id', $this->playerId)
            ->where('games.ranked', true)
            ->whereBetween('games.creation', [$startMs, $endMs])
            ->whereNull('participants.deleted_at')
            ->whereNull('games.deleted_at')
            ->selectRaw('COUNT(*) as total_games, COALESCE(SUM(games.duration), 0) as total_duration')
            ->first();

        return [
            'total_games' => (int) $summary->total_games,
            'total_duration' => $this->formatDuration((int) $summary->total_duration),
            'total_elo' => $this->getTournamentScore($tournament, $startMs, $endMs),
        ];
    }

    private function getTournamentScore(Tournament $tournament, int $startMs, int $endMs): int
    {
        if ($tournament->start_date >= '2025-03-21') {
            $adjustment = DB::table('participants')
                ->join('games', 'participants.game_id', '=', 'games.id')
                ->where('participants.player_id', $this->playerId)
                ->where('games.ranked', true)
                ->whereBetween('games.creation', [$startMs, $endMs])
                ->whereNotNull('participants.ratingadjustment')
                ->whereNull('participants.deleted_at')
                ->whereNull('games.deleted_at')
                ->sum('participants.ratingadjustment');

            $correction = DB::table('player_stat_corrections')
                ->where('player_id', $this->playerId)
                ->where('tournament_id', $tournament->id)
                ->where('type', 'elo')
                ->sum('value');

            return 1000 + $adjustment + $correction;
        }

        return (int) DB::table('participants')
            ->join('games', 'participants.game_id', '=', 'games.id')
            ->where('participants.player_id', $this->playerId)
            ->where('games.ranked', true)
            ->whereBetween('games.creation', [$startMs, $endMs])
            ->whereNull('participants.deleted_at')
            ->whereNull('games.deleted_at')
            ->sum('participants.gamescore');
    }

    private function formatDuration(int $totalMilliseconds): string
    {
        $totalSeconds = $totalMilliseconds / 1000;

        $days = floor($totalSeconds / 86400);
        $hours = floor(($totalSeconds % 86400) / 3600);
        $minutes = floor(($totalSeconds % 3600) / 60);
        $seconds = $totalSeconds % 60;

        return ($days > 0 ? $days . 'd ' : '') . sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
    }
}
