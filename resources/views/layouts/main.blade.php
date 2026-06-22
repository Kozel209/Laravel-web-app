<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('header-title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <!-- header and navigation section -->
    <nav class="navbar navbar-expand-lg py-3" style="background-color: var(--np-dark-green);">
        <div class="container">
            
            <a class="navbar-brand" href="/">
                <img src="{{ asset('img/logo-4.png') }}" alt="Логотип Поліського університету" height="120">
            </a>
            
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                
                <ul class="navbar-nav ms-auto gap-2 gap-xl-4 align-items-center">
                    <li class="nav-item"><a class="nav-link text-white" href="{{route('news')}}">Новини</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="{{route('home')}}#about-section">Про нас</a></li>
                    
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{route('home')}}#activity-areas-section"aria-expanded="false"> Напрями діяльності</a></li>
                           
                        
                    <li class="nav-item"><a class="nav-link text-white" href="{{route('home')}}#possibilities-section">Наші можливості</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="{{route('home')}}#contact-section">Наші контакти</a></li>
                </ul>
                
                <div class="d-flex align-items-center gap-4 ms-lg-5 mt-3 mt-lg-0">
                    
                    <a href="#" class="text-white hover-opacity-100" aria-label="Пошук">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 16 16">
                            <circle cx="6.5" cy="6.5" r="5"></circle>
                            <path d="M10 10l4 4"></path>
                        </svg>
                    </a>
                    
                    <div class="lang-switch text-white d-flex align-items-center gap-2" style="font-family: 'Montserrat', sans-serif; font-size: 15px;">
                        <a href="#" class="text-decoration-none lang-active">UA</a> 
                        <span class="opacity-50 fw-light">|</span> 
                        <a href="#" class="text-white text-decoration-none opacity-75 hover-opacity-100">EN</a>
                    </div>
                    
                </div>
            </div>
        </div>
    </nav>
    @yield('content')
    
    <!-- Foooter with section contact -->
    <footer class="site-footer">
        <section class="py-5" style="background-color: #F8F8F4;">
    <div class="container py-4">
        <div class="row g-5 align-items-center">
            
            <div class="col-lg-6">
                <h2 class="fw-bold mb-4" style="color: #042C22;">Зв'яжіться з нами</h2>
                
                <div class="contact-item mb-4 d-flex align-items-start">
                    <div class="icon-circle me-3"><i class="bi bi-geo-alt"></i></div>
                    <div>
                        <h5 class="fw-bold">Адреса</h5>
                        <p class="text-muted">10008, Україна, Житомирська область, м. Житомир, Старий бульвар, 7</p>
                    </div>
                </div>

                <div class="contact-item mb-4 d-flex align-items-start">
                    <div class="icon-circle me-3"><i class="bi bi-envelope"></i></div>
                    <div>
                        <h5 class="fw-bold">E-mail</h5>
                        <a href="mailto:naukpark@polissiauniver.edu.ua" class="text-decoration-none" style="color: #0A4A33;">naukpark@polissiauniver.edu.ua</a>
                    </div>
                </div>

                <h5 class="fw-bold mt-4 mb-3">Соціальні мережі</h5>
                <div class="social-links d-flex gap-3">
                    <a href="#" class="social-icon"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="social-icon"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="social-icon"><i class="bi bi-telegram"></i></a>
                </div>
            </div>

            <div class="col-lg-6 text-center">
                <div class="qr-wrapper p-4 bg-white rounded-4 shadow-sm d-inline-block">
                    <h6 class="mb-3 text-muted">Відскануйте QR для зв'язку</h6>
                    <img src="{{ asset('img/qrcode.png') }}" alt="QR Code" style="width: 200px;">
                </div>
            </div>

        </div>
    </div>
</section>
    </footer>
</body>
</html>
</body>
</html>