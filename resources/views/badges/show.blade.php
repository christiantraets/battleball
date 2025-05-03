@extends('layout.app')

@section('title', $badge->name)

@section('content')
    <div class="row pt-3">

        <div class="col-md-12 mb-3">
            <div class="card red">
                <div class="card-body text-center">
                    <p class="card-text">We're still working on this part, and data collection is ongoing. Some information may be incomplete.</p>
                </div>
            </div>
        </div>

        <div class="col-md-2">
            <div class="card white-matches mb-4 shadow-sm">
                <div class="card-body text-center">
                    <img src="{{ asset('assets/badges/'. $badge->image) }}"
                         alt="{{ $badge->name }}"
                         style="height: 80px;">
                    <h5 class="mt-3">{{ $badge->name ?? $badge->code }}</h5>

                    @if($badge->description)
                        <p class="text-muted small mt-2">{{ $badge->description }}</p>
                    @endif
                </div>
                <div class="card-footer text-center">
                    <small class="text-muted">
                        {{ $badge->players->count() }} player{{ $badge->players->count() === 1 ? '' : 's' }}
                    </small>
                </div>
            </div>
            <div class="d-grid mt-2">
                <a href="{{ route('badges.index') }}" class="btn btn-success btn-sm mb-3" type="button">
                    {{ __('Back to badges') }}
                </a>
            </div>
        </div>

        <div class="col-md-10">
           <div class="row row-cols-2 row-cols-sm-3 row-cols-md-5 g-4">
                @forelse($badge->players as $player)
                    <div class="col">
                        <div class="card white-matches text-center shadow-sm h-100">
                            <div class="card-body">
                                <a href="{{ route('player.show', ['name' => urlencode($player->name)]) }}" class="text-decoration-none text-dark">
                                    <img src="https://www.habbo.com/habbo-imaging/avatarimage?figure={{ $player->figureString }}&direction=2&head_direction=2&size=m&gesture=sml&format=.gif&action=wav"
                                         alt="{{ $player->name }}"
                                         style="height: 120px;">
                                    <div class="mt-2 fw-semibold small">{{ $player->name }}</div>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted">Nog geen spelers gevonden met deze badge.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
