<?php

namespace App\Livewire;

use App\Models\Player;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;

class PlayerRankedHistory extends Component
{
    public string $playerId;

    public function placeholder()
    {
        return <<<'HTML'
        <div class="card yellow mb-3">
            <div class="card-body">
                <h4 class="card-title">Ranked history</h4>
                <div class="loading-overlay-active">
                    <img src="assets/images/progress_habbos.gif" alt="Loading" style="width: 100px;">
                </div>
            </div>
        </div>
        HTML;
    }

    public function render()
    {
        $ranks = Cache::remember(
            "player-ranked-history:{$this->playerId}",
            now()->addMinutes(10),
            fn () => Player::findOrFail($this->playerId)->tournamentRanks
        );

        return view('livewire.player-ranked-history', [
            'ranks' => $ranks,
        ]);
    }
}
