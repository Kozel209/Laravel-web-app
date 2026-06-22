@extends('layouts.main')

@section('header-title')
Головна сторінка
@endsection

@section('content')
<!-- Home section -->
    <section class="hero-section py-5 position-relative bg-light-theme">
        <div class="container py-4 py-lg-5">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <h1 class="display-4 fw-bolder text-white mb-2" style="font-family: 'Montserrat', sans-serif;">
                        Наука, що працює
                    </h1>
                    <!-- Золотисто-оливковий підзаголовок -->
                    <h2 class="h3 mb-4" style="color: var(--np-gold-olive); font-family: 'Montserrat', sans-serif;">
                        для громад, бізнесу та довкілля
                    </h2>
                    <p class="fs-5 mb-5 text-white opacity-75" style="line-height: 1.6;">
                        «Об’єднуємо науку, освіту, бізнес та громади для створення інноваційних рішень і сталого розвитку Полісся та України.»
                    </p>
                    
                    <!-- Стилізовані кнопки з іконками -->
                    <div class="d-flex flex-wrap gap-3">
                        <a href="#" class="btn btn-gold btn-lg px-4 py-3 rounded-2 fw-semibold d-flex align-items-center gap-2" style="font-size: 14px; letter-spacing: 0.5px;">
                            <!-- Іконка листочка -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path d="M8 0a.5.5 0 0 1 .5.5v10.293l4.146-4.147a.5.5 0 0 1 .708.708l-5 5a.5.5 0 0 1-.708 0l-5-5a.5.5 0 1 1 .708-.708L7.5 10.793V.5A.5.5 0 0 1 8 0z"/></svg>
                            ДІЗНАТИСЬ БІЛЬШЕ
                        </a>
                        <a href="#news" class="btn btn-outline-light btn-lg px-4 py-3 rounded-2 fw-semibold d-flex align-items-center gap-2" style="font-size: 14px; letter-spacing: 0.5px;">
                            <!-- Іконка рупора -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path d="M13 2.5a1.5 1.5 0 0 1 3 0v11a1.5 1.5 0 0 1-3 0v-.214c-2.162-1.241-4.49-1.843-6.912-2.083l.405 2.712A1 1 0 0 1 5.51 15.1h-.548a1 1 0 0 1-.916-.599l-1.85-3.49a68.14 68.14 0 0 0-.202-.003A2.014 2.014 0 0 1 0 9V7a2.02 2.02 0 0 1 1.992-2.013 74.663 74.663 0 0 0 2.483-.015l1.67-3.136a1 1 0 0 1 .915-.598h.548a1 1 0 0 1 .915.599l1.06 1.914A22.5 22.5 0 0 1 13 2.714v-.214z"/></svg>
                            ОСТАННІ НОВИНИ
                        </a>
                    </div>
                </div>
                                
                <div class="col-lg-6">
                    <div class="diagonal-slider-wrapper">
                        <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
                            
                            <div class="carousel-indicators mb-3">
                                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Слайд 1"></button>
                                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Слайд 2"></button>
                                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Слайд 3"></button>
                            </div>
                            
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1000&q=80" class="d-block w-100" alt="Лабораторія з комп’ютерами">
                                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 rounded p-3 mb-4 mx-4">
                                        <h5 class="text-gold fw-bold m-0" style="font-family: 'Montserrat', sans-serif;">Лабораторія з комп’ютерами</h5>
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <img src="https://images.unsplash.com/photo-1508614589041-895b88991e3e?auto=format&fit=crop&w=1000&q=80" class="d-block w-100" alt="Робототехніка та дрони">
                                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 rounded p-3 mb-4 mx-4">
                                        <h5 class="text-gold fw-bold m-0" style="font-family: 'Montserrat', sans-serif;">Робототехніка та дрони</h5>
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <img src="https://images.unsplash.com/photo-1497435334941-8c899ee9e8e9?auto=format&fit=crop&w=1000&q=80" class="d-block w-100" alt="Екологічні технології">
                                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 rounded p-3 mb-4 mx-4">
                                        <h5 class="text-gold fw-bold m-0" style="font-family: 'Montserrat', sans-serif;">Екологічні технології</h5>
                                    </div>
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
        </div>
        <!-- Section about -->
        <section id="about-section" class="py-5 bg-light">
    <div class="container py-5">
        <div class="row align-items-center">
            
            <div class="col-lg-7 mb-5 mb-lg-0 pe-lg-5">
                <h2 class="display-6 fw-bold mb-4" style="color: #042C22; font-family: 'Montserrat', sans-serif;">
                    Інновації для розвитку Полісся та України
                </h2>
                <p class="fs-5 text-secondary" style="line-height: 1.7;">
                    «Науковий парк «Поліський університет» — це інноваційна платформа для розвитку науки, технологій та підприємництва. Ми об’єднуємо науковців, студентів, бізнес, громади та державні інституції для створення і впровадження сучасних рішень у сферах цифрової трансформації, екології, біоекономіки та сталого розвитку.»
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
                                Наша мета
                            </h3>
                        </div>
                        
                        <p class="text-secondary mb-0" style="line-height: 1.6; font-size: 16px;">
                            «Формування сучасної інноваційної екосистеми, у якій наука, освіта та бізнес спільно створюють цифрові та «зелені» рішення для сталого розвитку Полісся та України.»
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
        <div class="container py-4 py-lg-5">
            
            <div class="text-center mb-5">
                <h2 class="display-6 fw-bolder mb-3" style="color: #042C22; font-family: 'Montserrat', sans-serif;">
                    Напрями діяльності
                </h2>
                <div class="mx-auto rounded" style="width: 80px; height: 4px; background-color: #C7A84A;"></div>
            </div>

            <div class="row g-4 justify-content-center custom-cards-grid">
                
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 bg-white border-0 shadow-sm rounded-4 direction-card p-2 p-md-3">
                        <div class="card-body">
                            <div class="icon-wrapper mb-4 d-inline-flex align-items-center justify-content-center rounded-3" style="width: 64px; height: 64px; background-color: rgba(143, 179, 90, 0.1); color: #0A4A33;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-cpu" viewBox="0 0 16 16">
                                    <path d="M5 0a.5.5 0 0 1 .5.5V2h1V.5a.5.5 0 0 1 1 0V2h1V.5a.5.5 0 0 1 1 0V2h1V.5a.5.5 0 0 1 1 0V2A2.5 2.5 0 0 1 14 4.5h1.5a.5.5 0 0 1 0 1H14v1h1.5a.5.5 0 0 1 0 1H14v1h1.5a.5.5 0 0 1 0 1H14v1h1.5a.5.5 0 0 1 0 1H14a2.5 2.5 0 0 1-2.5 2.5v1.5a.5.5 0 0 1-1 0V14h-1v1.5a.5.5 0 0 1-1 0V14h-1v1.5a.5.5 0 0 1-1 0V14h-1v1.5a.5.5 0 0 1-1 0V14A2.5 2.5 0 0 1 2 11.5H.5a.5.5 0 0 1 0-1H2v-1H.5a.5.5 0 0 1 0-1H2v-1H.5a.5.5 0 0 1 0-1H2v-1H.5a.5.5 0 0 1 0-1H2A2.5 2.5 0 0 1 4.5 2V.5A.5.5 0 0 1 5 0m-.5 3A1.5 1.5 0 0 0 3 4.5v7A1.5 1.5 0 0 0 4.5 13h7a1.5 1.5 0 0 0 1.5-1.5v-7A1.5 1.5 0 0 0 11.5 3zM5 6.5A1.5 1.5 0 0 1 6.5 5h3A1.5 1.5 0 0 1 11 6.5v3A1.5 1.5 0 0 1 9.5 11h-3A1.5 1.5 0 0 1 5 9.5zM6.5 6a.5.5 0 0 0-.5.5v3a.5.5 0 0 0 .5.5h3a.5.5 0 0 0 .5-.5v-3a.5.5 0 0 0-.5-.5z"/>
                                </svg>
                            </div>
                            <h5 class="card-title fw-bold m-0" style="color: #1F2937; font-size: 1.15rem; line-height: 1.5;">Цифрова та зелена трансформація</h5>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 bg-white border-0 shadow-sm rounded-4 direction-card p-2 p-md-3">
                        <div class="card-body">
                            <div class="icon-wrapper mb-4 d-inline-flex align-items-center justify-content-center rounded-3" style="width: 64px; height: 64px; background-color: rgba(143, 179, 90, 0.1); color: #0A4A33;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-tree" viewBox="0 0 16 16">
                                    <path d="M8.416.223a.5.5 0 0 0-.832 0l-3 4.5A.5.5 0 0 0 5 5.5h.098L3.076 8.739A.5.5 0 0 0 3.5 9.5h.191l-1.638 3.276a.5.5 0 0 0 .447.724H7V16h2v-2.5h4.5a.5.5 0 0 0 .447-.724L12.31 9.5h.191a.5.5 0 0 0 .424-.761L10.902 5.5H11a.5.5 0 0 0 .416-.777l-3-4.5zM6.437 4.758A.5.5 0 0 0 6 4.5h-.066L8 1.401 10.066 4.5H10a.5.5 0 0 0-.424.761L11.598 8.5H11.5a.5.5 0 0 0-.447.724L12.69 12.5H3.309l1.638-3.276A.5.5 0 0 0 4.5 8.5h-.098l2.022-3.239z"/>
                                </svg>
                            </div>
                            <h5 class="card-title fw-bold m-0" style="color: #1F2937; font-size: 1.15rem; line-height: 1.5;">Екологія, біоекономіка та агротехнології</h5>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 bg-white border-0 shadow-sm rounded-4 direction-card p-2 p-md-3">
                        <div class="card-body">
                            <div class="icon-wrapper mb-4 d-inline-flex align-items-center justify-content-center rounded-3" style="width: 64px; height: 64px; background-color: rgba(143, 179, 90, 0.1); color: #0A4A33;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-buildings" viewBox="0 0 16 16">
                                    <path d="M14.763.075A.5.5 0 0 1 15 .5v15a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5V14h-1v1.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V10a.5.5 0 0 1 .342-.474L6 7.64V4.5a.5.5 0 0 1 .276-.447l8-4a.5.5 0 0 1 .487.022zM6 8.694 1 10.36V15h5zM7 15h2v-1.5a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 .5.5V15h2V1.309l-7 3.5z"/>
                                    <path d="M2 11h1v1H2zm2 0h1v1H4zm-2 2h1v1H2zm2 0h1v1H4zm4-4h1v1H8zm2 0h1v1h-1zm-2 2h1v1H8zm2 0h1v1h-1zm2-2h1v1h-1zm0 2h1v1h-1zM8 7h1v1H8zm2 0h1v1h-1zm2 0h1v1h-1zM8 5h1v1H8zm2 0h1v1h-1zm2 0h1v1h-1zm0-2h1v1h-1z"/>
                                </svg>
                            </div>
                            <h5 class="card-title fw-bold m-0" style="color: #1F2937; font-size: 1.15rem; line-height: 1.5;">Цифровізація громад та бізнесу</h5>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 bg-white border-0 shadow-sm rounded-4 direction-card p-2 p-md-3">
                        <div class="card-body">
                            <div class="icon-wrapper mb-4 d-inline-flex align-items-center justify-content-center rounded-3" style="width: 64px; height: 64px; background-color: rgba(143, 179, 90, 0.1); color: #0A4A33;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-lightbulb" viewBox="0 0 16 16">
                                    <path d="M2 6a6 6 0 1 1 10.174 4.31c-.203.196-.359.4-.453.619l-.762 1.769A.5.5 0 0 1 10.5 13a.5.5 0 0 1 0 1 .5.5 0 0 1 0 1l-.224.447a1 1 0 0 1-.894.553H6.618a1 1 0 0 1-.894-.553L5.5 15a.5.5 0 0 1 0-1 .5.5 0 0 1 0-1 .5.5 0 0 1-.46-.302l-.761-1.77a1.964 1.964 0 0 0-.453-.618A5.984 5.984 0 0 1 2 6zm6-5a5 5 0 0 0-3.479 8.592c.263.254.514.564.676.941L5.83 12h4.342l.632-1.467c.162-.377.413-.687.676-.941A5 5 0 0 0 8 1z"/>
                                </svg>
                            </div>
                            <h5 class="card-title fw-bold m-0" style="color: #1F2937; font-size: 1.15rem; line-height: 1.5;">Інновації та стартапи</h5>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 bg-white border-0 shadow-sm rounded-4 direction-card p-2 p-md-3">
                        <div class="card-body">
                            <div class="icon-wrapper mb-4 d-inline-flex align-items-center justify-content-center rounded-3" style="width: 64px; height: 64px; background-color: rgba(143, 179, 90, 0.1); color: #0A4A33;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-mortarboard" viewBox="0 0 16 16">
                                    <path d="M8.156 2.094a.5.5 0 0 0-.312 0l-5 1.875a.5.5 0 0 0 0 .938l5 1.875a.5.5 0 0 0 .312 0l5-1.875a.5.5 0 0 0 0-.938l-5-1.875zM1.2 4.5 8 1.95 14.8 4.5 8 7.05 1.2 4.5z"/>
                                    <path d="M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V4.5L.085 5.22A.5.5 0 0 0 0 5.694v5.812a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5V6l1.5.563V14a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V6.563L15.915 6a.5.5 0 0 0 .085-.474V5.694a.5.5 0 0 0-.085-.474L14 4.5zM3 7.313V14h10V7.313l-5 1.875a.5.5 0 0 1-.312 0L3 7.313z"/>
                                </svg>
                            </div>
                            <h5 class="card-title fw-bold m-0" style="color: #1F2937; font-size: 1.15rem; line-height: 1.5;">Освіта та розвиток талантів</h5>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Possibilities section -->
    <section id="possibilities-section" class="possibilities-section py-5 position-relative">
        <div class="container py-4 py-lg-5">
            
            
            <div class="text-center mb-5">
                <h1 class="display-5 fw-bolder text-white mb-3" style="font-family: 'Montserrat', sans-serif;">
                    Наші можливості
                </h1>
                <div class="mx-auto rounded decorative-line-gold"></div>
                <p class="text-white-50 mt-4 fs-5" style="max-width: 600px; margin: 0 auto;">
                    Інфраструктура, експертиза та підтримка для реалізації ваших інноваційних ідей
                </p>
            </div>

            <div class="row g-4 justify-content-center">
                @foreach($possobilities as $item)
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="possibility-card">
                        <div class="possibility-icon-wrapper">
                            <img src="{{ asset('storage/' . $item->image) }}" class="possibility-img"> 
                        </div>
                        <h4 class="possibility-title">{{$item->title}}</h4>
                    </div>
                </div>
                @endforeach
                </div>
            </div>
        </div>

        <!-- Section last news -->
        <section class="latest-news-section py-5">
    <div class="container">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title mb-0">Останні новини</h2>
            <a href="{{ route('news') }}" class="all-news-link">
                Усі новини 
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right ms-1" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8"/>
                </svg>
            </a>
        </div>

        <div class="row g-4">
            @forelse($news as $newsItem)
                <div class="col-md-4">
                    <article class="card news-card h-100 border-0 shadow-sm">
                        
                        <div class="news-image-wrapper">
                            @if($newsItem->image)
                                <img src="{{ asset('storage/' . $newsItem->image) }}" class="card-img-top news-img" alt="{{ $newsItem->title }}">
                            @else
                                <div class="news-img-placeholder d-flex align-items-center justify-content-center">
                                    <span class="text-muted">Нічого не завантажено</span>
                                </div>
                            @endif
                        </div>

                        <div class="card-body d-flex flex-column p-4">
                            
                            <div class="news-date mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-calendar3 me-1 text-muted" viewBox="0 0 16 16">
                                    <path d="M14 0H2a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2M1 3.857C1 3.384 1.448 3 2 3h12c.552 0 1 .384 1 .857v10.286c0 .473-.448.857-1 .857H2c-.552 0-1-.384-1-.857z"/>
                                    <path d="M6.5 7a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m-9 3a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m-9 3a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2"/>
                                </svg>
                                {{ $newsItem->created_at->format('d.m.Y') }}
                            </div>

                            <h3 class="card-title news-title mb-3">
                                <a href="{{ route('news-show', $newsItem->id) }}">
                                    {{ $newsItem->title }}
                                </a>
                            </h3>

                            <p class="card-text news-excerpt text-muted mb-4">
                                {{ Str::limit(strip_tags($newsItem->content), 120, '...') }}
                            </p>

                            <div class="mt-auto">
                                <a href="{{ route('news-show', $newsItem->id) }}" class="btn-read-more">
                                    Читати далі
                                </a>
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

