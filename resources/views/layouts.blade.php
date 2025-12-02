<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FastFood-Онлайн заказы</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
     <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
</head>
<body class="bg-light">
<header class="ff-header shadow-sm">
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                {{-- ЛОГО --}}
                <a class="navbar-brand" href="{{ route('menu') }}">
                    🍔 FastFood
                    <span class="d-none d-sm-inline" style="font-weight:500; font-size:0.8rem;">
                        онлайн-заказы
                    </span>
                </a>

                {{-- Бургер-кнопка на мобильных --}}
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#mainNavbar" aria-controls="mainNavbar"
                        aria-expanded="false" aria-label="Переключить навигацию">
                    <span class="navbar-toggler-icon"></span>
                </button>

                {{-- Пункты меню --}}
                <div class="collapse navbar-collapse justify-content-end" id="mainNavbar">
                    <ul class="navbar-nav align-items-lg-center gap-lg-2">
                        <li class="nav-item me-lg-2">
                            <a class="btn btn-outline-primary me-2 mb-2 mb-lg-0"
                               href="{{ route('menu') }}">
                                Меню
                            </a>
                        </li>
                        <li class="nav-item me-lg-2">
                            <a class="btn btn-primary mb-2 mb-lg-0"
                               href="{{ route('cart.index') }}">
                                Корзина
                            </a>
                        </li>
                        <li class="nav-item d-none d-lg-block ms-2">
                            <span class="badge rounded-pill text-bg-light"
                                  style="font-size:0.75rem; border:1px solid rgba(148,163,184,0.4);">
                                ⏰ Работаем: 10:00–23:00
                            </span>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        {{-- Маленькая полоска под шапкой (инфо-строка) --}}
        <div class="border-top" style="background:rgba(255,255,255,0.9);">
            <div class="container small py-1 text-muted d-flex flex-wrap justify-content-between">
                <span>
                    🚚 Доставка по городу · Среднее время: <strong>30–40 минут</strong>
                </span>
                <span class="mt-1 mt-sm-0">
                    ☎ Телефон для заказов: <strong>+992 98 887 27 87</strong>
                </span>
            </div>
        </div>
    </header>

<main class="container py-4">
    @if(session('success'))
        <div class="alert alert-success">{{session('success')}}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{session('error')}}</div>
        @endif
    @yield('content')
</main>

  <footer class="mt-4">
        <div class="container py-4">
            <div class="row align-items-center gy-3">
                <div class="col-md-6">
                    <div class="fw-semibold">
                        🍔 FastFood — онлайн система заказов фастфуда
                    </div>
                    <div class="small text-muted">
                        © {{ date('Y') }} FastFood. Демонстрационное приложение для курсовой работы.
                    </div>
                </div>
                <div class="col-md-6 text-md-end small text-muted">
                    <div>
                        📍 Ваш адрес: <span class="fw-semibold">г. Душанбе</span> (пример)
                    </div>
                    <div>
                        📞 Телефон: <span class="fw-semibold">+992 XX XXX XX XX</span>
                    </div>
                    <div>
                        🌐 Сайт/соцсети: <span class="fw-semibold">instagram.com/fastfood_demo</span>
                    </div>
                </div>
            </div>
        </div>
    </footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
