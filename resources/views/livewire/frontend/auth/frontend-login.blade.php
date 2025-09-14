<main class="main">

    <!-- breadcrumb -->
    <div class="site-breadcrumb" style="background: url(assets/img/breadcrumb/01.jpg)">
        <div class="container">
            <h2 class="breadcrumb-title">{{ __('Sign In') }}</h2>
            <ul class="breadcrumb-menu">
                <li><a href="{{ route('frontend.home') }}">{{ __('Home') }}</a></li>
                <li class="active">{{ __('Sign In') }}</li>
            </ul>
        </div>
    </div>
    <!-- breadcrumb end -->

    <!-- login area -->
    <div class="auth-area py-100">
        <div class="container">
            <div class="col-md-9 col-lg-7 col-xl-6 mx-auto">
                <div class="auth-wrap">
                    <div class="auth-header">
                        <img src="assets/img/custom/logo.png" class="logo-dark-mode" alt="">
                        <img src="assets/img/custom/logo.png" class="logo-light-mode" alt="">
                        <p>{{ __('Login with your VIP account') }}</p>
                    </div>
                    <div class="auth-form">
                        <form wire:submit.prevent="login">
                            <div class="form-group">
                                <label>{{ __('Email Address') }}</label>
                                <input type="email" class="form-control" placeholder="{{ __('Your Email') }}"
                                    wire:model.defer="email">
                                @error('email')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>{{ __('Password') }}</label>
                                <input type="password" class="form-control" placeholder="{{ __('Your Password') }}"
                                    wire:model.defer="password">
                                @error('password')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="auth-check d-flex justify-content-between align-items-center">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remember"
                                        wire:model="remember">
                                    <label class="form-check-label" for="remember">{{ __('Remember Me') }}</label>
                                </div>
                                <a href="#">{{ __('Forgot Password?') }}</a>
                            </div>

                            <div class="auth-btn mt-3">
                                <button type="submit" class="theme-btn">
                                    <span class="far fa-sign-in"></span> {{ __('Sign In') }}
                                </button>
                            </div>
                        </form>

                        <div class="auth-footer">
                            <p>{{ __("Don't have an account?") }} <a href="{{ route('frontend.auth.signup') }}">{{ __('Sign Up.') }}</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- login area end -->
</main>
