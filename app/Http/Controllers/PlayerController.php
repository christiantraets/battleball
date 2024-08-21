<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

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
            // Controleer of de BouncerPlayerId ontbreekt
            if (!$player->BouncerPlayerId) {
                // Zoek via externe API naar de BouncerPlayerId
                $url = "https://origins.habbo.com/api/public/users?name={$name}";
                $response = Http::get($url);

                if ($response->successful() && $response->json()) {
                    $playerData = $response->json();
                    // Controleer of de BouncerPlayerId beschikbaar is in de API-respons
                    if (isset($playerData['bouncerPlayerId'])) {
                        // Update de speler met de BouncerPlayerId
                        $player->update([
                            'BouncerPlayerId' => $playerData['bouncerPlayerId'],
                        ]);
                    }
                }
            }
        } else {
            // Als de speler niet wordt gevonden, zoek via externe API
            $url = "https://origins.habbo.com/api/public/users?name={$name}";
            $response = Http::get($url);

            if ($response->successful() && $response->json()) {
                $playerData = $response->json();

                // Voeg de speler toe aan de database, inclusief BouncerPlayerId indien beschikbaar
                $player = Player::create([
                    'name' => $playerData['name'],
                    'habboId' => $playerData['uniqueId'],
                    'figureString' => $playerData['figureString'],
                    'BouncerPlayerId' => $playerData['bouncerPlayerId'] ?? null,
                    'hotel_id' => Hotel::where('name', '.com')->first()->id,
                ]);
            } else {
                // Toon foutmelding indien speler niet gevonden wordt
                return redirect()->back()->with('error', 'Speler niet gevonden.');
            }
        }

        // Redirect naar de player route
        return redirect()->route('player.show', ['name' => urlencode($player->name)]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $name)
    {
        // Zoek de speler op in de database
        $player = Player::where('name', $name)->first();

        if(!$player){
            // Als de speler niet wordt gevonden, zoek via externe API
            $url = "https://origins.habbo.com/api/public/users?name={$name}";
            $response = Http::get($url);

            if ($response->successful() && $response->json()) {
                $playerData = $response->json();

                // Voeg de speler toe aan de database, inclusief BouncerPlayerId indien beschikbaar
                $player = Player::create([
                    'name' => $playerData['name'],
                    'habboId' => $playerData['uniqueId'],
                    'figureString' => $playerData['figureString'],
                    'BouncerPlayerId' => $playerData['bouncerPlayerId'] ?? null,
                ]);
            } else {
                // Toon foutmelding indien speler niet gevonden wordt
                return redirect()->back()->with('error', 'Speler niet gevonden.');
            }
        }

        // Haal de totale score op
        $totalScore     = $player->total_score;
        $totalDuration  = $player->total_duration;

        // Toon de speler details, bijvoorbeeld:
        return view('player', compact('player', 'totalScore', 'totalDuration'));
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

}
