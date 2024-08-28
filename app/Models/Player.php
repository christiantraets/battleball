<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Player extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function participants(): HasMany
    {
        return $this->hasMany(Participant::class);
    }

    // Een player kan aan meerdere games deelnemen
    public function games(): BelongsToMany
    {
        return $this->belongsToMany(Game::class, 'participants');
    }

    // accessor voor totale games
    public function getTotalGamesAttribute()
    {
        return $this->participants->count();
    }

    // accessor voor totale ranked games
    public function getTotalRankedGamesAttribute()
    {
        return $this->participants->where('game.ranked', true)->count();
    }

    // Accessor voor totale score
    public function getTotalScoreAttribute()
    {
        return $this->participants->sum('gamescore');
    }

    // Accesor voor totale ranked score (score van games met ranked)
    public function getTotalRankedScoreAttribute()
    {
        return $this->participants->where('game.ranked', true)->sum('gamescore');
    }

    // accessor voor totale duur
    public function getTotalDurationAttribute()
    {
        $totalMilliseconds = $this->games->sum('duration');

        $totalSeconds = $totalMilliseconds / 1000; // Converteer milliseconden naar seconden

        $days = floor($totalSeconds / 86400); // 86400 seconden in een dag
        $hours = floor(($totalSeconds % 86400) / 3600); // 3600 seconden in een uur
        $minutes = floor(($totalSeconds % 3600) / 60); // 60 seconden in een minuut
        $seconds = $totalSeconds % 60;

        // Formatteer de tijd
        $formattedTime = ($days > 0 ? $days . 'd ' : '') . sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);

        return $formattedTime;
    }

    // accessor voor totale ranked duur
    public function getTotalRankedDurationAttribute()
    {
        $totalMilliseconds = $this->games->where('ranked', true)->sum('duration');
        $totalSeconds = $totalMilliseconds / 1000; // Converteer milliseconden naar seconden

        $days = floor($totalSeconds / 86400); // 86400 seconden in een dag
        $hours = floor(($totalSeconds % 86400) / 3600); // 3600 seconden in een uur
        $minutes = floor(($totalSeconds % 3600) / 60); // 60 seconden in een minuut
        $seconds = $totalSeconds % 60;

        // Formatteer de tijd
        $formattedTime = ($days > 0 ? $days . 'd ' : '') . sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);

        return $formattedTime;
    }

    //accessor for Frequently Played With Players. Limit to 5 players and count how many times they played together and give the total count
    public function getFrequentlyPlayedWithPlayersAttribute()
    {
        $playerCounts = [];

        // Loop through the player's participants to get the games they participated in
        foreach ($this->participants as $participant) {
            $game = $participant->game;

            // Loop through the participants of each game
            foreach ($game->participants as $gameParticipant) {
                if ($gameParticipant->player_id != $this->id) {
                    // Increment the count for the player ID
                    if (!isset($playerCounts[$gameParticipant->player_id])) {
                        $playerCounts[$gameParticipant->player_id] = 0;
                    }
                    $playerCounts[$gameParticipant->player_id]++;
                }
            }
        }

        // Sort the array by count in descending order
        arsort($playerCounts);

        // Limit the results to the top 5 players
        $topPlayerIds = array_slice(array_keys($playerCounts), 0, 5, true);

        // Get the collection of player models for the top 5 players
        $topPlayers = Player::whereIn('id', $topPlayerIds)->get();

        // Add the count of matches they played together
        foreach ($topPlayers as $player) {
            $player->matches_played_together = $playerCounts[$player->id];
        }

        return $topPlayers;
    }

    // Haal de rank van de speler op uit ranked games (ranked = true) en geef deze weer via een accessors
    public function getRankAttribute()
    {
        // Retrieve all participants for ranked games, ordered by their total score
        $rankedParticipants = Participant::select('player_id', DB::raw('SUM(gamescore) as total_score'))
            ->whereHas('game', function ($query) {
                $query->where('ranked', true);
            })
            ->groupBy('player_id')
            ->orderBy('total_score', 'desc')
            ->get();

        // Find the rank of the current player
        $rank = $rankedParticipants->search(function ($participant) {
            return $participant->player_id == $this->id;
        });

        return $rank !== false ? $rank + 1 : null;
    }


}
