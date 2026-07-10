@extends('layouts.main')

@section('header-title')
    {{ __('home.header_title') }}
@endsection

@section('content')
<!-- Home section -->
    <section class="hero-section  position-relative bg-light-theme">
        <div class="container py-4 py-lg-5">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <h1 class="display-4 fw-bolder text-white mb-2" style="font-family: 'Montserrat', sans-serif;">
                        {{ __('home.hero_title') }}
                    </h1>
                    <!-- Золотисто-оливковий підзаголовок -->
                    <h2 class="h3 mb-4 text-white" style="font-family: 'Montserrat', sans-serif;">
                        {{ __('home.hero_subtitle') }}
                    </h2>
                    <p class="fs-5 mb-5 text-white opacity-75" style="line-height: 1.6;">
                        {{ __('home.hero_desc') }}
                    </p>

                    <div class="d-flex flex-wrap gap-3">
                        <a href="#possibilities-section" class="btn btn-gold btn-lg px-4 py-3 rounded-2 fw-semibold d-flex align-items-center gap-2" style="font-size: 14px; letter-spacing: 0.5px;">
                            <!-- Іконка листочка -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path d="M8 0a.5.5 0 0 1 .5.5v10.293l4.146-4.147a.5.5 0 0 1 .708.708l-5 5a.5.5 0 0 1-.708 0l-5-5a.5.5 0 1 1 .708-.708L7.5 10.793V.5A.5.5 0 0 1 8 0z"/></svg>
                            {{ __('home.learn_more') }}
                        </a>
                        <a href="#latest-news" class="btn btn-outline-light btn-lg px-4 py-3 rounded-2 fw-semibold d-flex align-items-center gap-2" style="font-size: 14px; letter-spacing: 0.5px;">
                        
                            {{ __('home.latest_news') }}
                        </a>
                    </div>
                </div>
                                
        <div class="col-lg-6 mb-5 px-lg-3">
            <div class="diagonal-slider-wrapper p">
        <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
            <div class="carousel-indicators mb-3">
                @foreach($slides as $index => $slide)
                    <button type="button" 
                            data-bs-target="#heroCarousel" 
                            data-bs-slide-to="{{ $index }}" 
                            class="{{ $loop->first ? 'active' : '' }}" 
                            aria-current="{{ $loop->first ? 'true' : 'false' }}" 
                            aria-label="Слайд {{ $index + 1 }}">
                    </button>
                @endforeach
            </div>
            
            <div class="carousel-inner">
                @foreach($slides as $slide)
                    <div class="carousel-item {{ $loop->first ? 'active' : '' }} ">
                        <img src="{{ asset('storage/' . $slide->image) }}" class="d-block w-100 s" alt="{{ $slide->title }}">
                        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 rounded p-3 mb-4 mx-4">
                            <h5 class="text-gold fw-bold m-0" style="font-family: 'Montserrat', sans-serif;">
                                {{ $slide->title }}
                            </h5>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Попередній</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Наступний</span>
        </button>
    </div>
</div>
                
            </div>
        </div>
        <!-- Section about -->
        <section id="about-section" class="py-5 bg-light">
    <div class="container py-5">
        <div class="row align-items-center">
            
            <div class="col-lg-7 mb-5 mb-lg-0 pe-lg-5">
                <h2 class="display-6 fw-bold mb-4" style="color: #042C22; font-family: 'Montserrat', sans-serif;">
                    {{ __('home.about_title') }}
                </h2>
                <p class="fs-5 text-secondary" style="line-height: 1.7;">
                    {{ __('home.about_desc') }}
                </p>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 h-100" style="background-color: #ffffff; border-left: 5px solid #C7A84A !important;">
                    <div class="card-body p-4 p-lg-5">
                        
                        <div class="d-flex align-items-center mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="#C7A84A" class="me-3" viewBox="0 0 16 16">
                                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                <path d="M8 13A5 5 0 1 1 8 3a5 5 0 0 1 0 10zm0 1A6 6 0 1 0 8 2a6 6 0 0 0 0 12z"/>
                                <path d="M8 11A3 3 0 1 1 8 5a3 3 0 0 1 0 6zm0 1A4 4 0 1 0 8 4a4 4 0 0 0 0 8z"/>
                                <path d="M9.5 8a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/>
                            </svg>
                            <h3 class="h4 fw-bold mb-0" style="color: #042C22; font-family: 'Montserrat', sans-serif;">
                                {{ __('home.our_goal') }}
                            </h3>
                        </div>
                        
                        <p class="text-secondary mb-0" style="line-height: 1.6; font-size: 16px;">
                            {{ __('home.our_goal_desc') }}
                        </p>
                        
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
    </section>
    <!-- Section activiti areas -->
    <section id="activity-areas-section" class="py-5" style="background-color: #F8F8F4;">
        <div class="container py-4 py-lg-6">
            <div class="text-center mb-5">
                <h2 class="display-6 fw-bolder mb-3" style="color: #042C22; font-family: 'Montserrat', sans-serif;">
                    {{ __('activity.activity_title') }}
                </h2>
                <div class="mx-auto rounded" style="width: 80px; height: 4px; background-color: #C7A84A;"></div>
            </div>

            <div class="row g-4 d-flex justify-content-center custom-cards-grid">
                @foreach($activityAreas as $activityItem)
                <div class="col-12 col-md-6 col-lg-3">
                    
                    <div class="card h-100 d-flex flex-column justify-content-start align-items-center text-center p-4 bg-white border-0 shadow-sm rounded-4 direction-card p-2 p-md-3">
                        <div class="activity-card card-body  d-flex flex-column text-center">
                            <div class="icon-wrapper mx-auto mb-4 d-inline-flex align-items-center justify-content-center overflow-hidden" 
                    style="width: 80px; height: 80px; background-color: rgba(143, 179, 90, 0.1); border-radius: 50%;">
                    
                    @if($activityItem->image)
                        <img src="{{ asset('storage/' . $activityItem->image) }}" 
                            alt="{{ $activityItem->title }}" 
                            style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="#0A4A33" class="bi bi-cpu" viewBox="0 0 16 16">
                            <path d="M5 0a.5.5 0 0 1 .5.5V2h1V.5a.5.5 0 0 1 1 0V2h1V.5a.5.5 0 0 1 1 0V2h1V.5a.5.5 0 0 1 1 0V2A2.5 2.5 0 0 1 14 4.5h1.5a.5.5 0 0 1 0 1H14v1h1.5a.5.5 0 0 1 0 1H14v1h1.5a.5.5 0 0 1 0 1H14v1h1.5a.5.5 0 0 1 0 1H14a2.5 2.5 0 0 1-2.5 2.5v1.5a.5.5 0 0 1-1 0V14h-1v1.5a.5.5 0 0 1-1 0V14h-1v1.5a.5.5 0 0 1-1 0V14h-1v1.5a.5.5 0 0 1-1 0V14A2.5 2.5 0 0 1 2 11.5H.5a.5.5 0 0 1 0-1H2v-1H.5a.5.5 0 0 1 0-1H2v-1H.5a.5.5 0 0 1 0-1H2v-1H.5a.5.5 0 0 1 0-1H2A2.5 2.5 0 0 1 4.5 2V.5A.5.5 0 0 1 5 0m-.5 3A1.5 1.5 0 0 0 3 4.5v7A1.5 1.5 0 0 0 4.5 13h7a1.5 1.5 0 0 0 1.5-1.5v-7A1.5 1.5 0 0 0 11.5 3zM5 6.5A1.5 1.5 0 0 1 6.5 5h3A1.5 1.5 0 0 1 11 6.5v3A1.5 1.5 0 0 1 9.5 11h-3A1.5 1.5 0 0 1 5 9.5zM6.5 6a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5z"/>
                        </svg>
                    @endif

                </div>
                            <h5 class="card-title  fw-bold mb-3" style="color: #1F2937; font-size: 1.15rem; line-height: 1.5;">{{$activityItem -> title}}</h5>
                            
                            <p class="card-text mt-auto   text-muted" style="font-size: 0.95rem; line-height: 1.6;">
                                {{$activityItem->description}}
                            </p>

                        </div>
                    </div>
                </div>
                @endforeach
    </section>

    <!-- Possibilities section -->
    <section id="possibilities-section" class="possibilities-section  position-relative">
        <div class="container py-4 py-lg-5">
            
            
            <div class="text-center mb-5">
                <h1 class="display-5 fw-bolder text-white mb-3" style="font-family: 'Montserrat', sans-serif;">
                    {{ __('possibility.opportunities') }}
                </h1>
                <div class="mx-auto rounded decorative-line-gold"></div>
                <p class="text-white-50 mt-4 fs-5" style="max-width: 600px; margin: 0 auto;">
                    Інфраструктура, експертиза та підтримка для реалізації ваших інноваційних ідей
                </p>
            </div>

            <div class="row g-4 justify-content-center">
                @foreach($possobilities as $item)
                <div class="col-7 col-md-4 col-lg-3">
                    <div class="possibility-card  ">
                        <div class="possibility-icon-wrapper">
                            <img src="{{ asset('storage/' . $item->image) }}" class="possibility-img"> 
                        </div>
                        <p class="possibility-title  break-words">{{$item->description}}</p>
                    </div>
                </div>
                @endforeach
                </div>
            </div>
        </div>

        <!-- Section last news -->
        <section id="latest-news" class="latest-news-section py-5">
    <div class="container">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title mb-0">{{ __('news.latest_news') }}</h2>
            <a href="{{ route('news', ['locale' => app()->getLocale()]) }}" class="nav-link">
                {{ __('news.link') }}
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right ms-1" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8"/>
                </svg>
            </a>
        </div>

        <div class="row g-4">
    @forelse($lastNews as $lastNewsItem)
        <div class="col-md-4">
            <article class="news-item h-100 d-flex flex-column">
                
                <a href="{{ route('news-show', ['locale' => app()->getLocale(), 'slug' => $lastNewsItem->translate('slug')]) }}" class="news-image-link mb-3 d-block">
                    @if($lastNewsItem->image)
                        <img src="{{ asset('storage/' . $lastNewsItem->image) }}" class="img-fluid rounded-3 w-100 news-img" alt="{{ $lastNewsItem->title }}" style="object-fit: cover; height: 200px;">
                       
                    @else
                        <div class="news-img-placeholder rounded-3 d-flex align-items-center justify-content-center bg-light w-100" style="height: 200px;">
                            <span class="text-muted">Нічого не завантажено</span>
                        </div>
                    @endif
                </a>
                 <h5 class=" fw-bold mt-3 text-dark text-start">{{$lastNewsItem->title}}</h5>

                <div class="news-content d-flex flex-column flex-grow-1">
                    
                    <h3 class="news-title h5 fw-bold mb-2" style="font-size: 1.1rem; line-height: 1.4;">
                        <a href="{{ route('news-show', [
                'locale' => app()->getLocale(),
                'slug' => $lastNewsItem->slug
            ]) }}"
            class="text-decoration-none text-dark hover-green"></a>
                    </h3>

                    <div class="news-date text-muted mt-auto" style="font-size: 0.9rem;">
                        {{ $lastNewsItem->publishead_at->translatedFormat('j F Y') }}
                    </div>
                    
                </div>
            </article>
        </div>
    @empty
        <div class="col-12 text-center py-4">
            <p class="text-muted">Наразі новин немає.</p>
        </div>
    @endforelse
</div>
    </div>
</section>

    </section>

@endsection    

