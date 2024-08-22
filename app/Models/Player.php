<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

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

    // Een player kan aan meerdere games deelnemen
    public function games(): BelongsToMany
    {
        return $this->belongsToMany(Game::class, 'participants');
    }

    // Accessor voor totale score
    public function getTotalScoreAttribute()
    {
        return $this->participants->sum('gamescore');
    }

    // Accesor voor totale ranked score (score van games met ranked)
    public function getTotalRankedScoreAttribute()
    {
        return $this->participants->where('game.ranked', true)->sum('gamescore');
    }


    // accessor voor totale duur
    public function getTotalDurationAttribute()
    {
        return $this->games->sum('duration');
    }




}
