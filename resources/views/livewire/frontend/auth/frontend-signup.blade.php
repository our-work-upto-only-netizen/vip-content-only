<main class="main">

    <!-- breadcrumb -->
    <div class="site-breadcrumb" style="background: url(assets/img/breadcrumb/01.jpg)">
        <div class="container">
            <h2 class="breadcrumb-title">Sign Up</h2>
            <ul class="breadcrumb-menu">
                <li><a href="{{ route('frontend.home') }}">Home</a></li>
                <li class="active">Sign Up</li>
            </ul>
        </div>
    </div>
    <!-- breadcrumb end -->


    <!-- register area -->
    <div class="auth-area py-100">
        <div class="container">
            <div class="col-md-9 col-lg-7 col-xl-6 mx-auto">
                <div class="auth-wrap">
                    <div class="auth-header">
                        <img src="assets/img/custom/logo.png" class="logo-dark-mode" alt="">
                        <img src="assets/img/custom/logo.png" class="logo-light-mode" alt="">
                        <p>Create your moplay account</p>
                    </div>
                    <div class="auth-form">
                        <form wire:submit.prevent="register">
                            <div class="form-group">
                                <label>Full Name</label>
                                <input type="text" class="form-control" placeholder="Your Name"
                                    wire:model.defer="name">
                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" class="form-control" placeholder="Your Email"
                                    wire:model.defer="email">
                                @error('email')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" class="form-control" placeholder="Your Password"
                                    wire:model.defer="password">
                                @error('password')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>


                            <div class="form-group">
                                <label>Confirm Password</label>
                                <input type="password" class="form-control" placeholder="Confirm Password"
                                    wire:model.defer="password_confirmation">
                                @error('password_confirmation')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="auth-check">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="agree" wire:model="agree">
                                    <label class="form-check-label" for="agree">
                                        I agree with the <a href="#">Terms Of Service.</a>
                                    </label>
                                </div>
                                @error('agree')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="auth-btn mt-3">
                                <button type="submit" class="theme-btn">
                                    <span class="far fa-paper-plane"></span> Sign Up
                                </button>
                            </div>
                        </form>

                        
                        <div class="auth-footer">
                            {{-- <div class="auth-social">
                                <span class="auth-divider">or</span>
                                <div class="auth-social-list">
                                    <a href="#" class="auth-fb"><i class="fab fa-facebook-f"></i>Facebook</a>
                                    <a href="#" class="auth-gl"><i class="fab fa-google"></i>Google</a>
                                    <a href="#" class="auth-tw"><i class="fab fa-x-twitter"></i>Twitter</a>
                                </div>
                            </div> --}}
                            <p>Already have an account? <a href="{{ route('frontend.auth.login') }}">Sign In.</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- register area end -->

</main>
