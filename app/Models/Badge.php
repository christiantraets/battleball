<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Badge extends Model
{
    protected  $primaryKey = 'code';
    public $incrementing = false;

    public function players()
    {
        return $this->belongsToMany(Player::class, 'player_badges', 'badge_code', 'player_id');
    }
}
