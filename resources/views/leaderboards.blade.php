@extends('layout.app')

@section('title','All Leaderboards')

@section('content')
    <div class="row pt-3">
        <div class="col-lg-6 col-md-4 col-sm-12 mb-3">

            <div class="card yellow">
                <img src="assets/images/promo_battle.gif" class="card-img-top" alt="Battleball Map">
                <div class="card-body">
                    <h4 class="card-title text-center">{{ __('Casual Leaderboard') }}</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between mb-2">
                                <strong>{{ __('Start Date') }}:</strong> {{ '15 Aug 2024' }}
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <strong>{{ __('End Date') }}:</strong> {{ 'Infinity' }}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between mb-2">
                                <strong>{{ __('Games Played') }}:</strong> {{ \App\Models\Game::where('ranked', false)->count() }}
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <strong>{{ __('Status') }}:</strong> {{ __('Active') }}
                            </div>
                        </div>
                    </div>

                    <div class="d-grid mt-2">
                        <a href="{{ route('leaderboard.casual') }}" class="btn btn-success btn-sm" type="button">View full leaderboard</a>
                    </div>
                </div>
            </div>
        </div>
        @foreach($tournaments as $tournament)
            <div class="col-lg-6 col-md-4 col-sm-12 mb-3">

                <div class="card blue">
                    <img src="assets/images/promo_battle.gif" class="card-img-top" alt="Battleball Map">
                    <div class="card-body text-white">
                        <h4 class="card-title text-center">{{ $tournament->name }}</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="d-flex justify-content-between mb-2">
                                    <strong>{{ __('Start Date') }}:</strong> {{ \Carbon\Carbon::parse($tournament->start_date)->format('d M Y') }}
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <strong>{{ __('End Date') }}:</strong> {{ $tournament->end_date ? \Carbon\Carbon::parse($tournament->end_date)->format('d M Y') : __('Ongoing') }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex justify-content-between mb-2">
                                    <strong>{{ __('Games Played') }}:</strong> {{ $tournament->games->count() }}
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <strong>{{ __('Status') }}:</strong> {{ $tournament->end_date ? 'Ended' : 'Active' }}
                                </div>
                            </div>
                        </div>

                        <div class="d-grid mt-2">
                            <a href="{{ route('leaderboard.top40', ['tournamentId' => $tournament->id]) }}" class="btn btn-success btn-sm" type="button">View full leaderboard</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

@endsection
