<main class="main">

    <!-- about page top section -->
    <div class="about-hero-section py-sm-40 text-white" style="
    background: linear-gradient(145deg, #111 0%, #1c1c1c 100%);
    position: relative;
    overflow: hidden;">
        <div class="container text-center">
            <!-- Logo -->
            <div class="mb-4">
                <img src="{{ asset('assets/img/custom/logo-2.png') }}" class="m-0 p-0" alt="Worldskandi Logo"
                    style="max-height: 200px;">
            </div>
            <!-- Headline -->
            <h1 style="font-size: 28px; font-weight: 700; color: #ccc; m-0 p-0">{{ __('ABOUT Worldskandi') }}</h1>
            <p class="lead" style="font-size: 16px; color: #ccc;">
                {{ __('The #1 Underground Community for Premium Leaks & Adult Content') }}
            </p>
        </div>
    </div>

    <!-- about content section -->
    <div class="about-content-section py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="about-content text-white"
                        style="background: #0f0f0f; padding: 40px; border-radius: 16px; border: 2px solid #d4a73f; box-shadow: 0 0 20px rgba(212,167,63,0.1);">
                        <!-- Intro Text -->
                        <p style="font-size: 15px; line-height: 1.8;">
                            <strong>Worldskandi VIP</strong> is the official VIP area of the legendary Telegram
                            community <strong>Worldskandi</strong> – known for its exclusive content, daily updates, and
                            uncensored experiences.
                        </p>

                        <p style="font-size: 15px; line-height: 1.8;">
                            With over <strong>100,000+ members</strong> and a strong reputation in the scene,
                            Worldskandi delivers what others only promise:
                            <br>
                            🔓 Verified leaks, 🔥 trending content, and 💎 exclusive uploads – all in one secure and
                            private platform.
                        </p>

                        <p style="font-size: 15px; line-height: 1.8;">
                            We don’t track, log, or limit. You decide what you watch – when and where you want.
                        </p>

                        <hr class="my-4" style="border-top: 1px dashed #555;">

                        <!-- Features -->
                        <div class="row text-start">
                            <div class="col-md-6 mb-3">
                                <div class="d-flex">
                                    <div class="me-3">
                                        <i class="fas fa-check-circle text-warning" style="font-size: 20px;"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1 text-white" style="font-size: 16px;"> Real & Verified</h6>
                                        <p style="font-size: 14px; color: #ccc;">Only real content – no fakes, no spam,
                                            no clickbait. Every upload is checked manually.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex">
                                    <div class="me-3">
                                        <i class="fas fa-lock text-warning" style="font-size: 20px;"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1 text-white" style="font-size: 16px;"> 100% Private</h6>
                                        <p style="font-size: 14px; color: #ccc;">Watch anonymously on all your devices.
                                            No registration needed. Full privacy.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Telegram CTA Button -->
                        <div class="text-center mt-4">
                            <a href="https://t.me/Worldskandinavi" target="_blank"
                                class="btn d-inline-flex align-items-center" style="
                                background: linear-gradient(135deg, #0088cc, #00aced);
                                color: #fff;
                                padding: 10px 24px;
                                font-size: 15px;
                                font-weight: 500;
                                border-radius: 30px;
                                box-shadow: 0 4px 12px rgba(0, 136, 204, 0.3);
                                text-decoration: none;
                                transition: all 0.3s ease;">
                                <i class="fab fa-telegram-plane me-2" style="font-size: 18px;"></i>
                                {{ __('Join our Telegram') }}
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- counter area -->
    <div class="counter-area pt-6 pb-6 pt-md-4 pb-md-4 pt-sm-2 pb-sm-2">
        <div class="container">
            <div class="row gx-3 gy-4">
                <div class="col-lg-3 col-sm-6 col-6">
                    <div class="counter-box">
                        <div class="icon">
                            <i class="icon-computer-play-1"></i>
                        </div>
                        <div>
                            <span class="counter" data-count="+" data-to="900" data-speed="3000">900</span>
                            <h6 class="title">{{ __('+ VIP Videos') }}</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 col-6">
                    <div class="counter-box">
                        <div class="icon">
                            <i class="icon-rate"></i>
                        </div>
                        <div>
                            <span class="counter" data-count="+" data-to="2500" data-speed="3000">2500</span>
                            <h6 class="title">{{ __('+ Folders') }}</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 col-6">
                    <div class="counter-box">
                        <div class="icon">
                            <i class="icon-user"></i>
                        </div>
                        <div>
                            <span class="counter" data-count="+" data-to="300" data-speed="3000">250</span>
                            <h6 class="title">{{ __('+ Global Viewers') }}</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 col-6">
                    <div class="counter-box">
                        <div class="icon">
                            <i class="icon-medal-1"></i>
                        </div>
                        <div>
                            <span class="counter" data-count="+" data-to="30" data-speed="3000">30</span>
                            <h6 class="title"> <span style="color:#f9006e">+ </span> {{ __('Actors') }}</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- counter area end -->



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