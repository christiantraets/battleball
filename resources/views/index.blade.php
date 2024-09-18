@extends('layout.app')

@section('content')
    <div class="row pt-3">
        <div class="col-md-8 mb-3">
            <div class="card yellow">
                <img src="assets/images/promo_battle.gif" class="home card-img-top" alt="Battleball:rebound promo">
                <div class="card-body">
                    <h2 class="card-title">Ready, set, bounce!</h2>
                    <p class="card-text">Welcome to the unofficial Battleball:Rebound fansite! Here you can find your own matches and view those of other players. The website is still under construction and will be continuously expanded. Please note that some data may be incomplete, but we’re working to improve this. Stay tuned for updates. </p>
                    <p>"Ready, set, bounce!" -  ICE..Skater</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card blue mb-2">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between">
                        <h5 class="card-title">Games Today:</h5>
                        <p class="h5 mb-0">{{ $gamesToday }}</p>
                    </div>
                </div>
            </div>
            <div class="card blue mb-2">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between">
                        <h5 class="card-title">Games Yesterdag:</h5>
                        <p class="h5 mb-0">{{ $gamesYesterday }}</p>
                    </div>
                </div>
            </div>
            <div class="card blue mb-2">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between">
                        <h5 class="card-title">Total Games</h5>
                        <p class="h5 mb-0">{{ $totalGames }}</p>
                    </div>
                </div>
            </div>
            <div class="card blue mb-3">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between">
                        <h5 class="card-title">Total Players</h5>
                        <p class="h5 mb-0">{{ $totalPlayers }}</p>
                    </div>
                </div>
            </div>
            <div class="card blue">
                <div class="card-body">
                    <h3 class="card-title text-white">Top 5 (total score)</h3>
                    @if($participants->isEmpty())
                        <div class="col-md-12">
                            <div class="card red">
                                <div class="card-body">
                                    <p class="card-text">No results (yet)</p>
                                </div>
                            </div>
                        </div>
                    @endif
                    @foreach ($participants->take(5) as $index => $participant)
                        <a href="{{ route('player.show', $participant->player->name) }}" class="text-decoration-none">
                            <div class="d-flex align-items-center mb-2 p-2 rounded gold">
                                <div class="me-2 p-2 d-flex align-items-center justify-content-center" style="background-color: #d4af37; width: 50px; height: 50px; border-radius: 5px;">
                                    <span class="text-dark fw-bold">{{ $index + 1 }}</span>
                                </div>
                                <div class="flex-grow-1 text-dark fw-bold">
                                    {{ $participant->player->name }} (Score {{ $participant->total_score }})
                                </div>
                                <div class="ms-2">
                                    <img src="assets/dragons/gold.png" alt="Golden Dragon" style="height: 40px;">
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
