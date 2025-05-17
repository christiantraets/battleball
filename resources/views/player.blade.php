@extends('layout.app')

@section('title', $player->name)

@section('content')
    <div class="row pt-3">
        <div class="col-md-3">
            <div class="card blue mb-3">
                <div class="card-body text-white text-center">
                    <div class="row">
                        <div class="col-md-12">
                            {{-- Spelerafbeelding --}}
                            @if($player->figureString)
                                <img src="https://www.habbo.com/habbo-imaging/avatarimage?figure={{ $player->figureString }}&direction=2&head_direction=2&size=l&gesture=sml&format=.gif&action=wav"
                                     alt="Image of {{ $player->name }}"
                                     style="height: 220px; width: auto;">
                            @else
                                <img src="{{ asset('assets/images/bb-avatar.png') }}" alt="Battleball player">
                            @endif

                            {{-- Spelernaam --}}
                            <h4 class="card-title mt-2">
                                {{ $player->name }}
                            </h4>

                            {{-- Motto (indien aanwezig) --}}
                            @if($player->motto)
                                <p class="fst-italic text-light small mb-2">"{{ $player->motto }}"</p>
                            @endif
                            {{-- Historische badges --}}
                            @if($player->badges->count() > 0)
                                <div class="d-flex flex-wrap justify-content-center">
                                    @foreach($player->badges as $badge)
                                        <img src="{{ asset('assets/badges/'. $badge->image) }}"
                                             alt="{{ $badge->name }}"
                                             title="{{ $badge->name }}"
                                                style="width: 50px;"
                                             >
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                @if($player->memberSince)
                    <div class="card-footer text-center">
                        <small class="text-white">{{ __('Habbo since') }}: {{ \Carbon\Carbon::parse($player->memberSince)->format('d-m-Y') }}</small>
                    </div>
                @endif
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
            @if($latestRankedStats)
                <div class="card yellow mb-3">
                    <div class="card-body">
                        <h4 class="card-title">{{ __('Ranked Statistics') }}</h4>
                        <div class="d-flex flex-column">
                            <div class="d-flex justify-content-between mb-2">
                                <span>{{ __('Games') }}</span>
                                <span>{{ $latestRankedStats['total_games'] }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>{{ __('Play time') }}</span>
                                <span>{{ $latestRankedStats['total_duration'] }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>{{ __('Rating') }}</span>
                                <span>{{ $latestRankedStats['total_elo'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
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
                            <span>{{ __('Play time') }}</span>
                            <span>{{ $totalDuration }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card yellow mb-3">
                <div class="card-body">
                    <h4 class="card-title">{{ __('Frequently Played With') }}</h4>
                    <div class="d-flex flex-column">
                        @foreach($frequentlyPlayedWithPlayers as $Favoplayer)
                            <div class="d-flex justify-content-between mb-2">
                                <span>{{ $Favoplayer->name }}</span>
                                <span>{{ $Favoplayer->matches_played_together }} games</span>
                            </div>
                        @endforeach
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
                        <livewire:player-games-table :playerId="$player->id" lazy />
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
