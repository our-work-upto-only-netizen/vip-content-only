<!DOCTYPE html>
<html lang="en">

<head>
    <!-- meta tags -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <title>World Skandi</title>
    <link rel="icon" type="image/x-icon" href="assets/img/custom/logo.png">
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/all-fontawesome.min.css">
    <link rel="stylesheet" href="/assets/css/icomoon.css">
    <link rel="stylesheet" href="/assets/css/animate.min.css">
    <link rel="stylesheet" href="/assets/css/magnific-popup.min.css">
    <link rel="stylesheet" href="/assets/css/owl.carousel.min.css">
    @stack('styles')
    <link rel="stylesheet" href="/assets/css/style.css">
    {{-- video player --}}
    <link rel="stylesheet" href="https://cdn.plyr.io/3.7.8/plyr.css" />
    @livewireStyles
</head>

<body class="home-4">
    <!-- preloader -->
    <div class="preloader">
        <div class="loader-ripple">
            <div></div>
            <div></div>
        </div>
    </div>
    <!-- header area -->
    <header class="header">
        <div class="main-navigation">
            <nav class="navbar navbar-expand-lg">
                <div class="container position-relative">
                    <a class="navbar-brand" href="{{ route('frontend.home') }}">
                        <img src="{{ asset('assets/img/custom/logo.png') }}" class="logo-dark-mode" alt="logo">
                        <img src="{{ asset('assets/img/custom/logo.png') }}" class="logo-light-mode" alt="logo">
                    </a>
                    <div class="mobile-menu-right">
                        <div class="nav-search-wrap">
                            <div class="search-btn">
                                <button type="button" class="nav-right-link search-box-outer"><i
                                        class="icon-search"></i></button>
                            </div>
                            <!-- mobile search area -->
                            <div class="search-area">
                                <form action="#">
                                    <div class="form-group">
                                        <input type="text" class="form-control"
                                            placeholder="{{ __('Type Keyword...') }}">
                                        <button type="submit" class="search-icon-btn"><i
                                                class="icon-search"></i></button>
                                    </div>
                                </form>
                            </div>
                            <!-- mobile search area end -->
                        </div>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                            data-bs-target="#main_nav" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                            <span class="navbar-toggler-mobile-icon"><i class="icon-menu-2"></i></span>
                        </button>
                    </div>
                    <div class="collapse navbar-collapse" id="main_nav">
                        <ul class="navbar-nav">
                            @php use Illuminate\Support\Facades\Route; @endphp
                            <li class="nav-item">
                                <a class="nav-link {{ Route::is('frontend.home') ? 'active' : '' }}"
                                    href="{{ route('frontend.home') }}">{{ __('Home') }}</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ Route::is('frontend.about') ? 'active' : '' }}"
                                    href="{{ route('frontend.about') }}">{{ __('About') }}</a>
                            </li>
                            <li class="nav-item">
                                @auth
                                    <a class="nav-link {{ Route::is('frontend.vip-content') ? 'active' : '' }}"
                                        href="{{ Auth::user()->is_paid ? route('frontend.vip-content') : url('/#plans') }}">
                                        {{ __('VIP Content') }}
                                    </a>
                                @else
                                    <a class="nav-link"
                                        href="{{ route('frontend.auth.login') }}">{{ __('VIP Content') }}</a>
                                @endauth
                            </li>

                            <!-- 🟡 MOBILE LOGIN/DASHBOARD BUTTON -->
                            <li class="nav-item d-lg-none mt-3">
                                @auth
                                    @if (Auth::user()->is_admin)
                                        <a href="{{ route('admin.dashboard') }}" class="theme-btn w-100">
                                            <i class="fas fa-gauge-high me-1"></i> {{ __('Dashboard') }}
                                        </a>
                                    @else
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="theme-btn w-100">
                                                <i class="fas fa-sign-out-alt me-1"></i> {{ __('Logout') }}
                                            </button>
                                        </form>
                                    @endif
                                @else
                                    <a href="{{ route('frontend.auth.login') }}" class="theme-btn w-100">
                                        <i class="fas fa-sign-in-alt me-1"></i> {{ __('Sign In') }}
                                    </a>
                                @endauth
                            </li>
                        </ul>
                        <div class="nav-right">
                            <div class="nav-search-wrap">
                                <div class="search-btn">
                                    <button type="button" class="nav-right-link search-box-outer">
                                        <i class="icon-search"></i>
                                    </button>
                                </div>
                                <!-- search area -->
                                <div class="search-area">
                                    <form action="#">
                                        <div class="form-group">
                                            <input type="text" class="form-control"
                                                placeholder="{{ __('Type Keyword...') }}">
                                            <button type="submit" class="search-icon-btn">
                                                <i class="icon-search"></i>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                                <!-- search area end -->
                            </div>

                            <!-- search area end -->
                            <div class="footer-language mt-0">
                                <div class="dropdown">
                                    @php
                                        $cur_locale = \Illuminate\Support\Facades\App::currentLocale();
                                    @endphp
                                    <a href="#" class="language dropdown-toggle" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        <img src="{{ $cur_locale == 'en' ? '/assets/img/country/united-states.png' : 'assets/img/country/germany.png' }}  "
                                            alt="">
                                        <span>{{ $cur_locale == 'en' ? __('English') : __('German') }}</span>
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item"
                                                href="{{ route('set-locale', ['locale' => 'en']) }}">
                                                <img src="assets/img/country/united-states.png" alt="">
                                                {{ __('English') }}
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item"
                                                href="{{ route('set-locale', ['locale' => 'de']) }}">
                                                <img src="assets/img/country/germany.png" alt="">
                                                {{ __('German') }}
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="nav-right-btn">
                                @auth
                                    @php
                                        $is_admin = Auth::user()->is_admin;
                                    @endphp

                                    @if ($is_admin == 1)
                                        <a href="{{ route('admin.dashboard') }}" class="theme-btn">
                                            <i class="fas fa-gauge-high"></i> {{ __('Dashboard') }}
                                        </a>
                                    @else
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="theme-btn w-100">
                                                <i class="fas fa-sign-out-alt me-1"></i> {{ __('Logout') }}
                                            </button>
                                        </form>
                                    @endif
                                @else
                                    <a href="{{ route('frontend.auth.login') }}" class="theme-btn">
                                        <i class="fas fa-sign-in-alt"></i> {{ __('Sign In') }}
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </header>
    <!-- header area end -->
    {{ $slot }}
    
    <!-- Footer -->
    <footer class="footer-area bg-dark text-white pt-4 pb-3">
        <div class="container">
            <div class="row align-items-center">
                <!-- Logo & About -->
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <a href="#">
                        <img src="/assets/img/custom/logo.png" alt="Logo" style="height: 40px;">
                    </a>
                    <p class="mb-0 small mt-2">
                        © <span id="date"></span> WorldsKandi. {{ __('All rights reserved.') }}
                    </p>
                </div>
                <!-- Social Icons -->
                <div class="col-md-6 text-center text-md-end">
                    <ul class="list-inline mb-0">
                        <li class="list-inline-item mx-2">
                            <a href="#"><i class="fab fa-telegram-plane text-white"></i></a>
                        </li>
                        <li class="list-inline-item mx-2">
                            <a href="#"><i class="fab fa-instagram text-white"></i></a>
                        </li>
                        <li class="list-inline-item mx-2">
                            <a href="#"><i class="fab fa-tiktok text-white"></i></a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Footer Nav Tabs -->
            <div class="row mt-3">
                <div class="col text-center">
                    <ul class="list-inline mb-3">
                        <li class="list-inline-item mx-3">
                            {{-- <a href="#" class="text-white text-decoration-none">
                                {{ __('DMCA') }}
                            </a> --}}
                        </li>
                        <li class="list-inline-item mx-3">
                            <a href="#" class="text-white text-decoration-none">
                                {{ __('Privacy Policy') }}
                            </a>
                        </li>
                        <li class="list-inline-item mx-3">
                            <a href="#" class="text-white text-decoration-none" data-bs-toggle="modal"
                                data-bs-target="#supportModal">
                                {{ __('Contact') }}
                            </a>
                        </li>
                        <li class="list-inline-item mx-3">
                            <a href="#" class="text-white text-decoration-none">
                                {{ __('Terms of Use') }}
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <hr>
        </div>
    </footer>

    <!-- Support Modal -->
    <div class="modal fade" id="supportModal" tabindex="-1" aria-labelledby="supportModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="
                background-color: #0f0f0f;
                border: 2px solid #d4a73f;
                border-radius: 16px;
                color: #fff;
            ">

                <div class="modal-header">
                    <h5 class="modal-title text-white" id="supportModalLabel">Ticket erstellen</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Schließen"></button>
                </div>

                <div class="modal-body px-4 py-3">
                    <form method="POST" action="{{ route('support.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" name="name" id="name"
                                class="form-control bg-dark text-white border-secondary" placeholder="Dein Name"
                                value="{{ old('name') }}">
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">E-Mail</label>
                            <input type="email" name="email" id="email"
                                class="form-control bg-dark text-white border-secondary" placeholder="dein@email.de"
                                value="{{ old('email') }}">
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label">Betreff</label>
                            <input type="text" name="subject" id="subject"
                                class="form-control bg-dark text-white border-secondary"
                                placeholder="Thema deines Anliegens" value="{{ old('subject') }}">
                        </div>

                        <div class="mb-3">
                            <label for="category" class="form-label">Kategorie</label>
                            <select name="category" id="category"
                                class="form-select bg-dark text-white border-secondary">
                                <option value="Support" {{ old('category') == 'Support' ? 'selected' : '' }}>Support
                                </option>
                                <option value="VIP" {{ old('category') == 'VIP' ? 'selected' : '' }}>VIP</option>
                                <option value="Copyright" {{ old('category') == 'Copyright' ? 'selected' : '' }}>Copyright
                                </option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label">Nachricht</label>
                            <textarea name="message" id="message" rows="4"
                                class="form-control bg-dark text-white border-secondary"
                                placeholder="Beschreibe dein Anliegen...">{{ old('message') }}</textarea>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-warning fw-bold">
                                📩 Ticket absenden
                            </button>
                        </div>
                    </form>

                </div>

            </div>
        </div>
    </div>



    <a href="#" id="scroll-top"><i class="fas fa-arrow-up"></i></a>
    <script src="https://cdn.plyr.io/3.7.8/plyr.polyfilled.js"></script>

    <!-- js -->
    <script src="/assets/js/jquery-3.7.1.min.js"></script>
    <script src="/assets/js/modernizr.min.js"></script>
    <script src="/assets/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/js/imagesloaded.pkgd.min.js"></script>
    <script src="/assets/js/jquery.magnific-popup.min.js"></script>
    <script src="/assets/js/isotope.pkgd.min.js"></script>
    <script src="/assets/js/jquery.appear.min.js"></script>
    <script src="/assets/js/jquery.easing.min.js"></script>
    <script src="/assets/js/owl.carousel.min.js"></script>
    <script src="/assets/js/counter-up.js"></script>
    <script src="/assets/js/wow.min.js"></script>
    @stack('scripts')
    <script src="/assets/js/main.js"></script>
    @livewireScripts
</body>

</html>