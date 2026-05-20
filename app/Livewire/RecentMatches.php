<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use App\Models\Game;

class RecentMatches extends Component
{
    use WithPagination, WithoutUrlPagination;

    protected $paginationTheme = 'bootstrap'; // Optioneel, voor Bootstrap-styling

    public function render()
    {
        $games = Game::with(['map', 'teams.participants.player'])
            ->orderBy('creation', 'desc')
            ->paginate(10);

        return view('livewire.recent-matches', ['games' => $games]);
    }
}
