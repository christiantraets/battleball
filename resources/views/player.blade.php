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
                                <img src="https://habboden.com/habbo-imaging/{{ $player->name }}?action=wav&crr=0&gesture=sml" alt="Image of {{ $player->name }}" style="height: 220px; width: auto">
                            @else
                                <img src="assets/images/bb-avatar.png" alt="Battleball player">
                            @endif
                            <h4 class="card-title mt-2">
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
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title">{{ __('Recent Matches') }}</h3>
                        <button id="refreshTable" class="btn btn-outline-dark mb-2">{{ __('Refresh') }}</button>
                    </div>

                    @if($player->games->isEmpty())
                        <div class="col-md-12">
                            <div class="card red">
                                <div class="card-body">
                                    <p class="card-text">{{ __('No results (yet)') }}</p>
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

    <script>
        $('#refreshTable').on('click', function() {
            const $button = $(this);

            // Disable de knop direct na klikken
            $button.prop('disabled', true);

            $.ajax({
                url: '{{ route('player.refresh') }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    player_id: '{{ $player->id }}'
                },
                success: function(response) {
                    setTimeout(function() {
                        window.LaravelDataTables["games-table"].ajax.reload();
                    }, 5000);

                },
                error: function(xhr) {
                    console.log('Error refreshing data', xhr);
                },
                complete: function() {
                    setTimeout(function() {
                        $button.prop('disabled', false);
                    }, 5000);
                }
            });
        });
    </script>
@endpush
