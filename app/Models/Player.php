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

    // Scope for filtering ranked games
    public function scopeRankedParticipants($query)
    {
        return $query->whereHas('game', function ($query) {
            $query->where('ranked', true);
        });
    }

    public function getTotalGamesAttribute(): int
    {
        return $this->participants()->count();
    }

    public function getTotalRankedGamesAttribute(): int
    {
        return $this->participants()->whereHas('game', function ($query) {
            $query->where('ranked', true);
        })->count();
    }

    public function getTotalScoreAttribute(): int
    {
        return $this->participants()->sum('gamescore');
    }

    public function getTotalRankedScoreAttribute(): int
    {
        return $this->participants()->whereHas('game', function ($query) {
            $query->where('ranked', true);
        })->sum('gamescore');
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

        $topPlayers->each(function ($player) use ($playerCounts) {
            $player->matches_played_together = $playerCounts->firstWhere('player_id', $player->id)->count;
        });

        return $topPlayers->sortByDesc('matches_played_together')->values();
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

        // Haal alle toernooien op waarin de speler heeft deelgenomen
        $tournaments = Tournament::orderBy('start_date', 'desc')->get();

        foreach ($tournaments as $tournament) {
            $tournamentStartMs = Carbon::parse($tournament->start_date)->timestamp * 1000;
            $tournamentEndMs = $tournament->end_date
                ? Carbon::parse($tournament->end_date)->timestamp * 1000
                : now()->timestamp * 1000;

            // Query om de totale score per speler op te halen in het toernooi
            $participantsQuery = Participant::with('player')
                ->select('player_id', DB::raw('SUM(gamescore) as total_score'))
                ->where('player_id', '!=', null) // Voorkomt fouten met lege spelers
                ->whereHas('game', function ($query) use ($tournamentStartMs, $tournamentEndMs) {
                    $query->where('ranked', true)
                        ->whereBetween('creation', [$tournamentStartMs, $tournamentEndMs]);
                });

            // Optioneel: Filter gediskwalificeerde spelers
            if (config('app.filter_disqualified_players', true)) {
                $participantsQuery->whereDoesntHave('player.disqualifications', function ($query) use ($tournament) {
                    $query->where('tournament_id', $tournament->id);
                });
            }

            // Haal alle spelers op en sorteer op score
            $rankedParticipants = $participantsQuery
                ->groupBy('player_id')
                ->orderByDesc('total_score')
                ->pluck('player_id')
                ->toArray();

            // Zoek de positie van de huidige speler in de lijst
            $rank = array_search($this->id, $rankedParticipants);

            // Bewaar de rang voor dit toernooi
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

    public function getAverageScoreAttribute()
    {
        return round($this->participants()->avg('gamescore'), 2);
    }

    public function getHighestRankedScoreAttribute()
    {
        return $this->participants()->whereHas('game', function ($query) {
            $query->where('ranked', true);
        })->max('gamescore');
    }

    public function getLowestRankedScoreAttribute()
    {
        return $this->participants()->whereHas('game', function ($query) {
            $query->where('ranked', true);
        })->min('gamescore');
    }

    public function getAverageRankedScoreAttribute()
    {
        return round($this->participants()->whereHas('game', function ($query) {
            $query->where('ranked', true);
        })->avg('gamescore'), 2);
    }

    public function getWinsAttribute()
    {
        return $this->participants()->where('playerplacement', 1)->count();
    }

    public function getRankedWinsAttribute()
    {
        return $this->participants()->whereHas('game', function ($query) {
            $query->where('ranked', true);
        })->where('playerplacement', 1)->count();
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
