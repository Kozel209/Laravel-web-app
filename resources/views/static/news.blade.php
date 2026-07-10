@extends('layouts.main')


@section('description')
{{ __('seo.news_description') }}
@endsection

@section('og_title', __('seo.news_title'))

@section('og_description', __('seo.news_description'))



@section('header-title')
    {{ __('news.header_title') }}
@endsection

@section('content')


<section class="page-header position-relative" style="padding: 80px 0;">
    <div class="container text-center">
        <h1 class="display-4 fw-bold text-white mb-3" style="font-family: 'Montserrat', sans-serif; letter-spacing: 1px;">
            {{ __('news.latest_news') }}
        </h1>
        <div class="mx-auto rounded" style="width: 100px; height: 4px; background-color: #C7A84A;"></div>
        <p class="mt-4 text-white-50 fs-5" style="max-width: 600px; margin: 0 auto;">
            {{__('news.main_title')}}
        </p>
    </div>
</section>

<section id="news-page" class="py-5" style="background-color: #FAFAFA;">
    <div class="container py-4">
        
        <div class="row mb-5 justify-content-center">
            <div class="col-12 col-lg-10">
                <form action="{{ url()->current() }}" method="GET" class="premium-filter-box row g-3 align-items-center p-3 p-md-4 rounded-4 shadow-sm mx-0">
                    
                    <div class="col-12 col-md-5">
                        <div class="input-group bg-white rounded-3 shadow-sm" style="border: 1px solid #e9ecef;">
                            <span class="input-group-text bg-transparent border-0 pe-1">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="#8FB35A" class="bi bi-search" viewBox="0 0 16 16">
                                    <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                                </svg>
                            </span>
                            <input type="text" id="search" name="search" value="{{ request('search') }}" class="form-control border-0 py-2 fs-6" placeholder="{{ __('news.search') }}" aria-label="{{ __('news.search') }}">
                        </div>
                    </div>
                    

                    <div class="col-12 col-md-4">
                        <select name="category_id" class="form-select border-0 shadow-sm py-2 fs-6 rounded-3" style="cursor: pointer;">
                            <option value="">{{ __('news.all_categories') }}</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->title }}
                                </option>
                            @endforeach 
                        </select>
                    </div>
                    
                    <div class="col-12 col-md-3 d-flex gap-2">
                        <button type="submit" class="btn text-white shadow-sm w-100 py-2 fw-semibold" style="background-color: #0A4A33;">
                            {{ __('news.search') }}
                        </button>
                        
                        @if(request('search') || request('category_id'))
                            <a href="{{ url()->current() }}" class="btn btn-light shadow-sm d-flex align-items-center justify-content-center" title="Скинути фільтри">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#042C22" class="bi bi-x-lg" viewBox="0 0 16 16">
                                    <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z"/>
                                </svg>
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <div class="row g-4 g-lg-5">
            @forelse($news as $item)
            <div class="col-12 col-md-6 col-lg-4">
                <article class="premium-news-card h-100 d-flex flex-column">
                    
                    <a href="{{ route('news-show', ['locale' => app()->getLocale(), 'slug' => $item->translate('slug')]) }}" class="news-image-wrapper d-block">
                        @if($item->image)
                            <img src="{{ asset('storage/' . $item->image )}}" alt="{{ $item->title }}" class="w-100 h-100 object-fit-cover">
                        @else
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center" style="background-color: #e9ecef;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="#8FB35A" class="bi bi-image text-opacity-50" viewBox="0 0 16 16">
                                  <path d="M10.5 8.5a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0"/>
                                  <path d="M2 4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 1h12a1 1 0 0 1 1 1v6.5l-3.777-1.947a.5.5 0 0 0-.577.093l-3.71 3.71-2.66-1.772a.5.5 0 0 0-.63.062L1.002 12V6a1 1 0 0 1 1-1"/>
                                </svg>
                            </div>
                        @endif
                    </a>

                    <div class="card-body p-4 d-flex flex-column flex-grow-1">
                        
                        <div class="news-date-badge">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="#C7A84A" class="bi bi-calendar-event" viewBox="0 0 16 16">
                                <path d="M11 6.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5z"/>
                                <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z"/>
                            </svg>
                            {{ $item->publishead_at->translatedFormat('d M Y') }}
                        </div>

                        <h3 class="h5 fw-bold mb-3" style="font-family: 'Montserrat', sans-serif; line-height: 1.5;">
                            <a href="{{ route('news-show', ['locale' => app()->getLocale(), 'slug' => $item->slug]) }}" class="text-decoration-none news-title-link">
                                {{ $item->title }}
                            </a>
                        </h3>
                        
                        <p class="text-muted mb-4" style="font-size: 0.95rem; line-height: 1.6;">
                            {{ Str::limit(strip_tags($item->description ?? $item->content), 100, '...') }}
                        </p>

                        <div class="mt-auto">
                            <a href="{{ route('news-show', ['locale' => app()->getLocale(), 'slug' => $item->translate('slug')]) }}" class="text-decoration-none fw-semibold d-inline-flex align-items-center gap-2" style="color: #8FB35A; font-size: 0.95rem;">
                                {{ __('news.read_more') }}
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8"/>
                                </svg>
                            </a>
                        </div>

                    </div>
                </article>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="#C7A84A" class="bi bi-newspaper mb-3 opacity-75" viewBox="0 0 16 16">
                  <path d="M0 2.5A1.5 1.5 0 0 1 1.5 1h11A1.5 1.5 0 0 1 14 2.5v10.528c0 .3-.05.654-.238.972h.738a.5.5 0 0 0 .5-.5v-9a.5.5 0 0 1 1 0v9a1.5 1.5 0 0 1-1.5 1.5H1.497A1.497 1.497 0 0 1 0 13.5zM12 14c.37 0 .654-.211.853-.441.092-.106.147-.279.147-.531V2.5a.5.5 0 0 0-.5-.5h-11a.5.5 0 0 0-.5.5v11c0 .278.223.5.497.5z"/>
                  <path d="M2 3h10v2H2zm0 3h4v3H2zm0 4h4v1H2zm0 2h4v1H2zm5-6h2v1H7zm3 0h2v1h-2zM7 8h2v1H7zm3 0h2v1h-2zm-3 2h2v1H7zm3 0h2v1h-2zm-3 2h2v1H7zm3 0h2v1h-2z"/>
                </svg>
                <h4 class="fw-bold" style="color: #042C22;">{{ __('news.not_found') }}</h4>
       
            </div>
            @endforelse
        </div>

        @if(method_exists($news, 'links'))
        <div class="mt-5 d-flex justify-content-center custom-pagination-wrapper">
            <nav aria-label="Пагінація новин">
                {{ $news->withQueryString()->links('pagination::bootstrap-5') }}
            </nav>
        </div>
        
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                let paginationList = document.querySelector('.pagination');
                if(paginationList) {
                    paginationList.classList.add('custom-pagination');
                }
            });
        </script>
        @endif

    </div>
</section>

@endsection