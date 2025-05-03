@extends('layout.app')

@section('title', 'Habbo Info')

@section('content')
    <div class="row pt-3">
        <div class="col-md-6 offset-md-3">
            <div class="card white-matches shadow-sm">
                <div class="card-body text-center">
                    <h4 class="mb-3">Find your Habbo profile</h4>

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    @if($errors->has('throttle'))
                        <div class="alert alert-warning">
                            {{ $errors->first('throttle') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('player.search.handle') }}">
                        @csrf
                        <div class="mb-3">
                            <input type="text" name="name" class="form-control form-control-lg" placeholder="Enter your Habbo name" required>
                        </div>
                        <button type="submit" class="btn btn-success">View profile</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
