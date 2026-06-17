@extends('layouts.main')

@section('header-title')
Головна сторінка
@endsection

@section('content')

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
    </section>
@endsection    

