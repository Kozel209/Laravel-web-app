@extends('layouts.main')

@section('header-title')
    {{ $newsItem->title }}
@endsection

@section('content')

<!-- Section detail view news -->

<section class="py-5" style="background-color: #F8F8F4;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <article class="news-show-wrapper">
                    <h1 class="fw-bolder mb-3 display-6" style="color: #042C22;">{{ $newsItem->title }}</h1>
                    
                    <p class="text-muted mb-4 border-bottom pb-3">
                        Опубліковано: {{ $newsItem->created_at->format('d.m.Y H:i') }}
                    </p>

                    @if($newsItem->image)
                        <img src="{{ asset('storage/' . $newsItem->image) }}" 
                             class="img-fluid rounded-4 mb-4 shadow-sm w-100" 
                             alt="{{ $newsItem->title }}">
                    @endif

                    <div class="news-content">
                        {!! $newsItem->content !!}
                    </div>

                    <div class="mt-5 pt-4 border-top">
                        <a href="{{ route('news') }}" class="btn btn-outline-secondary">
                            ← Повернутися до списку новин
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>
@endsection