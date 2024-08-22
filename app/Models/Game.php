<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Http;

class Game extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    // Een game heeft meerdere participants
    public function participants(): HasMany
    {
        return $this->hasMany(Participant::class);
    }

    // Via de participants is een game gekoppeld aan meerdere players
    public function players(): BelongsToMany
    {
        return $this->belongsToMany(Player::class, 'participants');
    }

    // Een game heeft een map
    public function map()
    {
        return $this->belongsTo(Map::class);
    }

    // Een game heeft meerder teams
    public function teams()
    {
        return $this->hasMany(Team::class);
    }

}
