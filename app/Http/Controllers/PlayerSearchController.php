<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use App\Models\Hotel;
use App\Models\Player;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PlayerSearchController extends Controller
{
    public function form()
    {
        return view('player-search'); // i.p.v. 'players.search'
    }

    public function handle(Request $request)
    {
        $request->validate([
            'name' => 'required|string|min:2|max:32',
        ]);

        $ip = $request->ip();
        $key = 'search_attempts_'.$ip;

        if (Cache::get($key, 0) >= 5) {
            Log::warning("Rate limit exceeded for IP {$ip}");

            return redirect()->back()->withErrors([
                'throttle' => 'Too many attempts. Please try again later.',
            ]);
        }

        Cache::put($key, Cache::get($key, 0) + 1, now()->addMinutes(1));

        $name = trim($request->input('name'));

        // 🔄 Stap 1: haal API-data op
        $url = config('app.hotel_url')."/api/public/users?name={$name}";
        $response = Http::get($url);

        if (! $response->successful()) {
            return redirect()->back()->with('error', 'Habbo not found or profile is private.');
        }

        $data = $response->json();

        if (! isset($data['name'])) {
            return redirect()->back()->with('error', 'Invalid response from Habbo API.');
        }

        $player = Player::where('habboId', $data['uniqueId'])->first();

        if (! $player) {
            $player = Player::where('name', $data['name'])->first();
        }

        $playerData = [
            'name' => $data['name'],
            'habboId' => $data['uniqueId'],
            'figureString' => $data['figureString'] ?? null,
            'bouncerPlayerId' => $data['bouncerPlayerId'] ?? null,
            'hotel_id' => Hotel::where('name', '.com')->first()->id,
            'lastAccessTime' => isset($data['lastAccessTime']) ? Carbon::parse($data['lastAccessTime'])->format('Y-m-d H:i:s') : null,
            'memberSince' => isset($data['memberSince']) ? Carbon::parse($data['memberSince'])->format('Y-m-d H:i:s') : null,
            'motto' => $data['motto'] ?? null,
            'selected_badge_code' => $data['selectedBadges'][0]['code'] ?? null,
            'profile_fetched_at' => now(),
        ];

        if ($player) {
            $player->update($playerData);
        } else {
            $player = Player::create($playerData);
        }

        // ✅ Stap 3: verwerk badge
        $this->syncBadgeHistory($player, $data);

        return redirect()->route('player.show', ['name' => urlencode($player->name)]);
    }

    private function fetchPlayerDataByName($name)
    {
        try {
            $url = config('app.hotel_url')."/api/public/users?name={$name}";
            $response = Http::get($url);

            if ($response->successful() && $data = $response->json()) {
                return [
                    'name' => $data['name'],
                    'habboId' => $data['uniqueId'],
                    'figureString' => $data['figureString'],
                    'bouncerPlayerId' => $data['bouncerPlayerId'] ?? null,
                    'hotel_id' => Hotel::where('name', '.com')->first()->id,
                    'lastAccessTime' => isset($data['lastAccessTime']) ? Carbon::parse($data['lastAccessTime'])->format('Y-m-d H:i:s') : null,
                    'memberSince' => isset($data['memberSince']) ? Carbon::parse($data['memberSince'])->format('Y-m-d H:i:s') : null,
                    'motto' => $data['motto'] ?? null,
                    'selected_badge_code' => $data['selectedBadges'][0]['code'] ?? null,
                    'profile_fetched_at' => now(),
                ];
            }
        } catch (\Exception $e) {
            Log::error("API-fout bij ophalen van speler {$name}: {$e->getMessage()}");
        }

        return null;
    }

    private function syncBadgeHistory(Player $player, array $playerData): void
    {
        if (! isset($playerData['selectedBadges']) || ! is_array($playerData['selectedBadges'])) {
            Log::info("Missing or invalid 'selectedBadges' structure for player {$player->name} (Search)");

            return;
        }

        if (empty($playerData['selectedBadges'])) {
            Log::info("Player {$player->name} has no selected badges (Search)");

            return;
        }

        $badgeData = $playerData['selectedBadges'][0];

        if (! is_array($badgeData) || ! isset($badgeData['code'])) {
            Log::info("Invalid badge format in 'selectedBadges' for player {$player->name} (Search)");

            return;
        }

        $code = $badgeData['code'];
        $name = $badgeData['name'] ?? null;
        $description = $badgeData['description'] ?? null;

        Badge::updateOrCreate(
            ['code' => $code],
            ['name' => $name, 'description' => $description]
        );

        if (! $player->badges()->where('badge_code', $code)->exists()) {
            $player->badges()->attach($code);
            Log::info("Badge {$code} attached to player {$player->name} (Search)");
        }
    }
}
