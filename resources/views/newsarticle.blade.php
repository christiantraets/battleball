@extends('layout.app')

@section('title', $news->title)
@section('description', substr(strip_tags($news->content), 0, 100) . '...')
@section('meta_image', asset('assets/uploads/'.$news->image) ?? asset('assets/images/default.png'))
@section('meta_url', url()->current())

@section('content')
    <div class="row pt-3">
        <div class="col-md-8">
            <div class="card yellow">
                <img src="assets/uploads/{{ $news->image }}" class="newsarticle card-img-top" alt="News Image">
                <div class="card-body">
                    <h3 class="card-title">{{ $news->title }}</h3>
                    <p class="card-text">{!! $news->content !!}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card white">
                <div class="card-body">
                    <h4 class="card-title">Other news</h4>
                    @foreach($otherNews as $article)
                        <div class="card blue mb-3">
                            <img src="assets/uploads/{{ $article->image }}" class="card-img-top" alt="{{ $article->title }}">
                            <div class="card-body text-white">
                                <h5 class="card-title">{{ $article->title }}</h5>
                                <p class="card-text">
                                    {{ substr(strip_tags($article->content), 0, 100) . '...' }}
                                </p>
                                <div class="d-grid mt-2">
                                    <a href="{{ route('news.show', ['slug' => $article->slug]) }}" class="btn btn-success btn-sm" type="button">{{ __('Read article') }}</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
