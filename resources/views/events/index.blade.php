@extends('layout.app')

@section('title','Events')

@section('content')

    <div class="row pt-3">
        @if($events->isEmpty())
            <div class="col-md-12">
                <div class="card red">
                    <div class="card-body">
                        <p class="card-text">{{ __('No events yet') }}</p>
                    </div>
                </div>
            </div>
        @endif
        @foreach($events as $event)
            <div class="col-lg-6 col-md-6 col-sm-12 mb-3">
                <div class="card blue">
                    <img src="assets/uploads/{{ $event->image }}" class="news card-img-top" alt="News image">
                    <div class="card-body text-white">
                        <h5 class="card-title">{{ $event->title }}</h5>
                        <p class="card-text">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="d-flex justify-content-between mb-2">
                                    {{ __('Start Date') }}: {{ $event->start_date }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex justify-content-between mb-2">
                                    {{ __('End Date') }}: {{ $event->end_date }}
                                </div>
                            </div>
                        </div>
                        </p>
                        <div class="d-grid mt-2">
                            <a href="{{ route('events.show', $event) }}" class="btn btn-success btn-sm" type="button">{{ __('View event') }}</a>
                        </div>
                    </div>

                </div>
            </div>
        @endforeach

    </div>

@endsection
