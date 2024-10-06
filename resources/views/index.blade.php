@extends('layout.app')

@section('content')
    <div class="row pt-3">
        <div class="col-md-3">
            <div class="card blue mb-2">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between">
                        <h5 class="card-title">Games Today:</h5>
                        <p class="h5 mb-0">{{ $gamesToday }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card blue mb-2">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between">
                        <h5 class="card-title">Games Yesterday:</h5>
                        <p class="h5 mb-0">{{ $gamesYesterday }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card blue mb-2">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between">
                        <h5 class="card-title">Total Games</h5>
                        <p class="h5 mb-0">{{ $totalGames }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card blue mb-3">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between">
                        <h5 class="card-title">Total Players</h5>
                        <p class="h5 mb-0">{{ $totalPlayers }}</p>
                    </div>
                </div>
            </div>
{{--            <div class="card blue">--}}
{{--                <div class="card-body">--}}
{{--                    <h3 class="card-title text-white">Top 5 (total score)</h3>--}}
{{--                    @if($participants->isEmpty())--}}
{{--                        <div class="col-md-12">--}}
{{--                            <div class="card red">--}}
{{--                                <div class="card-body">--}}
{{--                                    <p class="card-text">No results (yet)</p>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    @endif--}}
{{--                    @foreach ($participants->take(5) as $index => $participant)--}}
{{--                        <a href="{{ route('player.show', $participant->player->name) }}" class="text-decoration-none">--}}
{{--                            <div class="d-flex align-items-center mb-2 p-2 rounded gold">--}}
{{--                                <div class="me-2 p-2 d-flex align-items-center justify-content-center" style="background-color: #d4af37; width: 50px; height: 50px; border-radius: 5px;">--}}
{{--                                    <span class="text-dark fw-bold">{{ $index + 1 }}</span>--}}
{{--                                </div>--}}
{{--                                <div class="flex-grow-1 text-dark fw-bold">--}}
{{--                                    {{ $participant->player->name }} (Score {{ $participant->total_score }})--}}
{{--                                </div>--}}
{{--                                <div class="ms-2">--}}
{{--                                    <img src="assets/dragons/gold.png" alt="Golden Dragon" style="height: 40px;">--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </a>--}}
{{--                    @endforeach--}}
{{--                </div>--}}
{{--            </div>--}}
        </div>
    </div>
    <div class="row">
        <!-- Left Side: Latest Matches Section -->
        <div class="col-md-8">
            <div class="card yellow mb-3">
                <img src="assets/images/promo_battle.gif" class="home card-img-top" alt="Battleball:rebound promo">
                <div class="card-body">
                    <h2 class="card-title">Ready, set, bounce!</h2>
                    <p class="card-text">Welcome to the unofficial Battleball:Rebound fansite! Here you can find your own matches and view those of other players. The website is still under construction and will be continuously expanded. Please note that some data may be incomplete, but we’re working to improve this. Stay tuned for updates. </p>
                    <p>"Ready, set, bounce!" -  ICE..Skater</p>
                </div>
            </div>
            <div class="card blue mb-3">
                <div class="card-body text-white">
                    <div class="d-flex match-info justify-content-between">
                        <div><h4>Latest Matches</h4></div>
                    </div>
                </div>
            </div>
            @foreach($lastGames as $game)
                @php
                    $participants = $game->teams->map(function($team) {
                        return $team->participants;
                    })->map(function($participants) {
                        return $participants->count();
                    })->implode(' vs ')
                @endphp
                <div class="card blue mb-3">
                    <img src="{{ $game->map->image }}" class="card-img-top" alt="Battleball Map">
                    <div class="card-body text-white">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="d-flex justify-content-between mb-2">
                                    {{ __('Duration') }}: {{ \Carbon\Carbon::createFromTimestampMs($game->duration)->format('i:s') }}
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    {{ __('Teams') }}: {{ $game->teams->count() }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex justify-content-between mb-2">
                                    {{ __('Ranked') }}: {{ $game->ranked ? 'Yes' : 'No' }}
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    {{ __('Team Comp') }}: {{ $participants }}
                                </div>
                            </div>
                        </div>
                        <div class="d-grid mt-2">
                            <a href="{{ route('matches.show', ['match' => $game->id]) }}" class="btn btn-success btn-sm" type="button">View match</a>
                        </div>
                    </div>
                    <div class="card-footer text-center">
                        <small class="text-white"><em>{{ __('Played at') }}: {{ \Carbon\Carbon::createFromTimestampMs($game->creation)->diffForHumans() }}</em></small>
                    </div>
                </div>
            @endforeach
        </div>
        <!-- Right Side: Latest News and Latest Event -->
        <div class="col-md-4">
            <!-- Latest News Section (half hoogte) -->
            <div class="card blue mb-3">
                <div class="card-body text-white">
                    <div class="d-flex match-info justify-content-between">
                        <div><h4>Latest News</h4></div>
                    </div>
                </div>
            </div>
            <div class="row">
                @if($lastNews->isEmpty())
                    <div class="col-md-12">
                        <div class="card red mb-3 ">
                            <div class="card-body">
                                <p class="card-text">{{ __('No news yet') }}</p>
                            </div>
                        </div>
                    </div>
                @else
                    @foreach($lastNews as $article)
                        <div class="col-md-12 mb-3">
                            <div class="card blue">
                                <img src="assets/uploads/{{ $article->image }}" class="card-img-top" alt="{{ $article->title }}">
                                <div class="card-body text-white">
                                    <h5 class="card-title">{{ $article->title }}</h5>
                                    <p class="card-text">
                                        {{ substr(strip_tags($article->content), 0, 100) . '...' }}
                                    </p>
                                    <div class="d-grid mt-2">
                                        <a href="{{ route('news.show', ['slug' => $article->slug]) }}" class="btn btn-success btn-sm" type="button">{{ __('Read') }}</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

            <!-- Latest Event Section (volle breedte onder de nieuwsberichten) -->
            <div class="card blue mb-3">
                <div class="card-body text-white">
                    <div class="d-flex match-info justify-content-between">
                        <div><h4>Latest Event</h4></div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 mb-3">
                    <div class="card red">
                        <div class="card-body">
                            <p class="card-text">{{ __('No events yet') }}</p>
                        </div>
                    </div>
{{--                    <div class="card blue">--}}
{{--                        <img src="" class="card-img-top" alt="">--}}
{{--                        <div class="card-body text-white">--}}
{{--                            <h5 class="card-title">Test</h5>--}}
{{--                            <p class="card-text">--}}
{{--                                Test--}}
{{--                            </p>--}}
{{--                            <div class="d-grid mt-2">--}}
{{--                                <a href="#" class="btn btn-success btn-sm" type="button">{{ __('Read More') }}</a>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
                </div>
            </div>
        </div>
    </div>
@endsection
