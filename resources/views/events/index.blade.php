@extends('layout.app')

@section('title','Events')

@section('content')

    <div class="row pt-3">
        <div class="col-md-12">
            <div class="card yellow">
                <div class="card-body d-flex align-items-center">
                    <h5 class="card-title mb-0">Are you organizing a Battleball event? </h5>
                    <div class="ms-auto">
                        <a href="{{ route('events.create') }}" class="btn btn-lg btn-success">{{ __('Create event') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="row pt-3">
        @php
            $futureEvents = $events->filter(function($event) {
                return \Carbon\Carbon::parse($event->end_date)->isFuture() && $event->is_approved === 1;
            });
        @endphp

        @if($futureEvents->isEmpty())
            <div class="col-md-12">
                <div class="card red">
                    <div class="card-body">
                        <p class="card-text">{{ __('No upcoming events') }}</p>
                    </div>
                </div>
            </div>
        @else
            @foreach($futureEvents as $event)
                <div class="col-lg-6 col-md-6 col-sm-12 mb-3">
                    <div class="card blue">
                        <img src="assets/uploads/{{ $event->image }}" class="news card-img-top" alt="News image">
                        <div class="card-body text-white">
                            <h5 class="card-title">{{ $event->title }}</h5>
                            <p class="card-text">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="d-flex justify-content-between mb-2">
                                        {{ __('Start Date') }}: {{ \Carbon\Carbon::parse($event->start_date)->format('d-m-Y H:i') }}
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex justify-content-between mb-2">
                                        {{ __('End Date') }}: {{ \Carbon\Carbon::parse($event->end_date)->format('d-m-Y H:i') }}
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
        @endif
    </div>

@endsection
