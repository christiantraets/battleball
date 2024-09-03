@extends('layout.app')

@section('title', $news->title)

@section('content')
    <div class="row pt-3">
        <div class="col-md-12">
            <div class="card yellow">
                <img src="assets/uploads/{{ $news->image }}" class="news card-img-top" alt="News Image">
                <div class="card-body">
                    <h3 class="card-title">{{ $news->title }}</h3>
                    <p class="card-text">{!! $news->content !!}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
