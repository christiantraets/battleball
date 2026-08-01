<?php

namespace App\Http\Controllers;

use App\Jobs\FetchMatchDataJob;
use App\Models\Badge;
use App\Models\Game;
use App\Models\Hotel;
use App\Models\Map;
use App\Models\Participant;
use App\Models\Player;
use App\Models\Team;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class PlayerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $name = $request->input('name');
        $player = Player::where('name', $name)->first();

        if ($player) {
            if (! $player->bouncerPlayerId) {
                $this->updateBouncerPlayerId($player, $name);
            }
        } else {
            $playerData = $this->fetchPlayerDataByName($name);

            if (! $playerData) {
                return redirect()->back()->with('error', 'Speler niet gevonden.');
            }

            // Zoek op bouncerPlayerId, maar val terug op naam
            $player = Player::where('bouncerPlayerId', $playerData['bouncerPlayerId'])->first()
                ?? Player::where('name', $playerData['name'])->first();

            if ($player) {
                $player->update(Arr::except($playerData, ['selectedBadges']));
            } else {
                $player = Player::create(Arr::except($playerData, ['selectedBadges']));
            }

            $this->syncBadgeHistory($player, $playerData);
        }

        return redirect()->route('player.show', ['name' => urlencode($player->name)]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $name)
    {
        try {
            $player = Player::where('name', $name)->first();
            $isCrawler = $this->isCrawler($request);

            if (! $player) {
                if ($isCrawler) {
                    return response('Not Found', 404);
                }

                $playerData = $this->fetchPlayerDataByName($name);

                if (! $playerData) {
                    return redirect()->back()->with('error', 'Speler niet gevonden.');
                }

                $player = Player::create(Arr::except($playerData, ['selectedBadges']));
                $this->syncBadgeHistory($player, $playerData);
            } elseif (! $isCrawler && $this->shouldRefreshProfile($player)) {
                $playerData = $this->fetchPlayerDataByName($name);

                if ($playerData) {
                    $player->update(Arr::except($playerData, ['selectedBadges']));
                    $this->syncBadgeHistory($player, $playerData);
                }
            }

            $hasGames = $player->participants()->exists();

            return view('player', compact(
                'player',
                'hasGames'
            ));
        } catch (\Exception $e) {
            Log::error("Fout bij het ophalen van speler {$name}: {$e->getMessage()}");

            return redirect()->back()->with('error', 'Er is een fout opgetreden bij het ophalen van de spelergegevens. Probeer het later opnieuw.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    private function fetchPlayerDataByName($name)
    {
        try {
            $url = config('app.hotel_url')."/api/public/users?name={$name}";
            $response = Http::get($url);

            if ($response->successful() && $response->json()) {
                $playerData = $response->json();

                return [
                    'name' => $playerData['name'],
                    'habboId' => $playerData['uniqueId'],
                    'figureString' => $playerData['figureString'],
                    'bouncerPlayerId' => $playerData['bouncerPlayerId'] ?? null,
                    'hotel_id' => Hotel::where('name', '.com')->first()->id,
                    'lastAccessTime' => isset($playerData['lastAccessTime']) ? Carbon::parse($playerData['lastAccessTime'])->format('Y-m-d H:i:s') : null,
                    'memberSince' => isset($playerData['memberSince']) ? Carbon::parse($playerData['memberSince'])->format('Y-m-d H:i:s') : null,
                    'motto' => $playerData['motto'] ?? null,
                    'selected_badge_code' => $playerData['selectedBadges'][0]['code'] ?? null,
                    'selectedBadges' => $playerData['selectedBadges'] ?? [],
                    'profile_fetched_at' => now(),
                ];
            }

            Log::warning("API-aanroep mislukt voor speler {$name}: {$response->status()} - {$response->body()}");

            return null;
        } catch (\Exception $e) {
            Log::error("Fout bij het ophalen van spelergegevens voor {$name}: {$e->getMessage()}");

            return null;
        }
    }

    private function createPlayer($name)
    {
        $url = config('app.hotel_url')."/api/public/users?name={$name}";
        $response = Http::get($url);

        if ($response->successful() && $response->json()) {
            $playerData = $response->json();

            return Player::create([
                'name' => $playerData['name'],
                'habboId' => $playerData['uniqueId'],
                'figureString' => $playerData['figureString'],
                'bouncerPlayerId' => $playerData['bouncerPlayerId'] ?? null,
                'hotel_id' => Hotel::where('name', '.com')->first()->id,
                'lastAccessTime' => isset($playerData['lastAccessTime']) ? Carbon::parse($playerData['lastAccessTime'])->format('Y-m-d H:i:s') : null,
                'motto' => $playerData['motto'] ?? null,
                'selected_badge_code' => $playerData['selectedBadges'][0]['code'] ?? null,
                'memberSince' => isset($playerData['memberSince']) ? Carbon::parse($playerData['memberSince'])->format('Y-m-d H:i:s') : null,
                'profile_fetched_at' => now(),
            ]);
        }

        return null;
    }

    private function updateBouncerPlayerId(Player $player, string $name)
    {
        try {
            $url = config('app.hotel_url')."/api/public/users?name={$name}";
            $response = Http::get($url);

            if ($response->successful() && $response->json()) {
                $playerData = $response->json();

                $player->update([
                    'habboId' => $playerData['uniqueId'],
                    'figureString' => $playerData['figureString'],
                    'bouncerPlayerId' => $playerData['bouncerPlayerId'] ?? null,
                    'lastAccessTime' => isset($playerData['lastAccessTime']) ? Carbon::parse($playerData['lastAccessTime'])->format('Y-m-d H:i:s') : null,
                    'profile_fetched_at' => now(),
                ]);
            } else {
                Log::warning("API-aanroep mislukt voor speler {$player->id}: {$response->status()} - {$response->body()}");
            }
        } catch (\Exception $e) {
            Log::error("Fout bij het bijwerken van BouncerPlayerId voor speler {$player->id}: {$e->getMessage()}");
        }
    }

    private function updateLastAccessTime(Player $player)
    {
        try {
            $url = config('app.hotel_url')."/api/public/users?name={$player->name}";
            $response = Http::get($url);

            if ($response->successful() && $response->json()) {
                $playerData = $response->json();

                Log::info("Updating last access time for player {$player->id}");

                $player->update([
                    'lastAccessTime' => isset($playerData['lastAccessTime']) ? Carbon::parse($playerData['lastAccessTime'])->format('Y-m-d H:i:s') : null,
                    'memberSince' => isset($playerData['memberSince']) ? Carbon::parse($playerData['memberSince'])->format('Y-m-d H:i:s') : null,
                    'figureString' => $playerData['figureString'] ?? null,
                    'motto' => $playerData['motto'] ?? null,
                    'selected_badge_code' => $playerData['selectedBadges'][0]['code'] ?? null,
                    'profile_fetched_at' => now(),
                ]);
                $this->syncBadgeHistory($player, $playerData);
            } else {
                Log::warning("API-aanroep mislukt voor speler {$player->id}: {$response->status()} - {$response->body()}");
            }
        } catch (\Exception $e) {
            Log::error("Fout bij het bijwerken van lastAccessTime voor speler {$player->id}: {$e->getMessage()}");
            // Gooi de fout door zodat deze kan worden afgehandeld door de aanroepende methode
            throw $e;
        }
    }

    private function syncBadgeHistory(Player $player, array $playerData): void
    {
        if (! isset($playerData['selectedBadges']) || ! is_array($playerData['selectedBadges'])) {
            Log::info("Missing or invalid 'selectedBadges' structure for player {$player->name} (Player)");

            return;
        }

        if (empty($playerData['selectedBadges'])) {
            Log::info("Player {$player->name} has no selected badges (Player)");

            return;
        }

        $badgeData = $playerData['selectedBadges'][0];

        if (! is_array($badgeData) || ! isset($badgeData['code'])) {
            Log::info("Invalid badge format in 'selectedBadges' for player {$player->name} (Player)");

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
            Log::info("Badge {$code} attached to player {$player->name} (Player)");
        }
    }

    public function fetchAndStoreMatchData(Player $player)
    {
        try {
            $offset = 0;
            $limit = 50;
            $hasMoreData = true;

            while ($hasMoreData) {
                $url = config('app.hotel_url')."/api/public/matches/v1/{$player->bouncerPlayerId}/ids?limit={$limit}&offset={$offset}";

                try {
                    $response = Http::get($url);
                } catch (\Exception $e) {
                    Log::error("HTTP request failed for URL {$url}: {$e->getMessage()}");

                    return;
                }

                if ($response->successful()) {
                    $matchIds = $response->json();
                    if ($matchIds) {
                        foreach ($matchIds as $matchId) {
                            if (! Game::where('matchid', $matchId)->exists()) {
                                try {
                                    $this->storeMatchData($matchId);
                                } catch (\Exception $e) {
                                    Log::error("Fout bij het opslaan van match data voor match ID {$matchId}: {$e->getMessage()}");

                                    // Ga door met de volgende match
                                    continue;
                                }
                            } else {
                                Log::info("Game with match ID {$matchId} already exists.");
                            }
                        }
                        $offset += $limit;
                        $hasMoreData = count($matchIds) === $limit;
                    } else {
                        $hasMoreData = false;
                    }
                } else {
                    Log::warning("Failed to fetch match IDs for player {$player->bouncerPlayerId}: {$response->status()} - {$response->body()}");

                    return;
                }
            }
        } catch (\Exception $e) {
            Log::error("Fout bij het ophalen en opslaan van match data voor speler {$player->id}: {$e->getMessage()}");
        }
    }

    private function storeMatchData($matchId)
    {
        $matchDataUrl = config('app.hotel_url')."/api/public/matches/v1/{$matchId}";

        try {
            $matchDataResponse = Http::get($matchDataUrl);
        } catch (\Exception $e) {
            Log::error("HTTP request failed for URL {$matchDataUrl}: {$e->getMessage()}");
            throw $e;
        }

        if ($matchDataResponse->successful() && $matchData = $matchDataResponse->json()) {
            try {
                DB::transaction(function () use ($matchData) {
                    $existingGame = Game::where('matchid', $matchData['metadata']['matchId'])->first();

                    if ($existingGame) {
                        Log::info("Game with match ID {$matchData['metadata']['matchId']} already exists.");

                        return;
                    }

                    $game = Game::firstOrCreate(
                        ['matchid' => $matchData['metadata']['matchId']],
                        [
                            'creation' => $matchData['info']['gameCreation'],
                            'duration' => $matchData['info']['gameDuration'],
                            'end' => $matchData['info']['gameEnd'],
                            'gamemode' => $matchData['info']['gameMode'],
                            'ranked' => $matchData['info']['ranked'],
                            'map_id' => Map::where('map_id', $matchData['info']['mapId'])->first()->id,
                            'hotel_id' => Hotel::where('name', '.com')->first()->id,
                        ]
                    );

                    foreach ($matchData['info']['teams'] as $teamData) {
                        Team::firstOrCreate(
                            [
                                'game_id' => $game->id,
                                'teamid' => $teamData['teamId'],
                            ],
                            [
                                'win' => $teamData['win'],
                                'score' => $teamData['teamScore'],
                                'placement' => $teamData['teamPlacement'],
                            ]
                        );
                    }

                    foreach ($matchData['info']['participants'] as $participantData) {
                        try {
                            $player = $this->resolvePlayerFromMatchParticipant(
                                $participantData['gamePlayerId'],
                                $this->fetchPlayerDataById($participantData['gamePlayerId']),
                                Hotel::where('name', '.com')->first()->id,
                                $matchData['metadata']['matchId']
                            );

                            $participantPayload = [
                                'player_id' => $player->id,
                                'gamescore' => $participantData['gameScore'],
                                'playerplacement' => $participantData['playerPlacement'],
                                'teamplacement' => $participantData['teamPlacement'],
                                'totaltimestunned' => $participantData['timesStunned'],
                                'totalpoweruppickups' => $participantData['powerUpPickups'],
                                'totalpowerupactivations' => $participantData['powerUpActivations'],
                                'totaltitelcleaned' => $participantData['tilesCleaned'],
                                'totaltitlescoloured' => $participantData['tilesColoured'],
                                'totaltilesstolen' => $participantData['tilesStolen'],
                                'totaltileslocked' => $participantData['tilesLocked'],
                                'totaltilescolouredforopponnents' => $participantData['tilesColouredForOpponents'],
                                'team_id' => Team::where('game_id', $game->id)->where('teamid', $participantData['teamId'])->first()->id,
                                'hotel_id' => Hotel::where('name', '.com')->first()->id,
                            ];

                            $participant = Participant::where('game_id', $game->id)
                                ->where('playerId', $participantData['gamePlayerId'])
                                ->first();

                            if ($participant) {
                                if ($participant->player_id !== $player->id) {
                                    throw new RuntimeException(
                                        "Participant conflict for match {$matchData['metadata']['matchId']} and playerId {$participantData['gamePlayerId']}. ".
                                        "Existing player_id {$participant->player_id}, resolved player_id {$player->id}."
                                    );
                                }

                                $participant->fill($participantPayload);
                                $participant->save();

                                continue;
                            }

                            Participant::create([
                                'game_id' => $game->id,
                                'player_id' => $player->id,
                                'playerId' => $participantData['gamePlayerId'],
                                ...$participantPayload,
                            ]);
                        } catch (\Exception $e) {
                            Log::error("Fout bij het verwerken van deelnemer voor match ID {$matchData['metadata']['matchId']}: {$e->getMessage()}");

                            // Ga door met de volgende deelnemer
                            continue;
                        }
                    }

                    Log::info("Stored match data for match ID {$matchData['metadata']['matchId']}");
                });
            } catch (\Exception $e) {
                Log::error("Fout bij het opslaan van match data voor match ID {$matchId}: {$e->getMessage()}");
                throw $e;
            }
        } else {
            Log::error("Failed to fetch match data for match ID {$matchId}: {$matchDataResponse->status()} - {$matchDataResponse->body()}");
            throw new \Exception("Failed to fetch match data for match ID {$matchId}");
        }
    }

    private function fetchPlayerDataById($gamePlayerId)
    {
        try {
            $playerIdUrl = config('app.hotel_url')."/api/public/users/by-playerId/{$gamePlayerId}";
            $playerIdResponse = Http::get($playerIdUrl);

            if ($playerIdResponse->successful()) {
                $playerDataUrl = config('app.hotel_url')."/api/public/users/{$playerIdResponse->body()}";
                $playerDataResponse = Http::get($playerDataUrl);

                if ($playerDataResponse->successful() && $playerDataResponse->json()) {
                    $playerData = $playerDataResponse->json();

                    return [
                        'name' => $playerData['name'] ?? 'Unknown',
                        'habboId' => $playerData['uniqueId'] ?? null,
                        'figureString' => $playerData['figureString'] ?? null,
                        'bouncerPlayerId' => $gamePlayerId,
                        'hotel_id' => Hotel::where('name', '.com')->first()->id,
                        'profile_fetched_at' => now(),
                    ];
                } else {
                    Log::warning("API-aanroep mislukt voor speler ID {$playerIdResponse->body()}: {$playerDataResponse->status()} - {$playerDataResponse->body()}");

                    return [
                        'name' => 'Unknown',
                        'habboId' => null,
                        'figureString' => null,
                        'bouncerPlayerId' => $gamePlayerId,
                        'hotel_id' => Hotel::where('name', '.com')->first()->id,
                    ];
                }
            } else {
                Log::warning("API-aanroep mislukt voor playerId {$gamePlayerId}: {$playerIdResponse->status()} - {$playerIdResponse->body()}");

                return [
                    'name' => 'Unknown',
                    'habboId' => null,
                    'figureString' => null,
                    'bouncerPlayerId' => $gamePlayerId,
                    'hotel_id' => Hotel::where('name', '.com')->first()->id,
                ];
            }
        } catch (\Exception $e) {
            Log::error("Fout bij het ophalen van spelergegevens voor ID {$gamePlayerId}: {$e->getMessage()}");

            return [
                'name' => 'Unknown',
                'habboId' => null,
                'figureString' => null,
                'bouncerPlayerId' => $gamePlayerId,
                'hotel_id' => Hotel::where('name', '.com')->first()->id,
            ];
        }
    }

    private function resolvePlayerFromMatchParticipant(string $gamePlayerId, array $playerData, string $hotelId, string $matchId): Player
    {
        $playerByBouncer = Player::where('bouncerPlayerId', $gamePlayerId)->first();
        $playerByHabbo = ! empty($playerData['habboId'])
            ? Player::where('habboId', $playerData['habboId'])->first()
            : null;

        if ($playerByBouncer) {
            if ($playerByHabbo && $playerByHabbo->id !== $playerByBouncer->id) {
                throw new RuntimeException(
                    "Identity conflict for match {$matchId} and playerId {$gamePlayerId}. ".
                    "bouncerPlayerId resolves to {$playerByBouncer->id}, habboId resolves to {$playerByHabbo->id}."
                );
            }

            $playerByBouncer->fill($this->buildPlayerPayload($gamePlayerId, $playerData, $hotelId));
            $playerByBouncer->save();

            return $playerByBouncer;
        }

        if ($playerByHabbo) {
            if (! empty($playerByHabbo->bouncerPlayerId) && $playerByHabbo->bouncerPlayerId !== $gamePlayerId) {
                throw new RuntimeException(
                    "Identity conflict for match {$matchId} and habboId {$playerData['habboId']}. ".
                    "Existing bouncerPlayerId {$playerByHabbo->bouncerPlayerId}, incoming {$gamePlayerId}."
                );
            }

            $playerByHabbo->fill($this->buildPlayerPayload($gamePlayerId, $playerData, $hotelId));
            $playerByHabbo->save();

            return $playerByHabbo;
        }

        return Player::create($this->buildPlayerPayload($gamePlayerId, $playerData, $hotelId));
    }

    private function buildPlayerPayload(string $gamePlayerId, array $playerData, string $hotelId): array
    {
        $payload = [
            'name' => $playerData['name'] ?? 'Unknown',
            'habboId' => $playerData['habboId'] ?? null,
            'figureString' => $playerData['figureString'] ?? null,
            'bouncerPlayerId' => $gamePlayerId,
            'hotel_id' => $hotelId,
        ];

        if (isset($playerData['profile_fetched_at'])) {
            $payload['profile_fetched_at'] = $playerData['profile_fetched_at'];
        }

        return $payload;
    }

    private function shouldRefreshProfile(Player $player): bool
    {
        return is_null($player->profile_fetched_at)
            || $player->profile_fetched_at->lt(now()->subHour());
    }

    public function refreshData(Request $request)
    {
        try {
            $playerId = $request->input('player_id');
            $player = Player::find($playerId);

            if (! $player) {
                return response()->json(['error' => 'Speler niet gevonden'], 404);
            }

            Log::info("Dispatching FetchMatchDataJob for player {$player->id}");
            FetchMatchDataJob::dispatchSync($player);

            return response()->json(['success' => 'Data refreshed']);
        } catch (\Exception $e) {
            Log::error("Fout bij het vernieuwen van data voor speler ID {$request->input('player_id')}: {$e->getMessage()}");

            return response()->json(['error' => 'Er is een fout opgetreden bij het vernieuwen van de data'], 500);
        }
    }

    public function statistics(string $name)
    {
        try {
            $player = Player::where('name', $name)->firstOrFail();
            $player->load(['participants', 'games.teams']);

            $totalGames = $player->total_games;
            $totalScore = $player->total_score;
            $totalRankedScore = $player->total_ranked_score;
            $totalDuration = $player->total_duration;
            $totalRankedDuration = $player->total_ranked_duration;
            $totalRankedGames = $player->total_ranked_games;
            $totalRank = $player->rank;
            $totalRankPerTournament = $player->rank_per_tournament;
            $highestScore = $player->highest_score;
            $lowestScore = $player->lowest_score;
            $averageScore = $player->average_score;
            $highestRankedscore = $player->highest_ranked_score;
            $lowestRankedscore = $player->lowest_ranked_score;
            $averageRankedscore = $player->average_ranked_score;
            $totalWins = $player->wins;
            $totalRankedWins = $player->ranked_wins;
            $totalTilesLocked = $player->total_tiles_locked;
            $totalTilesStolen = $player->total_tiles_stolen;
            $totalTilesColoured = $player->total_tiles_coloured;
            $totalWinratio = $player->winratio;
            $totalRankedWinratio = $player->ranked_winratio;
            $frequentlyPlayedWithPlayers = $player->frequently_played_with_players;

            return view('player-stats', compact('player',
                'totalGames',
                'totalScore',
                'totalRankedScore',
                'totalDuration',
                'totalRankedDuration',
                'totalRankedGames',
                'totalRank',
                'totalRankPerTournament',
                'highestScore',
                'lowestScore',
                'averageScore',
                'highestRankedscore',
                'lowestRankedscore',
                'averageRankedscore',
                'totalWins',
                'totalRankedWins',
                'totalTilesLocked',
                'totalTilesStolen',
                'totalTilesColoured',
                'totalWinratio',
                'totalRankedWinratio',
                'frequentlyPlayedWithPlayers'
            ));
        } catch (\Exception $e) {
            Log::error("Fout bij het ophalen van statistieken voor speler {$name}: {$e->getMessage()}");

            return redirect()->back()->with('error', 'Er is een fout opgetreden bij het ophalen van de spelerstatistieken. Probeer het later opnieuw.');
        }
    }

    private function isCrawler(Request $request): bool
    {
        $userAgent = strtolower((string) $request->userAgent());

        if ($userAgent === '') {
            return false;
        }

        $crawlerSignatures = [
            'ahrefsbot',
            'amazonbot',
            'amzn-searchbot',
            'baiduspider',
            'barkrowler',
            'bingbot',
            'bot',
            'bytespider',
            'ccbot',
            'chatgpt',
            'claude',
            'claudebot',
            'crawler',
            'dotbot',
            'duckduckbot',
            'facebookexternalhit',
            'googlebot',
            'gptbot',
            'linkedinbot',
            'mj12bot',
            'openai',
            'petalbot',
            'semrushbot',
            'seznambot',
            'shapbot',
            'slurp',
            'spider',
            'twitterbot',
            'yandexbot',
        ];

        foreach ($crawlerSignatures as $signature) {
            if (str_contains($userAgent, $signature)) {
                return true;
            }
        }

        return false;
    }
}
