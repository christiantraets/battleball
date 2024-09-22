@extends('layout.app')

@section('title','Arenas')

@section('content')

    <div class="row pt-3">
        @foreach($maps as $map)
            <div class="col-lg-4 mb-3">
                <div class="card blue d-flex flex-column h-100">
                    <img src="{{ $map->image }}" class="maps card-img-top" alt="{{ $map->name }}">
                    <div class="card-body text-white d-flex flex-column">
                        <h3 class="card-title">{{ $map->name }}</h3>
                        <div class="row mb-2">
                            <div class="col-md-7">
                                <div class="d-flex justify-content-between">
                                    Used in {{ $map->games_count }} games
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="d-flex justify-content-between">
                                    Total Tiles: {{ $map->total_tiles }}
                                </div>
                            </div>
                        </div>
                        <div class="d-grid mt-auto">
                            <a href="#" class="btn btn-success btn-sm" type="button">View matches in this arena</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

@endsection
