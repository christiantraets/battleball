@extends('layout.app')

@section('title', 'Badges')

@section('content')
    <div class="row pt-3">
        <div class="col-12">
            <div class="card white-matches shadow-sm mb-3">
                <div class="card-body">
                    <h3 class="mb-0">All badges</h3>
                </div>
            </div>
        </div>

        <div class="col-md-12 mb-3">
            <div class="card red">
                <div class="card-body text-center">
                    <p class="card-text">We're still working on this part, and data collection is ongoing. Some information may be incomplete.</p>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 g-3">
                @foreach($badges as $badge)
                    <div class="col">
                        <div class="card white-matches text-center h-100 shadow-sm">
                            <div class="card-body">
                                <a href="{{ route('badges.show', $badge->code) }}" class="text-decoration-none text-dark">
                                    <img src="{{ asset('assets/badges/' . $badge->image) }}"
                                         alt="{{ $badge->name }}"
                                         title="{{ $badge->name }}"
                                         style="height: 64px;">
                                    <h6 class="mt-2 mb-0">{{ $badge->name ?? $badge->code }}</h6>
                                </a>
                            </div>
                            <div class="card-footer">
                                <small class="text-muted">
                                    {{ $badge->players_count }} player{{ $badge->players_count === 1 ? '' : 's' }}
                                </small>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
