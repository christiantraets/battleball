@extends('layout.app')

@section('title','Create Event')

@section('content')
    <div class="row pt-3">
        <div class="col-lg-12 mb-3">
            <div class="col-lg-12 mb-3">
                <div class="card blue">
                    <img src="assets/images/promo_battle.gif" class="card-img-top">
                    <div class="card-body text-white">
                        <h3>{{ __('Create Event') }}</h3>
                        <p>Are you hosting a Battleball event and want to share it with the community? Fill out the form below to submit your event details for review. Once approved, your event will be featured on our website for all Battleball enthusiasts to see!</p>

                    </div>
                </div>
            </div>
            <div class="card yellow">
                <div class="card-body">
                    <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="title" class="form-label">{{ __('Event Host / Creator') }}</label>
                            <input type="text" class="form-control" id="creator" name="creator" required>
                        </div>
                        <div class="mb-3">
                            <label for="title" class="form-label">{{ __('Title event') }}</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">{{ __('Event Details') }}</label>
                            <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="start_date" class="form-label">{{ __('Start Date & Time (UTC)') }}</label>
                                <input type="datetime-local" class="form-control" id="start_date" name="start_date" required>
                            </div>
                            <div class="col-md-6">
                                <label for="end_date" class="form-label">{{ __('End Date & Time (UTC)') }}</label>
                                <input type="datetime-local" class="form-control" id="end_date" name="end_date" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label">{{ __('Event image') }}</label>
                            <input type="file" class="form-control" id="image" name="image" required>
                        </div>
                        <div style="display:none;">
                            <input type="text" name="email_check" value="">
                        </div>
                        <button type="submit" class="btn btn-lg btn-success">{{ __('Create') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
