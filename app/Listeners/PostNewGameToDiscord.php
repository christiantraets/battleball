<?php

namespace App\Listeners;

use App\Events\NewGameAdded;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PostNewGameToDiscord
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(NewGameAdded $event)
    {
        $game = $event->game;

        // Check if the game has already been posted to Discord
        if (Cache::has("discord_posted_{$game->id}")) {
            return; // Don't post again if already posted
        }

        $gameId = substr($game->id, 0, 8);
        $participants = $game->teams->map(function($team) {
            return $team->participants;
        })->map(function($participants) {
            return $participants->count();
        })->implode(' vs ');

        // Image URL from the map (ensure this is a publicly accessible URL)
        $imageUrl = 'https://battleballrebound.com/' . $game->map->image;

        // Verstuur naar Discord via de webhook
        $webhookUrl = 'https://discord.com/api/webhooks/1293133416916586517/ZpoxDx_VEr_L51HXGvudSdscxDPZ32rOIv-_S5Q83rJtBpewvgjC1EIYmdC9UJXnq4nb';

        // Embed message content with image, footer, and timestamp
        $embed = [
            'title' => 'New match played!',
            'url' => "https://battleballrebound.com/match/{$game->id}", // Link to view the match
            'color' => 16711680, // Color for the embed (hex converted to decimal)
            'fields' => [
                [
                    'name' => '**Match ID**',
                    'value' => $gameId,
                    'inline' => true
                ],
                [
                    'name' => '**Arena**',
                    'value' => $game->map->name,
                    'inline' => true
                ],
                [
                    'name' => '**Teams**',
                    'value' => $game->teams->count(),
                    'inline' => true
                ],
                [
                    'name' => '**Team Composition**',
                    'value' => $participants,
                    'inline' => true
                ],
                [
                    'name' => '**Datetime Added**',
                    'value' => $game->created_at->format('d-m-Y H:i'),
                    'inline' => false // This field will start a new line
                ]
            ],
            // Thumbnail for the map image (this places the image on the right)
            'thumbnail' => [
                'url' => $imageUrl, // Link to the map image
            ],
            // Adding a footer with a timestamp
            'footer' => [
                'text' => 'Data by BattleballRebound.com',
            ],
            'timestamp' => now()->toIso8601String(),
        ];

        try {
            Http::post($webhookUrl, [
                'embeds' => [$embed]
            ]);

            // Store in cache that the game has been posted to Discord
            Cache::put("discord_posted_{$game->id}", true, now()->addHours(1)); // Adjust the cache duration as needed

        } catch (\Exception $e) {
            Log::error('Failed to send message to Discord: ' . $e->getMessage());
        }
    }
}
