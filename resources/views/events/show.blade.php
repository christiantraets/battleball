@extends('layout.app')

@section('title', $event->title)

@section('content')
    <div class="row pt-3">
        <div class="col-md-4">
            <div class="card yellow">
                <img src="assets/uploads/{{ $event->image }}" class="newsarticle card-img-top" alt="News Image">
                <div class="card-body">
                    <h4 class="card-title">{{ __('Details') }}</h4>
                    <div class="d-flex flex-column">
                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ __('Start event') }}</span>
                            <span>{{ \Carbon\Carbon::parse($event->start_date)->format('d-m-Y H:i') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ __('End event') }}</span>
                            <span>{{ \Carbon\Carbon::parse($event->end_date)->format('d-m-Y H:i') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ __('Submitted by') }}</span>
                            <span>{{ $event->creator }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card white">
                <div class="card-body">
                    <h3 class="card-title">{{ $event->title }}</h3>
                    <p class="card-text">{!! $event->description !!}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
