<?php

namespace App\Jobs;

use App\Events\NewGameAdded;
use App\Models\Game;
use App\Models\Hotel;
use App\Models\Map;
use App\Models\Participant;
use App\Models\Player;
use App\Models\Team;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class StoreMatchDataJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $matchId;

    public $tries = 5; // Aantal pogingen verhogen

    public $timeout = 120; // Timeout verhogen naar 2 minuten (120 seconden)

    public function __construct($matchId)
    {
        $this->matchId = $matchId;
    }

    /**
     * Middleware to prevent overlapping jobs.
     *
     * @return array
     */
    public function middleware()
    {
        return [
            (new WithoutOverlapping($this->matchId))->releaseAfter(30), // Lock na 30 seconden vrijgeven
        ];
    }


    public function handle()
    {
        $matchDataUrl = config('app.hotel_url')."/api/public/matches/v1/{$this->matchId}";

        try {
            $matchDataResponse = Http::get($matchDataUrl);
        } catch (\Exception $e) {
            if (method_exists($e, 'response') && $e->response && $e->response->status() === 429) {
                Log::error("Rate limit reached. Stopping command.");
                return false;
            }
            Log::error("Store: HTTP request failed for URL {$matchDataUrl}: {$e->getMessage()}");
            return;
        }

        if ($matchDataResponse->successful() && $matchData = $matchDataResponse->json()) {
            DB::transaction(function () use ($matchData) {

                $existingGame = Game::where('matchid', $matchData['metadata']['matchId'])->first();

                if ($existingGame) {
                    Log::info("Store: Game with match ID {$matchData['metadata']['matchId']} already exists.");
                    return;
                }

                $hotelId = Hotel::where('name', '.com')->firstOrFail()->id;
                $mapId = Map::where('map_id', $matchData['info']['mapId'])->firstOrFail()->id;

                $game = Game::firstOrCreate(
                    ['matchid' => $matchData['metadata']['matchId']],
                    [
                        'creation' => $matchData['info']['gameCreation'],
                        'duration' => $matchData['info']['gameDuration'],
                        'end' => $matchData['info']['gameEnd'],
                        'gamemode' => $matchData['info']['gameMode'],
                        'ranked' => $matchData['info']['ranked'],
                        'map_id' => $mapId,
                        'hotel_id' => $hotelId,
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
                    $gamesPlayerId = $participantData['gamePlayerId'];

                    $teamId = Team::where('game_id', $game->id)
                        ->where('teamid', $participantData['teamId'])
                        ->firstOrFail()->id;

                    $playerData = $this->fetchPlayerDataById($gamesPlayerId);

                    $player = Player::where('bouncerPlayerId', $gamesPlayerId)->first();

                    if (!$player && !empty($playerData['habboId'])) {
                        $player = Player::where('habboId', $playerData['habboId'])->first();
                    }

                    $playerPayload = [
                        'name' => $playerData['name'] ?? 'Unknown',
                        'figureString' => $playerData['figureString'] ?? null,
                        'bouncerPlayerId' => $gamesPlayerId,
                        'hotel_id' => $hotelId,
                        'lastAccessTime' => $playerData['lastAccessTime'] ?? null,
                    ];

                    if (!empty($playerData['habboId'])) {
                        $playerPayload['habboId'] = $playerData['habboId'];
                    }

                    if ($player) {
                        $player->fill($playerPayload);
                        $player->save();
                    } else {
                        $player = Player::create($playerPayload);
                    }


                    Participant::firstOrCreate(
                        [
                            'game_id' => $game->id,
                            'player_id' => $player->id,
                            'playerId' => $gamesPlayerId,
                        ],
                        [
                            'gamescore' => $participantData['gameScore'],
                            'playerplacement' => $participantData['playerPlacement'],
                            'teamplacement' => $participantData['teamPlacement'] ?? 0,
                            'totaltimestunned' => $participantData['timesStunned'],
                            'totalpoweruppickups' => $participantData['powerUpPickups'],
                            'totalpowerupactivations' => $participantData['powerUpActivations'],
                            'totaltitelcleaned' => $participantData['tilesCleaned'],
                            'totaltitlescoloured' => $participantData['tilesColoured'],
                            'totaltilesstolen' => $participantData['tilesStolen'],
                            'totaltileslocked' => $participantData['tilesLocked'],
                            'totaltilescolouredforopponnents' => $participantData['tilesColouredForOpponents'],
                            'ratingadjustment' => $participantData['ratingAdjustment'] ?? 0,
                            'team_id' => $teamId,
                            'hotel_id' => $hotelId,
                        ]
                    );
                }

                event(new NewGameAdded($game));

                Log::info("Store: Stored match data for match ID {$matchData['metadata']['matchId']}");
            });
        } else {
            Log::error("Store: Failed to fetch match data for match ID {$this->matchId}: {$matchDataResponse->body()}");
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
                    'lastAccessTime' => isset($playerData['lastAccessTime']) ? Carbon::parse($playerData['lastAccessTime'])->format('Y-m-d H:i:s') : null
                ];
            } else {
                return [
                    'name' => 'Unknown',
                    'habboId' => null,
                    'figureString' => null,
                    'bouncerPlayerId' => $gamePlayerId,
                    'hotel_id' => Hotel::where('name', '.com')->first()->id,
                    'lastAccessTime' => null,
                ];
            }
        }

        throw new \Exception("Fetch: Failed to fetch player data for player ID {$gamePlayerId}");
    }
}
