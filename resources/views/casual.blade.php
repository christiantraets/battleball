@extends('layout.app')

@section('title','Casual Leaderboard')

@section('content')
    <div class="row pt-3">
        <div class="col-md-12">
            <div class="card leaderboard-card">
                <div class="card-header leaderboard">
                    <h3 class="leaderboard-inside text-center">Casual Leaderboard (unofficial)</h3>
                </div>

                <div class="card-body">
                    <div class="row">

                        @if($participants->isEmpty())
                            <div class="col-md-12">
                                <div class="card red">
                                    <div class="card-body">
                                        <p class="card-text">No results (yet)</p>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="col-md-12 mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <p class="card-text">{{ __('This is an unofficial/experimental leaderboard and may be incomplete. Check out the official leaderboard on Habbo Origins') }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Leaderboard eerste kolom -->
                            <div class="col-md-6">
                                @foreach ($participants->take(20) as $index => $participant)
                                    @php
                                        // Kleur- en afbeeldingsklassen bepalen op basis van de index
                                        $bg_color = $index < 5 ? 'gold' : ($index < 15 ? 'silver' : 'brons');
                                        $img_src = $index < 5 ? 'assets/dragons/gold.png' : ($index < 15 ? 'assets/dragons/silver.png' : 'assets/dragons/bronze.png');
                                        $number_bg_color = $index < 5 ? '#d4af37' : ($index < 15 ? '#b0b0b0' : '#8c6239');
                                    @endphp
                                    <a href="{{ route('player.show', $participant->player->name) }}" class="text-decoration-none">
                                        <div class="d-flex align-items-center mb-2 p-2 rounded  {{ $bg_color }}">
                                            <div class="me-2 p-2 d-flex align-items-center justify-content-center" style="background-color: {{ $number_bg_color }}; width: 50px; height: 50px; border-radius: 5px;">
                                                <span class="text-dark fw-bold">{{ $index + 1 }}</span>
                                            </div>
                                            <div class="flex-grow-1 text-dark fw-bold">
                                                {{ $participant->player->name }} (Score {{ $participant->total_score }})
                                            </div>
                                            <div class="ms-2 d-flex align-items-center">
                                                <!-- Rank Icon -->
                                                <img src="{{ $img_src }}" alt="Rank Icon" style="height: 40px;">
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>

                            <!-- Leaderboard tweede kolom -->
                            <div class="col-md-6">
                                @foreach ($participants->slice(20) as $index => $participant)
                                    @php
                                        // Zelfde logica voor kleuren en afbeeldingen
                                        $bg_color = $index < 5 ? 'gold' : ($index < 15 ? 'silver' : 'brons');
                                        $img_src = $index < 5 ? 'assets/dragons/gold.png' : ($index < 15 ? 'assets/dragons/silver.png' : 'assets/dragons/bronze.png');
                                        $number_bg_color = $index < 5 ? '#d4af37' : ($index < 15 ? '#b0b0b0' : '#8c6239');
                                    @endphp
                                    <a href="{{ route('player.show', $participant->player->name) }}" class="text-decoration-none">
                                        <div class="d-flex align-items-center mb-2 p-2 rounded  {{ $bg_color }}">
                                            <div class="me-2 p-2 d-flex align-items-center justify-content-center" style="background-color: {{ $number_bg_color }}; width: 50px; height: 50px; border-radius: 5px;">
                                                <span class="text-dark fw-bold">{{ $index + 21 }}</span> <!-- Let op dat we hier 21 gebruiken -->
                                            </div>
                                            <div class="flex-grow-1 text-dark fw-bold">
                                                {{ $participant->player->name }} (Score {{ $participant->total_score }})
                                            </div>
                                            <div class="ms-2 d-flex align-items-center">
                                                <!-- Toon het diskwalificatie-icoon indien van toepassing, voor de Rank Icon -->
                                                @if($participant->player->disqualifications->isNotEmpty())
                                                    <img src="{{ asset('assets/images/mod_2.gif') }}" alt="Disqualified"
                                                         data-toggle="tooltip"
                                                         title="This player has been disqualified from the official leaderboard."
                                                         style="height: 40px; margin-right: 10px;">
                                                @endif
                                                <!-- Rank Icon -->
                                                <img src="{{ $img_src }}" alt="Rank Icon" style="height: 40px;">
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function () {
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
@endpush
