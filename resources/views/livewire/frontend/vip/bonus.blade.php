<main class="main">
    <!-- breadcrumb -->
    <div class="site-breadcrumb" style="background: url(assets/img/breadcrumb/01.jpg)">
        <div class="container">
            <h2 class="breadcrumb-title">{{ __('About WorldsKandi VIP') }}</h2>
            <ul class="breadcrumb-menu">
                <li><a href="{{ route('frontend.home') }}">{{ __('Home') }}</a></li>
                <li class="active">{{ __('About WorldsKandi VIP') }}</li>
            </ul>
        </div>
    </div>
    <!-- breadcrumb end -->


    <!-- feature area -->
    <div class="feature-area bg py-80 d-none d-sm-block">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 mx-auto">
                    <div class="site-heading text-center">
                        <span class="site-title-tagline">{{ __('Features') }}</span>
                        <h2 class="site-title">{{ __('Discover Our') }} <span>{{ __('Features') }}</span></h2>
                    </div>
                </div>
            </div>
            <div class="feature-wrapper">
                <div class="row">
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="feature-item wow fadeInUp" data-wow-delay=".25s">
                            <span class="count">01</span>
                            <div class="feature-icon">
                                <i class="icon-stream-1"></i>
                            </div>
                            <h4 class="feature-title">{{ __('Full HD & 4K Streaming') }}</h4>
                            <p>{{ __('Watch your favorite movies and shows in crisp Full HD and 4K resolution.') }}</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="feature-item wow fadeInDown" data-wow-delay=".25s">
                            <span class="count">02</span>
                            <div class="feature-icon">
                                <i class="icon-server-2"></i>
                            </div>
                            <h4 class="feature-title">{{ __('Offline Downloads') }}</h4>
                            <p>{{ __('Save videos to watch offline anytime, even without an internet connection.') }}
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="feature-item wow fadeInUp" data-wow-delay=".25s">
                            <span class="count">03</span>
                            <div class="feature-icon">
                                <i class="icon-safe"></i>
                            </div>
                            <h4 class="feature-title">{{ __('Personalized Recommendations') }}</h4>
                            <p>{{ __('Get tailored suggestions based on your watch history and preferences.') }}</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="feature-item wow fadeInDown" data-wow-delay=".25s">
                            <span class="count">04</span>
                            <div class="feature-icon">
                                <i class="icon-money-bag"></i>
                            </div>
                            <h4 class="feature-title">{{ __('Multi-Device Access') }}</h4>
                            <p>{{ __('Stream seamlessly across your TV, phone, tablet, and computer.') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- feature area end -->

    <!-- cta-area -->
    <div class="cta-area py-5 py-md-5 py-sm-3" style="background-color: #0a0a0a; color: #fff;">
        <div class="container">
            <div class="cta-wrapper text-center">
                <div class="row align-items-center">
                    <div class="col-lg-8 mx-auto">
                        <div class="cta-content">
                            <h1 class="mb-3" style="color: #f9006e;">
                                {{ __('Join WorldsKandi VIP & Unlock Exclusive Access') }}
                            </h1>
                            <p class="mb-4" style="font-size: 16px;">
                                {{ __('Access 100% private content including VIP models, premium videos, and exclusive leaks—all in one secure platform.') }}
                            </p>
                            <a href="{{ route('frontend.home') }}#plans" class="btn px-4 py-2"
                                style="background-color: #f9006e; color: #fff; border: none;">
                                {{ __('Become a VIP Now') }} <i class="fas fa-arrow-right-long ms-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- cta-area end -->


</main>