<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Player extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function participants(): HasMany
    {
        return $this->hasMany(Participant::class);
    }

    public function games(): BelongsToMany
    {
        return $this->belongsToMany(Game::class, 'participants');
    }

    public function disqualifications(): HasMany
    {
        return $this->hasMany(Disqualification::class);
    }

    public function getTotalGamesAttribute(): int
    {
        return $this->participants()->count();
    }

    public function getTotalRankedGamesAttribute(): int
    {
        return $this->participants()
            ->join('games', 'games.id', '=', 'participants.game_id')
            ->where('games.ranked', true)
            ->count();
    }

    public function getTotalScoreAttribute(): int
    {
        return $this->participants()->sum('gamescore');
    }

    public function getTotalRankedScoreAttribute(): int
    {
        return $this->participants()
            ->join('games', 'games.id', '=', 'participants.game_id')
            ->where('games.ranked', true)
            ->sum('participants.gamescore');
    }

    public function getTotalDurationAttribute(): string
    {
        $totalMilliseconds = $this->games()->sum('duration');
        return $this->formatDuration($totalMilliseconds);
    }

    public function getTotalRankedDurationAttribute(): string
    {
        $totalMilliseconds = $this->games()->where('ranked', true)->sum('duration');
        return $this->formatDuration($totalMilliseconds);
    }

    private function formatDuration($totalMilliseconds): string
    {
        $totalSeconds = $totalMilliseconds / 1000;

        $days = floor($totalSeconds / 86400);
        $hours = floor(($totalSeconds % 86400) / 3600);
        $minutes = floor(($totalSeconds % 3600) / 60);
        $seconds = $totalSeconds % 60;

        return ($days > 0 ? $days . 'd ' : '') . sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
    }

    public function getFrequentlyPlayedWithPlayersAttribute()
    {
        $playerCounts = $this->participants()
            ->join('participants as other_participants', 'participants.game_id', '=', 'other_participants.game_id')
            ->where('other_participants.player_id', '!=', $this->id)
            ->select('other_participants.player_id', DB::raw('COUNT(*) as count'))
            ->groupBy('other_participants.player_id')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get();

        $topPlayers = Player::whereIn('id', $playerCounts->pluck('player_id'))->get();

        foreach ($topPlayers as $player) {
            $player->matches_played_together = $playerCounts->firstWhere('player_id', $player->id)->count;
        }

        // Convert the collection to an array of objects
        $topPlayersArray = $topPlayers->all();

        // Sort the $topPlayers array based on matches_played_together in descending order
        usort($topPlayersArray, function($a, $b) {
            return $b->matches_played_together <=> $a->matches_played_together;
        });

        return $topPlayersArray;
    }

    public function getRankAttribute(): ?int
    {
        $rankedParticipants = Participant::select('player_id', DB::raw('SUM(gamescore) as total_score'))
            ->whereHas('game', function ($query) {
                $query->where('ranked', true);
            })
            ->groupBy('player_id')
            ->orderBy('total_score', 'desc')
            ->pluck('player_id')
            ->toArray();

        $rank = array_search($this->id, $rankedParticipants);

        return $rank !== false ? $rank + 1 : null;
    }

    public function getTournamentRanksAttribute(): array
    {
        $tournamentRanks = [];

        $tournaments = Tournament::orderBy('start_date', 'desc')->get();

        foreach ($tournaments as $tournament) {
            $rankedParticipants = Participant::select('player_id', DB::raw('SUM(gamescore) as total_score'))
                ->whereHas('game', function ($query) use ($tournament) {
                    $query->where('ranked', true)
                        ->whereBetween('creation', [
                            Carbon::parse($tournament->start_date)->timestamp * 1000,
                            $tournament->end_date ? Carbon::parse($tournament->end_date)->timestamp * 1000 : now()->timestamp * 1000,
                        ]);
                })
                ->whereDoesntHave('player.disqualifications', function ($query) use ($tournament) {
                    $query->where('tournament_id', $tournament->id);
                })
                ->groupBy('player_id')
                ->orderBy('total_score', 'desc')
                ->pluck('player_id')
                ->toArray();

            $rank = array_search($this->id, $rankedParticipants);

            $tournamentRanks[$tournament->name] = $rank !== false ? $rank + 1 : null;
        }

        return $tournamentRanks;
    }

    public function getHighestScoreAttribute()
    {
        return $this->participants()->max('gamescore');
    }

    public function getLowestScoreAttribute()
    {
        return $this->participants()->min('gamescore');
    }

    // Accessor voor de gemiddelde score
    public function getAverageScoreAttribute()
    {
        return round(Participant::where('player_id', $this->id)
            ->avg('gamescore'), 2);
    }

    // Accessor voor de hoogste score in een gerankte game
    public function getHighestRankedScoreAttribute()
    {
        return Participant::where('player_id', $this->id)
            ->whereHas('game', function ($query) {
                $query->where('ranked', true);
            })
            ->max('gamescore');
    }

    // Accessor voor de laagste score in een gerankte game
    public function getLowestRankedScoreAttribute()
    {
        return Participant::where('player_id', $this->id)
            ->whereHas('game', function ($query) {
                $query->where('ranked', true);
            })
            ->min('gamescore');
    }

    // Accessor voor de gemiddelde score in een gerankte game
    public function getAverageRankedScoreAttribute()
    {
        return round(Participant::where('player_id', $this->id)
            ->whereHas('game', function ($query) {
                $query->where('ranked', true);
            })
            ->avg('gamescore'), 2);
    }

    // Accessor voor totaal aantal gewonnen games
    public function getWinsAttribute()
    {
        return Participant::where('player_id', $this->id)
            ->where('playerplacement', 1)
            ->count();
    }

    // Accessor voor totaal aantal gewonnen gerankte games
    public function getRankedWinsAttribute()
    {
        return Participant::where('player_id', $this->id)
            ->where('playerplacement', 1)
            ->whereHas('game', function ($query) {
                $query->where('ranked', true);
            })
            ->count();
    }

    public function getTotalTilesLockedAttribute()
    {
        return $this->participants()->sum('totaltileslocked');
    }

    public function getTotalTilesStolenAttribute()
    {
        return $this->participants()->sum('totaltilesstolen');
    }

    public function getTotalTilesColouredAttribute()
    {
        return $this->participants()->sum('totaltitlescoloured');
    }

    public function getWinratioAttribute()
    {
        return $this->total_games > 0 ? round($this->wins / $this->total_games * 100, 2) : 0;
    }

    public function getRankedWinratioAttribute()
    {
        return $this->total_ranked_games > 0 ? round($this->ranked_wins / $this->total_ranked_games * 100, 2) : 0;
    }


}
