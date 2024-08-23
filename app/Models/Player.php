<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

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
        return $this->games->sum('duration');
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


}
