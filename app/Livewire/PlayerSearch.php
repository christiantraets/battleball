<?php

namespace App\Livewire;

use App\Models\Player;
use Illuminate\Support\Facades\Http;
use Livewire\Component;

class PlayerSearch extends Component
{
    public $search = '';

    public function search()
    {
        // Verwijder onnodige spaties
        $name = trim($this->search);

        // Zoek in de database
        $player = Player::where('name', $name)->first();

        if (! $player) {
            // Zoek via externe API als speler niet in de database staat
            $apiResponse = Http::get('https://origins.habbo.com/api/public/users?name='.urlencode($name));

            if ($apiResponse->successful() && $apiResponse->json()) {
                $playerData = $apiResponse->json();

                // Voeg de speler toe aan de database
                $player = Player::create([
                    'name' => $playerData['name'],
                    'profile_fetched_at' => now(),
                    // Voeg hier andere benodigde velden toe vanuit de API-response
                ]);
            } else {
                // Optioneel: Toon foutmelding indien speler niet gevonden wordt
                session()->flash('error', 'Speler niet gevonden.');

                return;
            }
        }

        // Redirect naar de player route
        return redirect()->to('/player/'.urlencode($player->name));
    }

    public function render()
    {
        return view('livewire.player-search');
    }
}
