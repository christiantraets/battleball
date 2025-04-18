<?php

namespace App\Http\Controllers;

use App\Jobs\FetchMatchDataJob;
use App\Models\Game;
use App\Models\Hotel;
use App\Models\Map;
use App\Models\Participant;
use App\Models\Player;
use App\Models\Team;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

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
            //Check if player had BouncerPlayerId
            if (!$player->bouncerPlayerId) {
                $this->updateBouncerPlayerId($player, $name);
            }
        } else {
            $playerData = $this->fetchPlayerDataByName($name);
            if ($playerData) {
                $player = Player::where('bouncerPlayerId', $playerData['bouncerPlayerId'])->first();
                if ($player) {
                    $player->update($playerData);
                } else {
                    $player = Player::create($playerData);
                }
            } else {
                return redirect()->back()->with('error', 'Speler niet gevonden.');
            }
        }

        return redirect()->route('player.show', ['name' => urlencode($player->name)]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $name)
    {

        $player = Player::where('name', $name)->first();

        if ($player) {
            $player->load(['games.participants', 'games.teams']);
        } else {
            $playerData = $this->fetchPlayerDataByName($name);
            if ($playerData) {
                $player = Player::where('bouncerPlayerId', $playerData['bouncerPlayerId'])->first();
                if ($player) {
                    $player->update($playerData);
                } else {
                    $player = Player::create($playerData);
                }
            } else {
                return redirect()->back()->with('error', 'Speler niet gevonden.');
            }
        }

//        if ($player && $player->bouncerPlayerId) {
//            Log::info("Dispatching FetchMatchDataJob for player {$player->id}");
//            FetchMatchDataJob::dispatchSync($player);
//        }

        if (is_null($player->lastAccessTime) || $player->lastAccessTime < Carbon::now()->subDay(1)) {
            $this->updateLastAccessTime($player);
        }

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
        $frequentlyPlayedWithPlayers = $player->frequently_played_with_players;

        return view('player', compact('player', 'totalGames', 'totalScore', 'totalRankedScore', 'totalDuration', 'totalRankedDuration', 'totalRankedGames', 'totalRank','totalRankPerTournament', 'highestScore', 'lowestScore', 'averageScore', 'frequentlyPlayedWithPlayers'));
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
                'lastAccessTime' => isset($playerData['lastAccessTime']) ? Carbon::parse($playerData['lastAccessTime'])->format('Y-m-d H:i:s') : null
            ];
        }

        return null;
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
                'lastAccessTime' => isset($playerData['lastAccessTime']) ? Carbon::parse($playerData['lastAccessTime'])->format('Y-m-d H:i:s') : null
            ]);
        }

        return null;
    }

    private function updateBouncerPlayerId(Player $player, string $name)
    {
        $url = config('app.hotel_url')."/api/public/users?name={$name}";
        $response = Http::get($url);

        if ($response->successful() && $response->json()) {
            $playerData = $response->json();

            $player->update([
                'habboId' => $playerData['uniqueId'],
                'figureString' => $playerData['figureString'],
                'bouncerPlayerId' => $playerData['bouncerPlayerId'] ?? null,
                'lastAccessTime' => isset($playerData['lastAccessTime']) ? Carbon::parse($playerData['lastAccessTime'])->format('Y-m-d H:i:s') : null
            ]);
        }
    }


    private function updateLastAccessTime(Player $player)
    {
        $url = config('app.hotel_url')."/api/public/users?name={$player->name}";
        $response = Http::get($url);

        if ($response->successful() && $response->json()) {
            $playerData = $response->json();

            Log::info("Updating last access time for player {$player->id}");

            $player->update([
                'lastAccessTime' => isset($playerData['lastAccessTime']) ? Carbon::parse($playerData['lastAccessTime'])->format('Y-m-d H:i:s') : null,
                'figureString' => $playerData['figureString'] ?? null,
            ]);
        }

    }

    public function fetchAndStoreMatchData(Player $player)
    {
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
                        if (!Game::where('matchid', $matchId)->exists()) {
                            $this->storeMatchData($matchId);
                        } else {
                            Log::info("Game with match ID {$matchId} already exists.");
                        }
                    }
                    $offset += $limit;
                    $hasMoreData = count($matchIds) === $limit;
                } else {
                    $hasMoreData = false;
                    $this->delete();
                }
            } else {
                Log::warning("Failed to fetch match IDs for player {$player->bouncerPlayerId}: {$response->body()}");
                return;
            }
        }
    }

    private function storeMatchData($matchId)
    {
        $matchDataUrl = config('app.hotel_url')."/api/public/matches/v1/{$matchId}";

        try {
            $matchDataResponse = Http::get($matchDataUrl);
        } catch (\Exception $e) {
            Log::error("HTTP request failed for URL {$matchDataUrl}: {$e->getMessage()}");
            return;
        }

        if ($matchDataResponse->successful() && $matchData = $matchDataResponse->json()) {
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
                    $player = Player::firstOrCreate(
                        ['bouncerPlayerId' => $participantData['gamePlayerId']],
                        $this->fetchPlayerDataById($participantData['gamePlayerId'])
                    );

                    Participant::firstOrCreate(
                        [
                            'game_id' => $game->id,
                            'player_id' => $player->id,
                            'playerId' => $participantData['gamePlayerId'],
                        ],
                        [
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
                        ]
                    );
                }

                Log::info("Stored match data for match ID {$matchData['metadata']['matchId']}");
            });
        } else {
            Log::error("Failed to fetch match data for match ID {$matchId}: {$matchDataResponse->body()}");
        }
    }

    private function fetchPlayerDataById($gamePlayerId)
    {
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
                ];
            } else {
                return [
                    'name' => 'Unknown',
                    'habboId' => null,
                    'figureString' => null,
                    'bouncerPlayerId' => $gamePlayerId,
                    'hotel_id' => Hotel::where('name', '.com')->first()->id,
                ];
            }
        }

        throw new \Exception("Failed to fetch player data for player ID {$gamePlayerId}");
    }

    public function refreshData(Request $request)
    {
        $playerId = $request->input('player_id');
        $player = Player::find($playerId);

        Log::info("Dispatching FetchMatchDataJob for player {$player->id}");
        FetchMatchDataJob::dispatchSync($player);

        return response()->json(['success' => 'Data refreshed']);
    }

    public function statistics(string $name)
    {

        $player = Player::where('name', $name)->firstOrFail();

        $player->load(['participants', 'games.teams']);

        if($player == null) {
            return redirect()->back()->with('error', 'Speler niet gevonden.');
        }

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


    }


}
