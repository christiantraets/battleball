@extends('layout.app')

@section('title', $player->name)

@section('content')
    <div class="row pt-3">
        <div class="col-md-3">
            <div class="card blue mb-3">
                <div class="card-body text-white text-center">
                    <div class="row">
                        <div class="col-md-12">
                            @if($player->figureString)
                                <img src="https://habboden.com/habbo-imaging/{{ $player->name }}?action=wav&crr=0&gesture=sml" alt="Image of {{ $player->name }}" style="height: 220px; width: auto">
                            @else
                                <img src="assets/images/bb-avatar.png" alt="Battleball player">
                            @endif
                            <h4 class="card-title mt-2">
                                {{ $player->name }}
                            </h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-grid mt-2">
                <a href="{{ route('player.stats', $player->name) }}" class="btn btn-outline-dark btn-lg mb-3" type="button">{{ __('View more statistics') }}</a>
            </div>
            <div class="card yellow mb-3">
                <div class="card-body">
                    <h4 class="card-title">{{ __('Ranked history') }}</h4>
                    <div class="d-flex flex-column">
                        @foreach($player->tournamentRanks as $tournament => $rank)
                            <div class="d-flex justify-content-between mb-2">
                                <span>{{ $tournament }}</span>
                                <span>#{{ $rank ? $rank : __('No ranking') }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="card yellow mb-3">
                <div class="card-body">
                    <h4 class="card-title">{{ __('Ranked Statistics') }}</h4>
                    <div class="d-flex flex-column">
                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ __('Total ranked games') }}</span>
                            <span>{{ $totalRankedGames }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ __('Total ranked score') }}</span>
                            <span>{{ $totalRankedScore }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ __('Play time') }}</span>
                            <span>{{ $totalRankedDuration }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card yellow mb-3">
                <div class="card-body">
                    <h4 class="card-title">{{ __('Statistics') }}</h4>
                    <div class="d-flex flex-column">
                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ __('Total games') }}</span>
                            <span>{{ $totalGames }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ __('Total score') }}</span>
                            <span>{{ $totalScore }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ __('Average score') }}</span>
                            <span>{{ $averageScore }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ __('Highest score') }}</span>
                            <span>{{ $highestScore }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ __('Lowest score') }}</span>
                            <span>{{ $lowestScore }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ __('Play time') }}</span>
                            <span>{{ $totalDuration }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-9">
            <div class="card white">
                <div class="card-body">
                    @if($player->games->isEmpty())
                        <div class="col-md-12">
                            <div class="card red">
                                <div class="card-body">
                                    <p class="card-text">{{ __('No results (yet)') }}</p>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="table-responsive">
                            <livewire:player-games-table :playerId="$player->id" :lazy="true" />
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
