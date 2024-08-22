@extends('layout.app')

@section('title','Leaderboard')

@section('content')
<div class="row pt-3">
    <div class="col-md-12">
        <div class="card leaderboard-card">
            <div class="card-header leaderboard">
                <h3 class="leaderboard-inside text-center">Leaderboard (unofficial)</h3>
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
                    @endif
                        <div class="col-md-12 mb-3">
                            <div class="card">
                                <div class="card-body">
                                    <p class="card-text">This is an unofficial/experimental leaderboard and may be incomplete. Check out the official leaderboard on Habbo Origins</p>
                                </div>
                            </div>
                        </div>
                    <!-- Eerste kolom -->
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tbody>
                            @foreach ($participants->take(20) as $index => $participant)
                                @php
                                    $class = $index < 5 ? 'table-warning' : ($index < 15 ? 'table-secondary' : 'table-danger');
                                    $bg_class = $index < 5 ? 'gold' : ($index < 15 ? 'silver' : 'brons');
                                    $img_class = $index < 5 ? 'assets/dragons/gold.png' : ($index < 15 ? 'assets/dragons/silver.png' : 'assets/dragons/bronze.png');
                                @endphp
                                <tr class="{{ $bg_class }}">
                                    <td>
                                        <div class="input-group">
                                            <span class="input-group-text {{ $bg_class }}">{{ $index + 1 }}</span>
                                            <input type="text" class="form-control {{ $bg_class }}" aria-label="Player name" value="{{ $participant->player->name }} (Score {{ $participant->total_score }})" disabled>
                                            <span class="input-group-text {{ $bg_class }}"><img src="{{ $img_class }}" alt="Golden Dragon"></span>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Tweede kolom -->
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tbody>
                            @foreach ($participants->slice(20) as $index => $participant)
                                @php
                                    $class = $index < 5 ? 'table-warning' : ($index < 15 ? 'table-secondary' : 'table-danger');
                                    $bg_class = $index < 5 ? 'gold' : ($index < 15 ? 'silver' : 'brons');
                                @endphp
                                <tr class="{{ $bg_class }}">
                                    <td>
                                        <div class="input-group">
                                            <span class="input-group-text {{ $bg_class }}">{{ $index }}</span>
                                            <input type="text" class="form-control {{ $bg_class }}" aria-label="Player name" value="{{ $participant->player->name }} (Score {{ $participant->total_score }})" disabled>
                                            <span class="input-group-text {{ $bg_class }}"><img src="https://www.habboassets.com/assets/furniture/rare_dragonlamp_8_icon.png" alt="Golden Dragon"></span>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
