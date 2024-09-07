@extends('layout.app')

@section('title', $page->title)

@section('content')
    <div class="row pt-3">
        <div class="col-md-12">
            <div class="card yellow">
                <div class="card-body">
                    <h3 class="card-title">{{ $page->title }}</h3>
                    <p class="card-text">{!! $page->content  !!}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
