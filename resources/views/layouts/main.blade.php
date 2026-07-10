<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('description', __('seo.default_description'))">

    <meta property="og:title" content="@yield('title', config('app.name'))">

    <meta property="og:description" content="@yield('description', __('seo.default_description'))">

    <meta property="og:image" content="@yield('og_image', asset('images/logo.png'))">

    <meta property="og:url" content="{{ url()->current() }}">

    <meta property="og:type" content="@yield('og_type', 'website')">

    <meta property="og:locale" content="{{ app()->getLocale() == 'uk' ? 'uk_UA' : 'en_US' }}">

    <meta property="og:site_name" content="{{ config('app.name') }}">

    @yield('meta')

    
    <title>@yield('header-title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <!-- header and navigation section -->
    <nav class="navbar navbar-expand-lg py-3" style="background-color: var(--np-dark-green);">
        <div class="container">
            
            <a class="navbar-brand" href="{{ route('home', ['locale' => app()->getLocale()]) }}">
                <img src="{{ asset('img/logo-4.png') }}" alt="Логотип Поліського університету" height="120">
            </a>
            
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                
                <ul class="navbar-nav ms-auto gap-2 gap-xl-4 align-items-center">
                    <li class="nav-item"><a class="nav-link text-white" href="{{route('news', ['locale' => app()->getLocale()]) }}">{{ __('nav.news') }}</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="{{route('home', ['locale' => app()->getLocale()]) }}#about-section">{{ __('nav.about') }}</a></li>
                    
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{route('home', ['locale' => app()->getLocale()]) }}#activity-areas-section"aria-expanded="false">{{ __('nav.activity') }}</a></li>
                           
                        
                    <li class="nav-item"><a class="nav-link text-white" href="{{route('home', ['locale' => app()->getLocale()]) }}#possibilities-section">{{ __('nav.opportunities') }}</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="{{route('home', ['locale' => app()->getLocale()]) }}#footer">{{ __('nav.contacts') }}</a></li>
                </ul>
                
                <div class="seacrch d-flex align-items-center gap-4 ms-lg-5 mt-3 mt-lg-0">
                    
                    <a href="{{route('news', ['locale' => app()->getLocale()])}}#search" class="text-white hover-opacity-100" aria-label="Пошук">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 16 16">
                            <circle cx="6.5" cy="6.5" r="5"></circle>
                            <path d="M10 10l4 4"></path>
                        </svg>
                    </a>
                    
                    <div class="lang-switch text-white d-flex align-items-center gap-2" style="font-family: 'Montserrat', sans-serif; font-size: 15px;">
                     @php  
                 
                   
                        // get current route
                        $currentRoute = Route::currentRouteName() ?? 'home';
                        $paramsUk = request()->route()?->parameters() ?? [];
                        $paramsEn = request()->route()?->parameters() ?? [];

              
                        if (isset($newsItem)) {
                            //get slug
                            $paramsUk['slug'] = $newsItem->slug_uk ?? $newsItem->slug;
                            $paramsEn['slug'] = $newsItem->slug_en ?? $newsItem->slug;
                        }

                        
                        $paramsUk['locale'] = 'uk';
                        $paramsEn['locale'] = 'en';
                    @endphp

                    <a class="text-white {{ app()->getLocale() == 'uk' ? 'lang-active' : '' }}" 
                    href="{{ route($currentRoute, $paramsUk) }}">
                        UA
                    </a>
                    
                    <span class="opacity-50 fw-light">|</span>
                    
                    <a class="text-white {{ app()->getLocale() == 'en' ? 'lang-active' : '' }}" 
                    href="{{ route($currentRoute, $paramsEn) }}">
                        EN
                    </a> 
                </div>

                </div>
            </div>
        </div>
    </nav>
    @yield('content')
    
    <!-- Foooter with section contact -->
    <footer id="footer" class="site-footer position-relative overflow-hidden" style="background-color: #061c14; color: #fff; padding: 40px 0;">
    
    <div class="container position-relative" style="z-index: 1;">
        <div class="row align-items-center">
            
            <div class="col-lg-5 mb-4 mb-lg-0">
                <h4 class="fw-bold mb-3" style="font-size: 1.5rem; letter-spacing: 0.5px;">{{ __('footer.footer_title') }}</h4>
                <p class="mb-0 text-white-50" style="font-size: 0.95rem; line-height: 1.5; max-width: 90%;">
                    {{ __('footer.footer_description') }}
                </p>
            </div>

            <div class="col-lg-1 d-none d-lg-block text-center">
                <div style="border-left: 1px solid rgba(255, 255, 255, 0.15); height: 80px; margin: 0 auto;"></div>
            </div>

            <div class="col-lg-4 mb-4 mb-lg-0">
                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-envelope me-3" style="color: #9eb53e; font-size: 1.2rem;"></i> 
                    <span style="font-size: 0.95rem;">naupark@polissiauniver.edu.ua</span>
                </div>
                
                <div class="d-flex align-items-start mb-3">
                    <i class="bi bi-geo-alt-fill me-3 mt-1" style="color: #9eb53e; font-size: 1.2rem;"></i> 
                    <span style="font-size: 0.95rem; line-height: 1.4;">
                        {{ __('footer.contact_address_val') }}
                    </span>
                </div>
                
                <div class="soc-media d-flex gap-2 mt-4">
                    <a href="#" class="d-inline-flex align-items-center justify-content-center rounded-circle text-white text-decoration-none" style="width: 32px; height: 32px; background-color: #3b5998;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1.6em" height="2em" viewBox="0 0 128 128"><title xmlns="">facebook</title><rect width="118.35" height="118.35" x="4.83" y="4.83" fill="#3d5a98" rx="6.53" ry="6.53"/><path fill="#fff" d="M86.48 123.17V77.34h15.38l2.3-17.86H86.48v-11.4c0-5.17 1.44-8.7 8.85-8.7h9.46v-16A127 127 0 0 0 91 22.7c-13.62 0-23 8.3-23 23.61v13.17H52.62v17.86H68v45.83z"/></svg>
                    </a>
                    <a href="#" class="d-inline-flex align-items-center justify-content-center rounded-circle text-white text-decoration-none" style="width: 32px; height: 32px; background-color: #007bb5;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1.5em" height="2em" viewBox="0 0 256 256"><title xmlns="">linkedin</title><g fill="none"><rect width="256" height="256" fill="#0a66c2" rx="60"/><path fill="#fff" d="M184.715 217.685h29.27a4 4 0 0 0 4-3.999l.015-61.842c0-32.323-6.965-57.168-44.738-57.168c-14.359-.534-27.9 6.868-35.207 19.228a.32.32 0 0 1-.595-.161V101.66a4 4 0 0 0-4-4h-27.777a4 4 0 0 0-4 4v112.02a4 4 0 0 0 4 4h29.268a4 4 0 0 0 4-4v-55.373c0-15.657 2.97-30.82 22.381-30.82c19.135 0 19.383 17.916 19.383 31.834v54.364a4 4 0 0 0 4 4M38 59.628c0 11.864 9.767 21.626 21.632 21.626c11.862-.001 21.623-9.769 21.623-21.631C81.253 47.761 71.491 38 59.628 38C47.762 38 38 47.763 38 59.627m6.959 158.058h29.307a4 4 0 0 0 4-4V101.66a4 4 0 0 0-4-4H44.959a4 4 0 0 0-4 4v112.025a4 4 0 0 0 4 4"/></g></svg>
                    </a>
                    <a href="#" class="d-inline-flex align-items-center justify-content-center rounded-circle text-white text-decoration-none" style="width: 32px; height: 32px; background-color: #0088cc;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1.5em" height="2em" viewBox="0 0 256 256"><title xmlns="">telegram</title><defs><linearGradient id="SVG6DaOZcwt" x1="50%" x2="50%" y1="0%" y2="100%"><stop offset="0%" stop-color="#2aabee"/><stop offset="100%" stop-color="#229ed9"/></linearGradient></defs><path fill="url(#SVG6DaOZcwt)" d="M128 0C94.06 0 61.48 13.494 37.5 37.49A128.04 128.04 0 0 0 0 128c0 33.934 13.5 66.514 37.5 90.51C61.48 242.506 94.06 256 128 256s66.52-13.494 90.5-37.49c24-23.996 37.5-56.576 37.5-90.51s-13.5-66.514-37.5-90.51C194.52 13.494 161.94 0 128 0"/><path fill="#fff" d="M57.94 126.648q55.98-24.384 74.64-32.152c35.56-14.786 42.94-17.354 47.76-17.441c1.06-.017 3.42.245 4.96 1.49c1.28 1.05 1.64 2.47 1.82 3.467c.16.996.38 3.266.2 5.038c-1.92 20.24-10.26 69.356-14.5 92.026c-1.78 9.592-5.32 12.808-8.74 13.122c-7.44.684-13.08-4.912-20.28-9.63c-11.26-7.386-17.62-11.982-28.56-19.188c-12.64-8.328-4.44-12.906 2.76-20.386c1.88-1.958 34.64-31.748 35.26-34.45c.08-.338.16-1.598-.6-2.262c-.74-.666-1.84-.438-2.64-.258c-1.14.256-19.12 12.152-54 35.686c-5.1 3.508-9.72 5.218-13.88 5.128c-4.56-.098-13.36-2.584-19.9-4.708c-8-2.606-14.38-3.984-13.82-8.41c.28-2.304 3.46-4.662 9.52-7.072"/></svg>
                    </a>
                </div>
            </div>

            <div class="col-lg-2 text-start text-lg-end">
                <div class="d-inline-block bg-white p-2 rounded-2 shadow-sm">
                    <img src="{{ asset('img/qrcode.png') }}" alt="QR Code" style="width: 90px; height: 90px; display: block;">
                </div>
            </div>

        </div>
    </div>
</footer>
</body>
</html>

