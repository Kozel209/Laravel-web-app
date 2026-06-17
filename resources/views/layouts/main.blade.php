<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('header-title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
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
                    <li class="nav-item"><a class="nav-link text-white" href="#news">Новини</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="{{route('about')}}">Про нас</a></li>
                    
                    <li class="nav-item dropdown">
                        <a class="nav-link text-white dropdown-toggle" href="#" id="directionsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Напрями діяльності
                        </a>
                        <ul class="dropdown-menu shadow border-0 mt-2" aria-labelledby="directionsDropdown">
                            <li><a class="dropdown-item" href="#">Цифрова трансформація</a></li>
                            <li><a class="dropdown-item" href="#">Екологія та агротехнології</a></li>
                        </ul>
                    </li>
                    
                    <li class="nav-item"><a class="nav-link text-white" href="#opportunities">Наші можливості</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="#contacts">Наші контакти</a></li>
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
    
    <footer class="site-footer">
        <div class="footer-container">
            <p>&copy; {{ date('Y') }} MyLaravel. Всі права захищені.</p>
        </div>
    </footer>
</body>
</html>
</body>
</html>