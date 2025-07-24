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

    public function image(): string
    {
        $basePath = public_path('assets/badges/');
        $baseUrl = asset('assets/badges/');

        if (file_exists("https://habbobae.com/{$this->code}.gif")) {
            return "https://habbobae.com/{$this->code}.gif";
        }

        if (file_exists("https://habbobae.com/{$this->code}.png")) {
            return "https://habbobae.com/{$this->code}.png";
        }

        // Fallback afbeelding
        return asset('assets/images/denied.gif');
    }


}
