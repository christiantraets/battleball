@extends('layout.app')

@section('content')
<div class="row pt-3">
    <div class="col-md-8">
        <div class="card yellow">
            <div class="card-body">
                <h3 class="card-title">Primary card title</h3>
                <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card blue">
            <div class="card-body">
                <h3 class="card-title text-white">Top 5</h3>
                <p class="card-text text-white">
                @if($participants->isEmpty())
                    <div class="col-md-12">
                        <div class="card red">
                            <div class="card-body">
                                <p class="card-text">No results (yet)</p>
                            </div>
                        </div>
                    </div>
                @endif
                <table class="table table-bordered table-hover">
                    <tbody>
                    @foreach ($participants->take(5) as $index => $participant)
                        <tr class="gold">
                            <div class="input-group mb-2">
                                <span class="input-group-text gold">{{ $index + 1 }}</span>
                                <input type="text" class="form-control gold" aria-label="Player name" value="{{ $participant->player->name }} (Score {{ $participant->total_score }})" disabled>
                                <span class="input-group-text gold"><img src="assets/dragons/gold.png" alt="Golden Dragon"></span>
                            </div>
                        </tr>
                    @endforeach
                    </tbody>
                </table></p>
            </div>
        </div>
    </div>
</div>
@endsection
