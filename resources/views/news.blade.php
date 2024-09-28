@extends('layout.app')

@section('title','News')

@section('content')

    <div class="row pt-3">
        @if($news->isEmpty())
            <div class="col-md-12">
                <div class="card red">
                    <div class="card-body">
                        <p class="card-text">{{ __('No news yet') }}</p>
                    </div>
                </div>
            </div>
        @endif
        @foreach($news as $article)
            <div class="col-lg-6 col-md-6 col-sm-12 mb-3">
                <div class="card blue">
                    <img src="assets/uploads/{{ $article->image }}" class="news card-img-top" alt="News image">
                    <div class="card-body text-white">
                        <h5 class="card-title">{{ $article->title }}</h5>
                        <p class="card-text">
                            {{ substr(strip_tags($article->content), 0, 100) . '...' }}
                        </p>
                        <div class="d-grid mt-2">
                            <a href="{{ route('news.show', ['slug' => $article->slug]) }}" class="btn btn-success btn-sm" type="button">{{ __('Read') }}</a>
                        </div>
                    </div>

                </div>
            </div>
        @endforeach

    </div>

@endsection
