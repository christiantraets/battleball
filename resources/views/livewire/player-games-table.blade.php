<div>
    <div id="recent-matches" class="d-flex justify-content-between align-items-center">
        <h3 class="card-title">{{ __('Recent Matches') }}</h3>
        <button wire:click="refreshData" class="btn btn-outline-dark mb-2">
            {{ __('Refresh') }}
        </button>
    </div>

    <div class="table-container position-relative">
        <!-- Grijze overlay tijdens het laden, beperkt tot het tabelgedeelte -->
        <div wire:loading.class="loading-overlay-active" class="loading-overlay">
            <img src="assets/images/progress_habbos.gif" alt="Loading" style="width: 100px;">
        </div>

        <!-- Tabelinhoud -->
        <div>
            @if($games->isEmpty())
                <div class="alert alert-warning">{{ __('No results (yet)') }}</div>
            @else
                <table class="table table-responsive table-borderless table-striped">
                    <thead>
                    <tr>
                        <th>{{ __('Datetime') }}</th>
                        <th>{{ __('Personal Score') }}</th>
                        <th>{{ __('ELO Adjustment') }}</th>
                        <th>{{ __('Duration') }}</th>
                        <th>{{ __('Ranked') }}</th>
                        <th>{{ __('Action') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($games as $game)
                        @php
                            $participant = $game->participants->where('player_id', $playerId)->first();
                        @endphp
                        <tr>
                            <td>
                                @if(isset($game->is_correction))
                                    <span class="text-warning">Correction</span><br>
                                    <small>{{ \Carbon\Carbon::createFromTimestampMs($game->creation)->format('d-m-Y H:i') }}</small>
                                @else
                                    {{ \Carbon\Carbon::createFromTimestampMs($game->creation)->format('d-m-Y H:i') }}
                                @endif
                            </td>
                            <td>{{ $participant ? $participant->gamescore : 'N/A' }}</td>
                            <td>{{ $participant ? $participant->ratingadjustment : 'N/A' }}</td>
                            <td>
                                @if(isset($game->is_correction))
                                    N/A
                                @else
                                    {{ \Carbon\Carbon::createFromTimestampMs($game->duration)->format('i:s') }}
                                @endif
                            </td>
                            <td>
                                @if(isset($game->is_correction))
                                    <span class="badge bg-info text-white">Correction</span>
                                @else
                                    {!! $game->ranked ? '<span class="badge text-bg-warning">Yes</span>' : '<span class="badge text-bg-secondary">No</span>' !!}
                                @endif
                            </td>
                            <td>
                                @if(isset($game->is_correction))
                                    {{-- Laat leeg of toon tekst als je wil --}}
                                @else
                                    <a href="{{ route('matches.show', ['match' => $game->id]) }}" class="btn btn-success">{{ __('View') }}</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

                {{ $games->links(data: ['scrollTo' => '#recent-matches']) }} <!-- Paginering -->
            @endif
        </div>
    </div>
</div>
