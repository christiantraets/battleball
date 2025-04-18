<?php

namespace App\Livewire;

use App\Jobs\RefreshMatchDataJob;
use App\Models\Game;
use App\Models\Player;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class PlayerGamesTable extends Component
{
    use WithPagination, WithoutUrlPagination;

    protected $paginationTheme = 'simple-bootstrap';

    public $playerId;

    public function placeholder()
    {
        return <<<'HTML'
        <div class="loading-overlay-active">
            <img src="assets/images/progress_habbos.gif" alt="Loading" style="width: 100px;">
        </div>
        HTML;
    }

    public function refreshData()
    {
        $player = Player::find($this->playerId);

        if ($player) {
            // Roep de FetchMatchDataJob aan voor het ophalen van nieuwe gegevens
            Log::info("Dispatching FetchMatchDataJob for player {$player->id}");
            RefreshMatchDataJob::dispatchSync($player);

            // Reset de paginering en laadt de nieuwe data
            $this->resetPage();
        }
    }

    public function render()
    {
        $player = Player::with('statCorrections')->find($this->playerId);

        $games = Game::with(['participants', 'participants.player'])
            ->whereHas('participants', function ($q) {
                $q->where('player_id', $this->playerId);
            })
            ->orderBy('creation', 'desc')
            ->paginate(15);

        // Genereer "fictieve matches" op basis van ELO-correcties
        $eloCorrections = $player->statCorrections
            ->where('type', 'elo')
            ->map(function ($correction) use ($player) {
                return (object)[
                    'id' => 'correction-' . $correction->id,
                    'creation' => $correction->created_at->timestamp * 1000,
                    'duration' => 0,
                    'ranked' => true,
                    'is_correction' => true,
                    'participants' => collect([
                        (object)[
                            'player_id' => $player->id,
                            'gamescore' => '—',
                            'ratingadjustment' => $correction->value,
                        ]
                    ])
                ];
            });

        // Voeg correcties toe aan games-collectie (je kunt kiezen: bovenaan of op timestamp sorteren)
        $combined = $eloCorrections->merge($games->getCollection())->sortByDesc('creation');

        // Zet de aangepaste collectie terug in de paginator
        $games->setCollection($combined->values());

        return view('livewire.player-games-table', [
            'games' => $games
        ]);
    }

}

