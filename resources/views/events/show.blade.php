@extends('layout.app')

@section('title', $event->title)

@section('content')
    <div class="row pt-3">
        <div class="col-md-12">
            <div class="card yellow">
                <img src="assets/uploads/{{ $event->image }}" class="newsarticle card-img-top" alt="News Image">
                <div class="card-body">
                    <h3 class="card-title">{{ $event->title }}</h3>
                    <p class="card-text">{!! $event->description !!}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
