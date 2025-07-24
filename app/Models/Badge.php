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
        $code = $this->code;

        $remoteUrls = [
            "https://habbobase.com/assets/badges/{$code}.gif",
            "https://habbobase.com/assets/badges/{$code}.png",
        ];

        foreach ($remoteUrls as $url) {
            $headers = @get_headers($url);
            if ($headers && str_contains($headers[0], '200')) {
                return $url;
            }
        }

        // Lokale fallback
        return asset('assets/images/denied.gif');
    }


}
