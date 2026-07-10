@extends('layouts.main')


@section('title')
{{ $newsItem->title }} | {{ config('app.name') }}
@endsection

@section('description')
{{ $newsItem->description }}
@endsection

@section('og_image')
{{ asset('storage/' . $newsItem->image) }}
@endsection

@section('og_type', 'article')


@section('meta')
    @php
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'NewsArticle',
            'headline' => $newsItem->title,
            'image' => [
                $newsItem->image ? asset('storage/' . $newsItem->image) : asset('images/default-news.jpg')
            ],
            'datePublished' => $newsItem->created_at ? $newsItem->created_at->toIso8601String() : ''
        ];
    @endphp

    <script type="application/ld+json">
        {!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endsection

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
        Опубліковано: {{ $newsItem->publishead_at->format('d.m.Y ') }}
    </p>

    @if($newsItem->image)
        <img src="{{ asset('storage/' . $newsItem->image) }}" 
             class="img-fluid rounded-4 mb-4 shadow-sm w-100" 
             alt="{{ $newsItem->title }}">
    @endif

    <div class="news-content mb-5">
        {!! $newsItem->content !!}
    </div>

    @if($newsItem->images && $newsItem->images->isNotEmpty())
        <div class="news-gallery mt-5 pt-4 border-top">
            <h4 class="mb-4" style="color: #042C22;">Фотогалерея</h4>
            <div class="row g-3">
               @foreach($newsItem->images as $imageRow)
            
            {{-- 2. Перебираємо масив фотографій всередині одного запису --}}
            @foreach($imageRow->image as $path)
            
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="{{ asset('storage/' . $path) }}" data-lightbox="gallery">
                        <img src="{{ asset('storage/' . $path) }}" 
                             class="img-fluid rounded-3 border shadow-sm" 
                             style="width: 100%; height: 200px; object-fit: cover; transition: transform 0.2s;" 
                             onmouseover="this.style.transform='scale(1.03)'" 
                             onmouseout="this.style.transform='scale(1)'"
                             alt="Фото новини">
                    </a>
                </div>
                
            @endforeach
            
        @endforeach
            </div>
        </div>
        @endif

    <div class="mt-5 pt-4 border-top">
        <a href="{{ route('news', ['locale' => app()->getLocale()]) }}" class="btn btn-outline-secondary">
            ← Повернутися до списку новин
        </a>
    </div>
</article>
</div>   
</div>  
</div>   
</section>

@endsection 

