@extends('layout.app')

@section('content')
    <div class="row pt-3">
        <div class="col-md-3">
            <div class="card blue mb-2">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between">
                        <h5 class="card-title mb-0">{{ __('Games Today') }}</h5>
                        <p class="h5 mb-0">{{ $gamesToday }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card blue mb-2">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between">
                        <h5 class="card-title mb-0">{{ __('Games Yesterday') }}</h5>
                        <p class="h5 mb-0">{{ $gamesYesterday }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card blue mb-2">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between">
                        <h5 class="card-title mb-0">{{ __('Total Games') }}</h5>
                        <p class="h5 mb-0">{{ $totalGames }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card blue mb-3">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between">
                        <h5 class="card-title mb-0">{{ __('Total Players') }}</h5>
                        <p class="h5 mb-0">{{ $totalPlayers }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <!-- Left Side: Latest Matches Section -->
        <div class="col-md-8">
            <div class="row">
                @foreach($lastGames as $index => $game)
                    @php
                        $participants = $game->teams->map(function($team) {
                            return $team->participants;
                        })->map(function($participants) {
                            return $participants->count();
                        })->implode(' vs ')
                    @endphp

                    <div class="col-md-6 mb-3">
                        <div class="card blue">
                            <img src="{{ $game->map->image }}" class="card-img-top" alt="Battleball Map">
                            <div class="card-body text-white">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="d-flex justify-content-between mb-2">
                                            {{ __('Ranked') }}: {{ $game->ranked ? 'Yes' : 'No' }}
                                        </div>
                                    </div>
                                    <div class="col-md-6">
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
                    </div>

                    <!-- Sluit de rij na twee kaarten en begin een nieuwe -->
                    @if(($index + 1) % 2 == 0)
            </div><div class="row">
                @endif
                @endforeach
            </div>
        </div>
        <!-- Right Side: Latest News and Latest Event -->
        <div class="col-md-4">
            <div class="card yellow mb-3">
                <img src="assets/images/promo_battle.gif" class="home card-img-top" alt="Battleball:rebound promo">
                <div class="card-body">
                    <h2 class="card-title">Ready, set, bounce!</h2>
                    <p class="card-text">BattleballRebound.com is a community project for fans of the iconic Habbo Hotel Battleball game. Our mission is to recreate the nostalgic experience for both old fans and new players. On our site, you can view match scores, explore tournament leaderboards, and track your progress on the casual leaderboard.</p>
                    <p class="card-text"><strong>Join Us!</strong>
                    <p class="card-text">Become part of our growing community, relive the excitement, and connect with other fans. Follow us on <a href="https://discord.gg/kaJhbEM26g" target="_blank">Discord</a> for the latest updates and events!</p>
                    <p>"Ready, set, bounce!" -  ICE..Skater</p>
                </div>
            </div>
            <!-- Latest News Section (half hoogte) -->
            <div class="card white mb-3">
                <div class="card-body">
                    <h4 class="card-title">{{ __('Latest News') }}</h4>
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
                            <div class="col-md-12 {{ !$loop->last ? 'mb-3' : '' }}">
                                <div class="card blue">
                                    <img src="assets/uploads/{{ $article->image }}" class="card-img-top" alt="{{ $article->title }}">
                                    <div class="card-body text-white">
                                        <h5 class="card-title">{{ $article->title }}</h5>
                                        <p class="card-text">
                                            {{ substr(strip_tags($article->content), 0, 100) . '...' }}
                                        </p>
                                        <div class="d-grid mt-2">
                                            <a href="{{ route('news.show', ['slug' => $article->slug]) }}" class="btn btn-success btn-sm" type="button">{{ __('Read article') }}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

            <div class="card white mb-3">
                <div class="card-body">
                    <h4 class="card-title">{{ __('Upcoming event') }}</h4>
                    @if($lastEvents->isEmpty())
                        <div class="col-md-12">
                            <div class="card red mb-3 ">
                                <div class="card-body">
                                    <p class="card-text">{{ __('No events yet') }}</p>
                                </div>
                            </div>
                        </div>
                    @else
                        @php
                            $futureEvents = $lastEvents->filter(function($event) {
                                return \Carbon\Carbon::parse($event->end_date)->isFuture();
                            });
                        @endphp

                        @if($futureEvents->isEmpty())
                            <div class="col-md-12">
                                <div class="card red mb-3 ">
                                    <div class="card-body">
                                        <p class="card-text">{{ __('No upcoming events') }}</p>
                                    </div>
                                </div>
                            </div>
                        @else
                            @foreach($futureEvents as $event)
                                <div class="col-md-12">
                                    <div class="card blue">
                                        <img src="assets/uploads/{{ $event->image }}" class="card-img-top" alt="{{ $event->title }}">
                                        <div class="card-body text-white">
                                            <h5 class="card-title">{{ $event->title }}</h5>
                                            <p class="card-text">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="d-flex justify-content-between mb-2">
                                                        {{ __('Start Date') }}: {{ \Carbon\Carbon::parse($event->start_date)->format('Y-m-d') }}
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="d-flex justify-content-between mb-2">
                                                        {{ __('End Date') }}: {{ \Carbon\Carbon::parse($event->end_date)->format('Y-m-d') }}
                                                    </div>
                                                </div>
                                            </div>
                                            </p>
                                            <div class="d-grid mt-2">
                                                <a href="{{ route('events.show', $event) }}" class="btn btn-success btn-sm" type="button">{{ __('View event') }}</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    @endif
                </div>
            </div>
            <div class="row">

            </div>
        </div>
    </div>
@endsection
