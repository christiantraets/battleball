<div class="row">

    <!-- Filteroptie voor gediskwalificeerde spelers en totaal aantal spelers -->
    <div class="col-md-12 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span>{{ __('Total players this season') }}: {{ $total_players }}</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <img src="{{ asset('assets/images/alert_triangle.gif') }}"
                             alt="Information"
                             data-bs-toggle="tooltip"
                             data-bs-placement="left"
                             title="{{ __('This is an unofficial/experimental leaderboard and may be incomplete.') }}"
                        >
                        <button wire:click="toggleFilter" class="btn {{ $filterDisqualified ? 'btn-danger' : 'btn-primary' }}">
                            {{ $filterDisqualified ? 'Show Disqualified Players' : 'Hide Disqualified Players' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($participants->isEmpty())
        <div class="col-md-12">
            <div class="card red">
                <div class="card-body">
                    <p class="card-text">No results (yet)</p>
                </div>
            </div>
        </div>
    @else
        <!-- <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-body">
                    <p class="card-text">{{ __('This is an unofficial/experimental leaderboard and may be incomplete. Check out the official leaderboard on Habbo Origins') }}</p>
                </div>
            </div>
        </div> -->

        <!-- Leaderboard eerste kolom -->
        <div class="col-md-6">
            @foreach ($participants->take(20) as $index => $participant)
                @php
                    // Kleur- en afbeeldingsklassen bepalen op basis van de index
                    $bg_color = $index < 5 ? 'gold' : ($index < 15 ? 'silver' : 'brons');
                    $img_src = $index < 5 ? 'assets/dragons/gold.png' : ($index < 15 ? 'assets/dragons/silver.png' : 'assets/dragons/bronze.png');
                    $number_bg_color = $index < 5 ? '#d4af37' : ($index < 15 ? '#b0b0b0' : '#8c6239');
                @endphp
                <a href="{{ route('player.show', $is_new_season ? $participant->name : $participant->player->name) }}" class="text-decoration-none">
                    <div class="d-flex align-items-center mb-2 p-2 rounded  {{ $bg_color }}">
                        <div class="me-2 p-2 d-flex align-items-center justify-content-center" style="background-color: {{ $number_bg_color }}; width: 50px; height: 50px; border-radius: 5px;">
                            <span class="text-dark fw-bold">{{ $index + 1 }}</span>
                        </div>
                        <div class="flex-grow-1 text-dark fw-bold">
                            {{ $is_new_season ? $participant->name : $participant->player->name }}
                            ({{ $is_new_season ? 'Rating' : 'Score' }}
                            {{ $is_new_season ? $participant->elo : $participant->total_score }})
                            <i class="fas fa-gamepad" data-bs-toggle="tooltip" data-bs-title="Number of matches played: {{ $is_new_season ? $participant->totalGames : $participant->total_games }}"></i>
                        </div>
                        <div class="ms-2 d-flex align-items-center">
                            <!-- Toon het diskwalificatie-icoon indien van toepassing, voor de Rank Icon -->
                            @if(($is_new_season ? $participant : $participant->player)->disqualifications->where('tournament_id', $tournament->id)->isNotEmpty())
                            <img src="{{ asset('assets/images/mod_2.gif') }}" alt="Disqualified"
                                     data-bs-toggle="tooltip"
                                     data-bs-title="This player has been disqualified from the official leaderboard."
                                     style="height: 40px; margin-right: 10px;">
                            @endif
                            <!-- Rank Icon -->
                            <img src="{{ $img_src }}" alt="Rank Icon" style="height: 40px;">
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <!-- Leaderboard tweede kolom -->
        <div class="col-md-6">
            @foreach ($participants->slice(20,20) as $index => $participant)
                @php
                    // Zelfde logica voor kleuren en afbeeldingen
                    $bg_color = $index < 5 ? 'gold' : ($index < 15 ? 'silver' : 'brons');
                    $img_src = $index < 5 ? 'assets/dragons/gold.png' : ($index < 15 ? 'assets/dragons/silver.png' : 'assets/dragons/bronze.png');
                    $number_bg_color = $index < 5 ? '#d4af37' : ($index < 15 ? '#b0b0b0' : '#8c6239');
                @endphp
                <a href="{{ route('player.show', $is_new_season ? $participant->name : $participant->player->name) }}" class="text-decoration-none">
                    <div class="d-flex align-items-center mb-2 p-2 rounded  {{ $bg_color }}">
                        <div class="me-2 p-2 d-flex align-items-center justify-content-center" style="background-color: {{ $number_bg_color }}; width: 50px; height: 50px; border-radius: 5px;">
                            <span class="text-dark fw-bold">{{ $index + 1 }}</span> <!-- Let op dat we hier 21 gebruiken -->
                        </div>
                        <div class="flex-grow-1 text-dark fw-bold">
                            {{ $is_new_season ? $participant->name : $participant->player->name }}
                            ({{ $is_new_season ? 'Rating' : 'Score' }}
                            {{ $is_new_season ? $participant->elo : $participant->total_score }})
                            <i class="fas fa-gamepad" data-bs-toggle="tooltip" data-bs-title="Number of matches played: {{ $is_new_season ? $participant->totalGames : $participant->total_games }}"></i>
                        </div>
                        <div class="ms-2 d-flex align-items-center">
                            <!-- Toon het diskwalificatie-icoon indien van toepassing, voor de Rank Icon -->
                            @if(($is_new_season ? $participant : $participant->player)->disqualifications->where('tournament_id', $tournament->id)->isNotEmpty())
                            <img src="{{ asset('assets/images/mod_2.gif') }}" alt="Disqualified"
                                     data-bs-toggle="tooltip"
                                     data-bs-title="This player has been disqualified from the official leaderboard."
                                     style="height: 40px; margin-right: 10px;">
                            @endif
                            <!-- Rank Icon -->
                            <img src="{{ $img_src }}" alt="Rank Icon" style="height: 40px;">
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <!-- Uitklapbaar gedeelte voor spelers 41-200 met Bootstrap collapse -->
        <div class="col-md-12 mt-4">
            <div class="text-white p-3 rounded" style="background-color: #9e9596; cursor: pointer;" data-bs-toggle="collapse" data-bs-target="#extendedLeaderboard" aria-expanded="false" aria-controls="extendedLeaderboard">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Show more players (41-200)</h5>
                    <i class="fas fa-plus"></i>
                </div>
            </div>
            <div class="collapse mt-3" id="extendedLeaderboard">
                <div class="row">
                    @for ($i = 40; $i < min(200, $participants->count()); $i += 3)
                        @for ($j = 0; $j < 3; $j++)
                            @php
                                $participant = $participants[$i + $j] ?? null;
                                $rank = $i + $j + 1;
                            @endphp

                            @if($participant)
                                <div class="col-md-4 mb-2">
                                    <div class="d-flex align-items-center p-2 rounded bg-white">
                                        <div class="me-2 p-2 d-flex align-items-center justify-content-center"
                                             style="background-color: #f0f0f0; width: 50px; height: 50px; border-radius: 5px;">
                                            <span class="text-dark fw-bold">{{ $rank }}</span>
                                        </div>
                                        <div class="flex-grow-1 text-dark fw-bold">
                                            <a href="{{ route('player.show', $participant->player->name) }}" class="text-decoration-none text-dark">
                                                {{ $participant->player->name }} ({{ $is_new_season ? 'Rating' : 'Score' }} {{ $participant->total_score }})
                                                <i class="fas fa-gamepad"
                                                   data-bs-toggle="tooltip"
                                                   data-bs-title="Number of matches played: {{ $participant->total_games }}"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endfor
                    @endfor
                </div>
            </div>
        </div>
    @endif
</div>
