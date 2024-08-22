<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\Hotel;
use App\Models\Map;
use App\Models\Participant;
use App\Models\Player;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        Hotel::Factory(1)->create();
        Map::Factory(5)->create();

//        Player::factory()->create([
//            'name' => 'Wowin',
//            'habboId' => 'hhous-ba1068894061f86deb14e7a8c0293eb9',
//            'bouncerPlayerId' => 'gp-hhous-4dccc4011c111b82effc7aa27105bec7',
//
//        ]);

//        Game::factory()->create([
//            'matchid' => Str::uuid()->toString(),
//            'creation' => '1722009260884',
//            'duration' => '180',
//            'gamemode' => 'BOUNCER',
//            'mapid' => '1',
//        ]);

//        Participant::factory()->create([
//            'game_id' => '282097d7-ab9e-3841-82e1-7d14ad1f43b2',
//            'player_id' => '5a999663-04eb-3418-8209-cab5a9ca4cb9', // Verwijzing naar de Player factory
//            'playerId' => 'gp-hhous-4dccc4011c111b82effc7aa27105bec7',
//            'gamescore' => '5',
//            'totaltimestunned' => '0',
//            'totalpoweruppickups' => '0',
//            'totalpowerupactivations' => '0',
//            'totaltitelcleaned' => '0',
//            'totaltitlescoloured' => '0',
//            'totaltilesstolen' => '0',
//            'totaltileslocked' => '0',
//            'totaltilescolouredforopponnents' => '0',
//        ]);

//        Player::factory()->count(10)->create();
//        Game::factory()->count(10)->create();
//        Participant::factory()->count(10)->create();

        // User::factory(10)->create();

//        User::factory()->create([
//            'name' => 'Test User',
//            'email' => 'test@example.com',
//        ]);
    }
}
