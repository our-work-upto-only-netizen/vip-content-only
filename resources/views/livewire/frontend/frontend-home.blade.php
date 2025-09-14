<main class="main">


    <!-- hero slider -->
    <div class="hero-section hs-1">
        <div class="container">
            <div class="hero-slider owl-carousel owl-theme">

                <!-- Slide 1: Intro -->
                <div class="hero-single"
                    style="background: url('assets/img/slider/slider_1.jpg') center/cover no-repeat;">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-6">
                                <div class="hero-content">
                                    <h6 class="hero-sub-title" data-animation="fadeInDown" data-delay=".25s">
                                        {{ __('Welcome') }} <span class="d-none d-sm-inline"></span>
                                    </h6>
                                    <h1 class="hero-title" data-animation="fadeInLeft" data-delay=".50s">
                                        {{ __('to Worldskandi VIP') }} 
                                    </h1>
                                    <p data-animation="fadeInRight" data-delay="1s">
                                        {{ __('Exclusive. Better. Much easier than Telegram') }}
                                    </p>
                                    <div class="hero-btn" data-animation="fadeInUp" data-delay="1.25s">
                                        <a href="{{ route('frontend.auth.signup')}}" class="theme-btn">
                                            <span class="icon-play-3"></span> {{ __('Create Free Account') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 2: What We Offer -->
                <div class="hero-single"
                    style="background: url('assets/img/slider/slider_2.jpg') center/cover no-repeat;">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-6">
                                <div class="hero-content">
                                    <h6 class="hero-sub-title" data-animation="fadeInDown" data-delay=".25s">
                                        {{ __('Our exclusive') }}
                                    </h6>
                                    <h1 class="hero-title" data-animation="fadeInLeft" data-delay=".50s">
                                        {{ __('VIP videos, folders & more') }}
                                    </h1>
                                    <p data-animation="fadeInRight" data-delay="1s">
                                        {{ __('Access our fully loaded VIP area – including forwards, private leaks & daily updates. All in one place.') }}
                                    </p>
                                    <div class="hero-btn" data-animation="fadeInUp" data-delay="1.25s">
                                        <a href="{{ route('frontend.vip-content') }}" class="theme-btn">
                                            <span class="icon-play-3"></span> {{ __('Explore Now') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 3: Packages -->
                <div class="hero-single"
                    style="background: url('assets/img/slider/slider_3.jpg') center/cover no-repeat;">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-6">
                                <div class="hero-content">
                                    <h6 class="hero-sub-title" data-animation="fadeInDown" data-delay=".25s">
                                        {{ __('Our Packages') }}
                                    </h6>
                                    <h1 class="hero-title" data-animation="fadeInLeft" data-delay=".50s">
                                        {{ __('Choose ') }} <span>{{ __('your access level') }}</span>
                                    </h1>
                                    <p data-animation="fadeInRight" data-delay="1s">
                                        {{ __('Pay monthly for exclusive access to our VIP folder – or go all-in and enjoy full content just like on Telegram.') }}
                                    </p>
                                    <div class="hero-btn" data-animation="fadeInUp" data-delay="1.25s">
                                        <a href="#plans" class="theme-btn">
                                            <span class="icon-play-3"></span> {{ __('See our packages') }}
                                        </a>
                                        {{-- <a href="{{ route('frontend.vip-content') }}"
                                            class="theme-btn theme-btn2">{{ __('Vip Content') }}</a> --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- hero slider end -->

    <!-- testimonial area -->
    <div class="testimonial-area ts-bg py-80 py-md-60 py-sm-40 py-3">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mx-auto d-none d-md-block">
                    <div class="site-heading text-center">
                        <span class="site-title-tagline d-none d-md-block">{{ __('Testimonials') }}</span>
                        <h2 class="site-title text-white d-none d-md-block">
                            {{ __('Hear from Our') }} <span>{{ __('Viewers') }}</span> {{ __('Worldwide') }}
                        </h2>
                    </div>
                </div>
            </div>
            <div class="testimonial-slider owl-carousel owl-theme">
                <!-- Testimonial 1 -->
                <div class="testimonial-item"
                    style="height: 100%; min-height: 320px; background-color: #0d0f14; padding: 30px; border-radius: 10px; display: flex; flex-direction: column; justify-content: space-between;">

                    <div>
                        <div class="testimonial-rate mb-2">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <div class="testimonial-quote">
                            <p>{{ __('Habe abonniert für Katharina Amalia habe mehr bekommen als ich dachte') }}
                            </p>
                        </div>
                    </div>
                    <div class="testimonial-author mt-3" style="display: flex; align-items: center;">
                        <div class="author-img me-3">
                            <img src="{{ asset('assets/img/testimonial/1.jpeg') }}" alt="{{ __('Viewer photo') }}"
                                style="width: 60px; height: 60px; border-radius: 50%;">
                        </div>
                        <div class="author-info text-white">
                            <h4 class="mb-0">{{ __('Deria') }}</h4>
                            <p class="mb-0">{{ __('Premium Member') }}</p>
                        </div>
                    </div>
                    <span class="quote-icon"><i class="icon-quote-2"></i></span>
                </div>

                <!-- Testimonial 2 -->
                <div class="testimonial-item"
                    style="height: 100%; min-height: 320px; background-color: #0d0f14; padding: 30px; border-radius: 10px; display: flex; flex-direction: column; justify-content: space-between;">

                    <div>
                        <div class="testimonial-rate mb-2">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <div class="testimonial-quote">
                            <p>{{ __('Damals worldskandi auf Telegram war die beste Gruppe was man bekommen hat die Videos waren Crazy die Website erinnert mich an früher') }}
                            </p>
                        </div>
                    </div>
                    <div class="testimonial-author mt-3" style="display: flex; align-items: center;">
                        <div class="author-img me-3">
                            <img src="{{ asset('assets/img/testimonial/2.png') }}" alt="{{ __('Viewer photo') }}"
                                style="width: 60px; height: 60px; border-radius: 50%;">
                        </div>
                        <div class="author-info text-white">
                            <h4 class="mb-0">{{ __('Kalle47') }}</h4>
                            <p class="mb-0">{{ __('Subscriber') }}</p>
                        </div>
                    </div>
                    <span class="quote-icon"><i class="icon-quote-2"></i></span>
                </div>

                <!-- Testimonial 3 -->
                <div class="testimonial-item"
                    style="height: 100%; min-height: 320px; background-color: #0d0f14; padding: 30px; border-radius: 10px; display: flex; flex-direction: column; justify-content: space-between;">

                    <div>
                        <div class="testimonial-rate mb-2">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <div class="testimonial-quote">
                            <p>{{ __('Chat war immer zu , habe dann abonniert beste Entscheidung vallah') }}
                            </p>
                        </div>
                    </div>
                    <div class="testimonial-author mt-3" style="display: flex; align-items: center;">
                        <div class="author-img me-3">
                            <img src="{{ asset('assets/img/testimonial/3.jpeg') }}" alt="{{ __('Viewer photo') }}"
                                style="width: 60px; height: 60px; border-radius: 50%;">
                        </div>
                        <div class="author-info text-white">
                            <h4 class="mb-0">{{ __('Muha') }}</h4>
                            <p class="mb-0">{{ __('Verified User') }}</p>
                        </div>
                    </div>
                    <span class="quote-icon"><i class="icon-quote-2"></i></span>
                </div>

                <!-- Testimonial 4 -->
                <div class="testimonial-item"
                    style="height: 100%; min-height: 320px; background-color: #0d0f14; padding: 30px; border-radius: 10px; display: flex; flex-direction: column; justify-content: space-between;">

                    <div>
                        <div class="testimonial-rate mb-2">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <div class="testimonial-quote">
                            <p>{{ __('Deutsche Amateur Ordner war krank') }}
                            </p>
                        </div>
                    </div>
                    <div class="testimonial-author mt-3" style="display: flex; align-items: center;">
                        <div class="author-img me-3">
                            <img src="{{ asset('assets/img/testimonial/4.jpeg') }}" alt="{{ __('Viewer photo') }}"
                                style="width: 60px; height: 60px; border-radius: 50%;">
                        </div>
                        <div class="author-info text-white">
                            <h4 class="mb-0">{{ __('David') }}</h4>
                            <p class="mb-0">{{ __('Mobile User') }}</p>
                        </div>
                    </div>
                    <span class="quote-icon"><i class="icon-quote-2"></i></span>
                </div>

                <!-- Testimonial 5 -->
                <div class="testimonial-item"
                    style="height: 100%; min-height: 320px; background-color: #0d0f14; padding: 30px; border-radius: 10px; display: flex; flex-direction: column; justify-content: space-between;">

                    <div>
                        <div class="testimonial-rate mb-2">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <div class="testimonial-quote">
                            <p>{{ __('Ordner werden auch regelmäßig aufgefüllt deshalb kann man sich nicht beklagen') }}
                            </p>
                        </div>
                    </div>
                    <div class="testimonial-author mt-3" style="display: flex; align-items: center;">
                        <div class="author-img me-3">
                            <img src="{{ asset('assets/img/testimonial/5.jpeg') }}" alt="{{ __('Viewer photo') }}"
                                style="width: 60px; height: 60px; border-radius: 50%;">
                        </div>
                        <div class="author-info text-white">
                            <h4 class="mb-0">{{ __('Merve') }}</h4>
                            <p class="mb-0">{{ __('VIP User') }}</p>
                        </div>
                    </div>
                    <span class="quote-icon"><i class="icon-quote-2"></i></span>
                </div>
            </div>
        </div>
    </div>
    <!-- testimonial area end -->
   

<div style="background-color: #000; color: #fff; font-family: 'Inter', sans-serif; text-align: center; padding: 40px 20px;" id="plans">

    <div class="container text-center">
        <!-- Header -->
        <h1 class="mb-3 display-4 d-none d-md-block" style="color: #FFD700; font-family: 'Georgia', serif;">
            {{ __('WORLD')}} <span style="color: #FFD700;">SKANDI</span><br>
            <span style="color: #FFD700;">VIP</span>
        </h1>
        <h1 class="mb-3 h3 d-block d-md-none" style="color: #FFD700; font-family: 'Georgia', serif;">
            {{ __('WORLD')}} {{ __('SKANDI')}}<br><span style="color: #FFD700;">VIP</span>
        </h1>

        <h2 class="my-4 h4" style="color: #FFD700; font-family: 'Georgia', serif;">
            {{ __('Erhalte Zugang zu')}}<br>{{ __('exklusiven Inhalten') }}
        </h2>

        <!-- CTA Button -->
        <a href="#plans" class="mb-5 px-4 py-2 fw-semibold rounded" style="
            background: linear-gradient(to right, #ffffff 0%, #FFD700 20%, #D4AF37 40%, #FFD700 60%);
            color: #1a1a1a;
            border: none;
            font-size: 1rem;
            background-size: 200% 100%;
            background-position: left center;
            transition: all 0.3s ease;
        ">
            {{ __('Jetzt ViP werden') }}
        </a>

        <!-- Crypto Icons -->
        <div class="icon-group mb-4 d-flex justify-content-center flex-wrap gap-3">
            <i class="fab fa-bitcoin" style="font-size: 28px; color: #FFD700;"></i>
            <i class="fab fa-ethereum" style="font-size: 28px; color: #FFD700;"></i>
            <i class="fab fa-viacoin" style="font-size: 28px; color: #FFD700;"></i>
        </div>

        <h3 class="mb-4 h5" style="color: #FFD700; font-family: 'Georgia', serif;">
            {{ __('Bezahlmethoden') }}
        </h3>
    </div>

    <!-- Pricing Cards -->
    <div class="container">
        <div class="row justify-content-center g-4">
            <!-- Starter VIP -->
            <div class="col-md-6">
                <div class="card h-100 text-start"
                    style="background-color: transparent; border: 1px solid rgba(255, 215, 0, 0.3); border-radius: 12px; padding: 30px; color: #fff; transition: 0.3s; min-height: 460px;">
                    <div>
                        <h3 style="font-size: 2.2rem; color: #FFD700; font-family: 'Georgia', serif;">€25</h3>
                        <ul class="ps-0" style="list-style: none; color: #ccc;">
                            <li class="mb-2"><span style="color: #FFD700;">✔</span> Zugriff auf wöchentliche Leaks</li>
                            <li class="mb-2"><span style="color: #FFD700;">✔</span> Standard-Qualität</li>
                            <li class="mb-2"><span style="color: #FFD700;">✔</span> Privater Wiedergabemodus</li>
                            <li class="mb-2"><span style="color: #FFD700;">❌</span> Kein Zugang zum Bonusbereich</li>
                        </ul>
                        <small class="d-block mt-3" style="color: #ccc;">
                            Ideal für Einsteiger, die regelmäßig neue Inhalte sehen möchten.
                        </small>
                    </div>
                    <button class="gold-btn btn-sm mt-4"
                        wire:click.prevent="purchasePlan('starter')"
                        style="background: linear-gradient(to right, #ffffff 0%, #FFD700 20%, #D4AF37 40%, #FFD700 60%);
                            color: #1a1a1a; padding: 8px 16px; font-size: 14px; font-weight: 500; border-radius: 6px;
                            background-size: 200% 100%; background-position: left center;">
                        Jetzt starten
                    </button>
                </div>
            </div>

            <!-- Platinum VIP -->
            <div class="col-md-6">
                <div class="card h-100 text-start"
                    style="background-color: transparent; border: 1px solid rgba(255, 215, 0, 0.3); border-radius: 12px; padding: 30px; color: #fff; transition: 0.3s; min-height: 460px;">
                    <div>
                        <h3 style="font-size: 2.2rem; color: #FFD700; font-family: 'Georgia', serif;">€35</h3>
                        <ul class="ps-0" style="list-style: none; color: #ccc;">
                            <li class="mb-2"><span style="color: #FFD700;">✔</span> Vollständiger Archiv-Zugriff</li>
                            <li class="mb-2"><span style="color: #FFD700;">✔</span> Ultra HD + 4K Inhalte</li>
                            <li class="mb-2"><span style="color: #FFD700;">✔</span> Persönliche Wunsch-Inhalte</li>
                            <li class="mb-2"><span style="color: #FFD700;">✔</span> Bonusbereich inklusive:</li>
                            <ul class="ps-4" style="color: #ccc;">
                                <li class="mb-1"><span style="color: #FFD700;">🔸</span> Telegram-Forwards</li>
                                <li><span style="color: #FFD700;">🔸</span> Leaks aus VIP-Gruppen & Chat</li>
                            </ul>
                        </ul>
                    </div>
                    <button class="gold-btn btn-sm mt-4"
                        wire:click.prevent="purchasePlan('platinum')"
                        style="background: linear-gradient(to right, #ffffff 0%, #FFD700 20%, #D4AF37 40%, #FFD700 60%);
                            color: #1a1a1a; padding: 8px 16px; font-size: 14px; font-weight: 500; border-radius: 6px;
                            background-size: 200% 100%; background-position: left center;">
                        VIP werden
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>


</main>