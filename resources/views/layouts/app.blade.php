<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>SouvenirParmad - Merch Kampus</title>

    {{-- Bootstrap CSS --}}
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    {{-- Custom CSS --}}
    <style>
        :root {
            --brand-color: #2563eb;
            --brand-hover: #1d4ed8;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: "Times New Roman", serif;
        }

        main {
            flex: 1;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.25rem;
        }

        .brand-icon {
            background: var(--brand-color);
            color: rgb(8, 216, 42);
            border-radius: 10px;
            padding: 7px 10px;
        }

        .nav-link {
            font-weight: 500;
        }

        .nav-link.active {
            color: var(--brand-color) !important;
            font-weight: 700;
        }

        .btn-primary {
            background-color: var(--brand-color);
            border-color: var(--brand-color);
        }

        .btn-primary:hover {
            background-color: var(--brand-hover);
            border-color: var(--brand-hover);
        }

        .text-primary {
            color: var(--brand-color) !important;
        }

        .card {
            border-radius: 14px;
            overflow: hidden;
        }

        .card img {
            transition: transform 0.3s ease;
        }

        .card:hover img {
            transform: scale(1.03);
        }

        footer {
            margin-top: auto;
        }

        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1rem;
            }

            .container {
                padding-left: 16px;
                padding-right: 16px;
            }
        }
    </style>

    @stack('styles')

</head>

<body>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg bg-body border-bottom sticky-top">

        <div class="container">

            {{-- BRAND --}}
            <a href="{{ route('home') }}"
               class="navbar-brand d-flex align-items-center gap-2">

                <span class="brand-icon">
                    <i class="bi bi-bag-check-fill"></i>
                </span>

                <span>SouvenirParmad</span>

            </a>

            {{-- TOGGLER --}}
            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Buka navigasi">

                <span class="navbar-toggler-icon"></span>

            </button>

            {{-- NAVIGATION --}}
            <div class="collapse navbar-collapse" id="mainNavbar">

                <ul class="navbar-nav me-auto ms-lg-4">

                    {{-- BERANDA --}}
                    <li class="nav-item">

                        <a href="{{ route('home') }}"
                           class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">

                            Beranda

                        </a>

                    </li>

                    {{-- PRODUK --}}
                    <li class="nav-item">

                        <a href="{{ route('admin.products.index') }}"
                           class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">

                            Produk

                        </a>

                    </li>

                    {{-- PANDUAN DESAIN --}}
                    @if (\Illuminate\Support\Facades\Route::has('styleguide'))
                        <li class="nav-item">

                            <a href="{{ route('styleguide') }}"
                               class="nav-link {{ request()->routeIs('styleguide') ? 'active' : '' }}">

                                Panduan Desain

                            </a>

                        </li>
                    @endif

                    {{-- KERANJANG --}}
                    @if (\Illuminate\Support\Facades\Route::has('cart.index'))
                        <li class="nav-item">

                            <a href="{{ route('cart.index') }}"
                               class="nav-link {{ request()->routeIs('cart.*') ? 'active' : '' }}">

                                <i class="bi bi-cart3"></i>
                                Keranjang

                                @php
                                    $cartCount = collect(session('cart', []))
                                        ->sum('quantity');
                                @endphp

                                @if ($cartCount > 0)
                                    <span class="badge bg-danger">
                                        {{ $cartCount }}
                                    </span>
                                @endif

                            </a>

                        </li>
                    @endif

                </ul>

                {{-- ACTION BUTTON --}}
                <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">

                    {{-- DARK MODE --}}
                    <button
                        type="button"
                        class="btn btn-outline-secondary"
                        id="themeToggle"
                        aria-label="Ubah tema">

                        <i class="bi bi-sun" id="themeIcon"></i>

                    </button>

                    {{-- LOGIN / DASHBOARD --}}
                    @auth

                        @if (\Illuminate\Support\Facades\Route::has('admin.dashboard'))
                            <a href="{{ route('admin.dashboard') }}"
                               class="btn btn-primary">

                                <i class="bi bi-speedometer2 me-1"></i>
                                Dashboard

                            </a>
                        @endif

                        @if (\Illuminate\Support\Facades\Route::has('logout'))
                            <form action="{{ route('logout') }}" method="POST">

                                @csrf

                                <button type="submit"
                                        class="btn btn-outline-danger">

                                    Logout

                                </button>

                            </form>
                        @endif

                    @else

                        @if (\Illuminate\Support\Facades\Route::has('login'))
                            <a href="{{ route('login') }}"
                               class="btn btn-primary">

                                <i class="bi bi-person-circle me-1"></i>
                                Login

                            </a>
                        @endif

                    @endauth

                </div>

            </div>

        </div>

    </nav>

    {{-- MAIN CONTENT --}}
    <main>

        @yield('content')

    </main>

    {{-- FOOTER --}}
    <footer class="bg-body border-top py-4">

        <div class="container">

            <div class="row align-items-center">

                <div class="col-md-6 text-center text-md-start">

                    <strong>
                        <i class="bi bi-bag-check-fill text-primary me-1"></i>
                        SouvenirParmad
                    </strong>

                    <p class="text-body-secondary small mb-0 mt-1">
                        Merchandise dan souvenir kampus.
                    </p>

                </div>

                <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">

                    <small class="text-body-secondary">

                        &copy; {{ date('Y') }} SouvenirParmad.
                        All Rights Reserved.

                    </small>

                </div>

            </div>

        </div>

    </footer>

    {{-- BOOTSTRAP JAVASCRIPT --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- DARK MODE SCRIPT --}}
    <script>
        (function () {

            const body = document.documentElement;
            const toggle = document.getElementById('themeToggle');
            const icon = document.getElementById('themeIcon');

            function applyTheme(theme) {

                body.setAttribute('data-bs-theme', theme);

                if (icon) {
                    icon.className = theme === 'dark'
                        ? 'bi bi-moon-stars'
                        : 'bi bi-sun';
                }
            }

            let savedTheme = 'light';

            try {
                savedTheme = localStorage.getItem('merch-theme') || 'light';
            } catch (error) {
                savedTheme = 'light';
            }

            applyTheme(savedTheme);

            if (toggle) {

                toggle.addEventListener('click', function () {

                    const currentTheme =
                        body.getAttribute('data-bs-theme');

                    const newTheme =
                        currentTheme === 'dark' ? 'light' : 'dark';

                    applyTheme(newTheme);

                    try {
                        localStorage.setItem('merch-theme', newTheme);
                    } catch (error) {
                        // Tetap berfungsi tanpa localStorage.
                    }

                });

            }

        })();
    </script>

    @stack('scripts')

</body>
</html>
