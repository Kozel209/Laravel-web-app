@extends('layouts.main')

@section('header-title')
Про нас
@endsection

@section('content')
<!-- Section about-->
<section id="about" class="py-5 bg-light">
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
@endsection    

