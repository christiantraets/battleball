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
            "https://habbobae.com/{$code}.gif",
            "https://habbobae.com/{$code}.png",
        ];

        foreach ($remoteUrls as $url) {
            $headers = @get_headers($url);
            if ($headers && strpos($headers[0], '200') !== false) {
                return $url;
            }
        }

        // Lokale fallback
        return asset('assets/images/denied.gif');
    }


}
