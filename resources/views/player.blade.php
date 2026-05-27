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
                <a href="{{ route('player.stats', $player->name) }}" class="btn btn-outline-dark btn-lg mb-3" type="button">{{ __('View more statistics') }}</a>
            </div>
            <livewire:player-ranked-history :playerId="$player->id" lazy />
            <livewire:player-stats-summary :playerId="$player->id" lazy />
        </div>
        <div class="col-md-9">
            <div class="card white">
                <div class="card-body">
                    @if(!$hasGames)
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
