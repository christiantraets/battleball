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
                                <img src="https://www.habbo.com/habbo-imaging/avatarimage?figure={{ $player->figureString }}&direction=2&head_direction=2&size=l&gesture=sml&format=.gif&action=wav"
                                     alt="Image of {{ $player->name }}"
                                     style="height: 220px; width: auto;">
                            @else
                                <img src="{{ asset('assets/images/bb-avatar.png') }}" alt="Battleball player">
                            @endif

                            <h4 class="card-title mt-2">
                                {{ $player->name }}
                            </h4>

                            @if($player->motto)
                                <p class="fst-italic text-light small mb-0">"{{ $player->motto }}"</p>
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
                <a href="{{ route('player.show', $player->name) }}" class="btn btn-outline-dark btn-lg mb-3" type="button">{{ __('Back to profile') }}</a>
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
                    <h4 class="card-title">{{ __('Frequently Played With') }}</h4>
                    <div class="d-flex flex-column">
                        @foreach($frequentlyPlayedWithPlayers as $player_f)
                            <div class="d-flex justify-content-between mb-2">
                                <span>{{ $player_f->name }}</span>
                                <span>{{ $player_f->matches_played_together }} games</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <livewire:player-statistics :player="$player" lazy />
    </div>
@endsection
