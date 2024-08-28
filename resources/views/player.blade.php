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
                                <img src="https://www.habbo.com/habbo-imaging/avatarimage?figure={{ $player->figureString }}&size=l&direction=2&head_direction=2&crr=0&gesture=sml&frame=1&action=wav" alt="Habbo image">
                            @else
                                <img src="assets/images/bb-avatar.png" alt="Habbo image">
                            @endif
                            <h4 class="card-title mt-3">
                                {{ $player->name }}
                            </h4>
                        </div>

                    </div>
                </div>
            </div>
            <div class="card blue mb-3">
                <div class="card-body text-white">
                    <h4 class="card-title">{{ __('Ranked Statistics') }}</h4>
                    <table class="table table-borderless">
                        <tbody>
                        <tr>
                            <td>{{ __('Rank') }}</td>
                            <td>{{ $totalRank }}</td>
                        </tr>
                        <tr>
                            <td>{{ __('Total ranked games') }}</td>
                            <td>{{ $totalRankedGames }}</td>
                        </tr>
                        <tr>
                            <td>{{ __('Total ranked score') }}</td>
                            <td>{{ $totalRankedScore }}</td>
                        </tr>
                        <tr>
                            <td>{{ __('Play time') }}</td>
                            <td>{{ $totalRankedDuration }}</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card blue mb-3">
                <div class="card-body text-white">
                    <h4 class="card-title">{{ __('Statistics') }}</h4>
                    <table class="table table-borderless">
                        <tbody>
                            <tr>
                                <td>{{ __('Total games') }}</td>
                                <td>{{ $totalGames }}</td>
                            </tr>
                            <tr>
                                <td>{{ __('Total score') }}</td>
                                <td>{{ $totalScore }}</td>
                            </tr>
                            <tr>
                                <td>{{ __('Play time') }}</td>
                                <td>{{ $totalDuration }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-9">
            <div class="card white">
                <div class="card-body">
                    <h3 class="card-title">{{ __('Recent Matches') }}</h3>
                    @if($player->games->isEmpty())
                        <div class="col-md-12">
                            <div class="card red">
                                <div class="card-body">
                                    <p class="card-text">No results (yet)</p>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="table-responsive">
                        {{ $dataTable->table() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{ $dataTable->scripts(attributes: ['type' => 'module']) }}
@endpush
