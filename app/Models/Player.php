<?php

namespace App\Models;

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
        $playerCounts = Participant::query()
            ->select('player_id', DB::raw('COUNT(*) as count'))
            ->whereIn('game_id', $this->participants()->pluck('game_id'))
            ->where('player_id', '!=', $this->id)
            ->groupBy('player_id')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get();

        $playerIds = $playerCounts->pluck('player_id');

        $topPlayers = Player::whereIn('id', $playerIds)->get();

        foreach ($topPlayers as $player) {
            $player->matches_played_together = $playerCounts->firstWhere('player_id', $player->id)->count;
        }

        return $topPlayers;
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
}
