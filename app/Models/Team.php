<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Team extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    // Een team heeft meerdere participants
    public function participants()
    {
        return $this->hasMany(Participant::class);
    }

    // Een team hoort bij één game
    public function game()
    {
        return $this->belongsTo(Game::class);
    }


}
