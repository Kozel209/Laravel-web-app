@extends('layouts.main')

@section('header-title')
    Новини
@endsection

@section('content')
<!-- Section news -->
    <!-- Шапка сторінки (Page Header) -->
    <section class="page-header position-relative">
        <div class="container text-center py-5">
            <h1 class="display-5 fw-bolder text-white mb-3" style="font-family: 'Montserrat', sans-serif;">
                Останні новини
            </h1>
            <!-- Хлібні крихти -->
        
        </div>
    </section>

    <!-- Основний контент (Сітка новин) -->
    <section id="news-page" class="py-5">
        <div class="container py-4">
            
            <div class="row g-4">
                
                @foreach($news as $item)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 news-card border-0 rounded-4 shadow-sm overflow-hidden">
                        
                        <!-- Картинка новини -->
                        <div class="news-image-wrapper position-relative overflow-hidden">
                            <!-- Якщо картинка є - виводимо, якщо ні - показуємо заглушку -->
                            @if($item->image)
                                <img src="{{ asset('storage/' . $item->image )}}" alt="{{ $item->title }}" class="w-100 h-100 object-fit-cover news-img">
                            @else
                                <div class="w-100 h-100 bg-secondary d-flex align-items-center justify-content-center text-white">
                                    Немає фото
                                </div>
                            @endif
                            
                            <!-- Плашка з датою поверх картинки -->
                            <div class="news-date-badge position-absolute rounded-3 shadow-sm text-center">
                                <span class="d-block fw-bold fs-5">{{ $item->created_at->format('d') }}</span>
                                <span class="d-block text-uppercase" style="font-size: 0.75rem;">{{ $item->created_at->translatedFormat('M') }}</span>
                            </div>
                        </div>

                        <!-- Тіло картки -->
                        <div class="card-body p-4 d-flex flex-column">
                            
                            <!-- Заголовок -->
                            <h4 class="card-title fw-bold mb-3" style="color: var(--np-text, #1F2937); font-size: 1.25rem;">
                                {{ $item->title }}
                            </h4>
                            
                            <!-- Короткий текст (обрізаємо до 120 символів) -->
                            <p class="card-text text-muted mb-4" style="font-size: 0.95rem; line-height: 1.6;">
                                {{ Str::limit($item->description ?? $item->content, 120) }}
                            </p>
                            
                            <!-- Кнопка "Читати далі" (притискається до низу завдяки mt-auto) -->
                            <a href="{{route('news-show', $item->id)}}" class="read-more-link mt-auto fw-semibold d-inline-flex align-items-center gap-2 text-decoration-none">
                                Читати далі
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z"/>
                                </svg>
                            </a>
                            
                        </div>
                    </div>
                </div>
                @endforeach

            </div>

           

        </div>
    </section>
@endsection