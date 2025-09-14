@push('styles')
    <link rel="stylesheet" href="assets/css/nice-select.min.css">
    <link rel="stylesheet" href="assets/css/plyr.min.css">
@endpush
@push('scripts')
    <script src="assets/js/jquery.nice-select.min.js"></script>
    <script src="assets/js/plyr.min.js"></script>
@endpush
<main class="main">
    <!-- breadcrumb -->
    <div class="site-breadcrumb" style="background: url(assets/img/breadcrumb/01.jpg)">
        <div class="container">
            <h2 class="breadcrumb-title">{{ __('VIP Content Details') }}</h2>
            <ul class="breadcrumb-menu">
                <li><a href="{{ route('frontend.home') }}">{{ __('Home') }}</a></li>
                <li class="active">{{ __('VIP Content Details') }}</li>
            </ul>
        </div>
    </div>
    <!-- breadcrumb end -->
    <!-- movie single -->
    <div class="movie-single movie-single2 py-80">
        <div class="container">
            <div class="movie-single-wrap">
                <!-- movie player -->
                <div class="movie-player">
                    <div class="row">
                        <div class="col-lg-9">
                            <div>
                                <video class="player" id="player" crossorigin playsinline controls
                                    data-poster="https://cdn.plyr.io/static/demo/View_From_A_Blue_Moon_Trailer-HD.jpg">
                                    <source src="https://cdn.plyr.io/static/demo/View_From_A_Blue_Moon_Trailer-576p.mp4"
                                        type="video/mp4" size="576">
                                    <source src="https://cdn.plyr.io/static/demo/View_From_A_Blue_Moon_Trailer-720p.mp4"
                                        type="video/mp4" size="720">
                                    <source
                                        src="https://cdn.plyr.io/static/demo/View_From_A_Blue_Moon_Trailer-1080p.mp4"
                                        type="video/mp4" size="1080">
                                    <!-- Captions are optional -->
                                    <track kind="captions" label="English" srclang="en"
                                        src="https://cdn.plyr.io/static/demo/View_From_A_Blue_Moon_Trailer-HD.en.vtt"
                                        default="">
                                    <track kind="captions" label="Français" srclang="fr"
                                        src="https://cdn.plyr.io/static/demo/View_From_A_Blue_Moon_Trailer-HD.fr.vtt">
                                    <!-- If browser does not support the video tag -->
                                    <a href="https://cdn.plyr.io/static/demo/View_From_A_Blue_Moon_Trailer-576p.mp4"
                                        download="">Download</a>
                                </video>
                                <div class="movie-player-content">
                                    <div class="movie-action">
                                        <div class="movie-action-left">
                                            <div class="color-mode theme-mode-control">
                                                <button type="button" class="light-btn"><i
                                                        class="far fa-lightbulb-on"></i>Turn On Light</button>
                                                <button type="button" class="dark-btn"><i
                                                        class="far fa-lightbulb"></i>Turn Off Light</button>
                                            </div>
                                        </div>
                                        <div class="movie-action-right">
                                            <a href="#"><i class="far fa-flag"></i></a>
                                            <a href="#"><i class="far fa-heart"></i></a>
                                            <a href="#"><i class="far fa-share-alt"></i></a>
                                            <span><i class="far fa-eye"></i>25.5k Views</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="movie-server">
                                <h5 class="mb-1">Our Server</h5>
                                <a href="#" class="server-item active">
                                    <i class="icon-play-1"></i>
                                    <span class="server-info">
                                        Server 1
                                        <span class="server-name">Moplay</span>
                                    </span>
                                </a>
                                <a href="#" class="server-item">
                                    <i class="icon-play-1"></i>
                                    <span class="server-info">
                                        Server 2
                                        <span class="server-name">Playhub</span>
                                    </span>
                                </a>
                                <a href="#" class="server-item">
                                    <i class="icon-play-1"></i>
                                    <span class="server-info">
                                        Server 3
                                        <span class="server-name">Cloudplay</span>
                                    </span>
                                </a>
                                <a href="#" class="server-item">
                                    <i class="icon-play-1"></i>
                                    <span class="server-info">
                                        Server 4
                                        <span class="server-name">StreamLeo</span>
                                    </span>
                                </a>
                                <a href="#" class="server-item">
                                    <i class="icon-play-1"></i>
                                    <span class="server-info">
                                        Server 5
                                        <span class="server-name">Cloudhub</span>
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- movie single content -->
                <div class="movie-single-content mt-20">
                    <div class="row">
                        <div class="col-md-4 col-lg-3">
                            <div class="movie-img">
                                <img src="assets/img/movie/08.jpg" alt="">
                            </div>
                        </div>
                        <div class="col-md-8 col-lg-6 border-end">
                            <div class="movie-info">
                                <h4 class="movie-name">
                                    Gran Turismo
                                    <a href="https://www.youtube.com/watch?v=ckHzmP1evNU"
                                        class="theme-btn popup-youtube"><span class="fas fa-video"></span>Trailer</a>
                                </h4>
                                <p>
                                    It is a long established fact that a reader will be distracted by the readable
                                    content page when looking at its layout. The point of using Lorem Ipsum is that it
                                    has a more-or-less normal distribution of letters, as opposed to using content here
                                    making it look like readable English.
                                </p>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <div class="movie-info-item">
                                            <strong>Genre:</strong>
                                            <a href="#">Action,</a>
                                            <a href="#">Crime,</a>
                                            <a href="#">Fantacy,</a>
                                            <a href="#">Drama</a>
                                        </div>
                                        <div class="movie-info-item">
                                            <strong>Director:</strong>
                                            <a href="#">Lady Halol</a>
                                        </div>
                                        <div class="movie-info-item">
                                            <strong>Actors:</strong>
                                            <a href="#">Rosario,</a>
                                            <a href="#">Bruce Willi,</a>
                                            <a href="#">Hailo,</a>
                                            <a href="#">Josh Duhamel</a>
                                        </div>
                                        <div class="movie-info-item">
                                            <strong>Country:</strong>
                                            <a href="#">USA</a>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="movie-info-item">
                                            <strong>Duration:</strong>
                                            <span>2h 30min</span>
                                        </div>
                                        <div class="movie-info-item">
                                            <strong>Quality:</strong>
                                            <span class="quality">HD</span>
                                        </div>
                                        <div class="movie-info-item">
                                            <strong>Release:</strong>
                                            <a href="#">2025</a>
                                        </div>
                                        <div class="movie-info-item">
                                            <strong>IMDb:</strong>
                                            <span class="rating">9.7</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-7 col-lg-3">
                            <div class="movie-download">
                                <h5>Download:</h5>
                                <a href="#" class="theme-btn"><span
                                        class="fas fa-arrow-down-to-arc"></span>Download: 576p</a>
                                <a href="#" class="theme-btn"><span
                                        class="fas fa-arrow-down-to-arc"></span>Download: 720p</a>
                                <a href="#" class="theme-btn"><span
                                        class="fas fa-arrow-down-to-arc"></span>Download: 1080p</a>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="movie-keyword">
                                <span>Keywords:</span>
                                <a href="#">watch</a>
                                <a href="#">stream</a>
                                <a href="#">action</a>
                                <a href="#">2025</a>
                                <a href="#">hd download</a>
                                <a href="#">crime</a>
                                <a href="#">drama</a>
                                <a href="#">hd movie</a>
                                <a href="#">hd stream</a>
                                <a href="#">new movie</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- movie comment -->
                <div class="movie-comment mt-50">
                    <ul class="nav nav-underline mb-3" id="movieComment-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="movieComment-tab1" data-bs-toggle="pill"
                                data-bs-target="#pills-movieComment1" type="button" role="tab"
                                aria-controls="pills-movieComment1" aria-selected="true">Comments
                                <span>05</span></button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="movieComment-tab2" data-bs-toggle="pill"
                                data-bs-target="#pills-movieComment2" type="button" role="tab"
                                aria-controls="pills-movieComment2" aria-selected="false">Reviews
                                <span>08</span></button>
                        </li>
                    </ul>
                    <div class="tab-content" id="movieComment-tabContent">
                        <div class="tab-pane fade show active" id="pills-movieComment1" role="tabpanel"
                            aria-labelledby="movieComment-tab1" tabindex="0">
                            <div class="movie-comment-wrap">
                                <!-- comment list -->
                                <div class="comment-list">
                                    <div class="comment-item">
                                        <div class="comment-img">
                                            <img src="assets/img/blog/com-1.jpg" alt="thumb">
                                        </div>
                                        <div class="comment-content">
                                            <div class="comment-author">
                                                <div class="author-info">
                                                    <h5>Kecia A. Parada</h5>
                                                    <span><i class="far fa-clock"></i>July 04, 2025, 10.30PM</span>
                                                </div>
                                            </div>
                                            <div class="comment-text">
                                                <p>There are many variations of passage available but the majority have
                                                    suffered alteration in some form by injected humour randomised words
                                                    undoubtable look even slightly believable. If you are going to use a
                                                    passage you need to be sure there isn't anything embarrassing hidden
                                                    in the middle of text. All the generators on the Internet tend to
                                                    repeat predefined chunks as necessary making this the first true
                                                    generator on the Internet.</p>
                                            </div>
                                            <div class="comment-action">
                                                <a href="#"><i class="far fa-reply"></i>Reply</a>
                                                <a href="#"><i class="far fa-thumbs-up"></i>2.5k</a>
                                                <a href="#"><i class="far fa-thumbs-down"></i>1.2k</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="comment-item comment-reply">
                                        <div class="comment-img">
                                            <img src="assets/img/blog/com-2.jpg" alt="thumb">
                                        </div>
                                        <div class="comment-content">
                                            <div class="comment-author">
                                                <div class="author-info">
                                                    <h5>Thomas A. Lindsey</h5>
                                                    <span><i class="far fa-clock"></i>July 04, 2025, 10.30PM</span>
                                                </div>
                                            </div>
                                            <div class="comment-text">
                                                <p>There are many variations of passage available but the majority have
                                                    suffered alteration in some form by injected humour randomised words
                                                    undoubtable look even slightly believable. If you are going to use a
                                                    passage you need to be sure there isn't anything embarrassing hidden
                                                    in the middle of text. All the generators on the Internet tend to
                                                    repeat predefined chunks as necessary making this the first true
                                                    generator on the Internet.</p>
                                            </div>
                                            <div class="comment-action">
                                                <a href="#"><i class="far fa-reply"></i>Reply</a>
                                                <a href="#"><i class="far fa-thumbs-up"></i>2.5k</a>
                                                <a href="#"><i class="far fa-thumbs-down"></i>1.2k</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="comment-item">
                                        <div class="comment-img">
                                            <img src="assets/img/blog/com-3.jpg" alt="thumb">
                                        </div>
                                        <div class="comment-content">
                                            <div class="comment-author">
                                                <div class="author-info">
                                                    <h5>Mary R. Lujan</h5>
                                                    <span><i class="far fa-clock"></i>July 04, 2025, 10.30PM</span>
                                                </div>
                                            </div>
                                            <div class="comment-text">
                                                <p>There are many variations of passage available but the majority have
                                                    suffered alteration in some form by injected humour randomised words
                                                    undoubtable look even slightly believable. If you are going to use a
                                                    passage you need to be sure there isn't anything embarrassing hidden
                                                    in the middle of text. All the generators on the Internet tend to
                                                    repeat predefined chunks as necessary making this the first true
                                                    generator on the Internet.</p>
                                            </div>
                                            <div class="comment-action">
                                                <a href="#"><i class="far fa-reply"></i>Reply</a>
                                                <a href="#"><i class="far fa-thumbs-up"></i>2.5k</a>
                                                <a href="#"><i class="far fa-thumbs-down"></i>1.2k</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <a href="#" class="theme-btn"><span class="fas fa-rotate-left"></span>Load
                                        More</a>
                                </div>
                                <!-- comment form -->
                                <div class="comment-form">
                                    <h4>Leave A Comment</h4>
                                    <form action="#">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type="text" class="form-control"
                                                        placeholder="Your Name*">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input type="email" class="form-control"
                                                        placeholder="Your Email*">
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <textarea class="form-control" rows="5" placeholder="Your Comment*"></textarea>
                                                </div>
                                                <button type="submit" class="theme-btn">Post Comment <i
                                                        class="far fa-paper-plane"></i></button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pills-movieComment2" role="tabpanel"
                            aria-labelledby="movieComment-tab2" tabindex="0">
                            <div class="movie-comment-wrap">
                                <!-- review list -->
                                <div class="comment-list">
                                    <div class="comment-item">
                                        <div class="comment-img">
                                            <img src="assets/img/blog/com-1.jpg" alt="thumb">
                                        </div>
                                        <div class="comment-content">
                                            <div class="comment-author">
                                                <div class="author-info">
                                                    <h5>Kecia A. Parada</h5>
                                                    <span><i class="far fa-clock"></i>July 04, 2025, 10.30PM</span>
                                                </div>
                                                <div class="author-rating">
                                                    <i class="fas fa-star"></i>
                                                    <span>9.0</span>
                                                </div>
                                            </div>
                                            <div class="comment-text">
                                                <p>There are many variations of passage available but the majority have
                                                    suffered alteration in some form by injected humour randomised words
                                                    undoubtable look even slightly believable. If you are going to use a
                                                    passage you need to be sure there isn't anything embarrassing hidden
                                                    in the middle of text. All the generators on the Internet tend to
                                                    repeat predefined chunks as necessary making this the first true
                                                    generator on the Internet.</p>
                                            </div>
                                            <div class="comment-action">
                                                <a href="#"><i class="far fa-reply"></i>Reply</a>
                                                <a href="#"><i class="far fa-thumbs-up"></i>2.5k</a>
                                                <a href="#"><i class="far fa-thumbs-down"></i>1.2k</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="comment-item comment-reply">
                                        <div class="comment-img">
                                            <img src="assets/img/blog/com-2.jpg" alt="thumb">
                                        </div>
                                        <div class="comment-content">
                                            <div class="comment-author">
                                                <div class="author-info">
                                                    <h5>Thomas A. Lindsey</h5>
                                                    <span><i class="far fa-clock"></i>July 04, 2025, 10.30PM</span>
                                                </div>
                                                <div class="author-rating">
                                                    <i class="fas fa-star"></i>
                                                    <span>9.0</span>
                                                </div>
                                            </div>
                                            <div class="comment-text">
                                                <p>There are many variations of passage available but the majority have
                                                    suffered alteration in some form by injected humour randomised words
                                                    undoubtable look even slightly believable. If you are going to use a
                                                    passage you need to be sure there isn't anything embarrassing hidden
                                                    in the middle of text. All the generators on the Internet tend to
                                                    repeat predefined chunks as necessary making this the first true
                                                    generator on the Internet.</p>
                                            </div>
                                            <div class="comment-action">
                                                <a href="#"><i class="far fa-reply"></i>Reply</a>
                                                <a href="#"><i class="far fa-thumbs-up"></i>2.5k</a>
                                                <a href="#"><i class="far fa-thumbs-down"></i>1.2k</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="comment-item">
                                        <div class="comment-img">
                                            <img src="assets/img/blog/com-3.jpg" alt="thumb">
                                        </div>
                                        <div class="comment-content">
                                            <div class="comment-author">
                                                <div class="author-info">
                                                    <h5>Mary R. Lujan</h5>
                                                    <span><i class="far fa-clock"></i>July 04, 2025, 10.30PM</span>
                                                </div>
                                                <div class="author-rating">
                                                    <i class="fas fa-star"></i>
                                                    <span>9.0</span>
                                                </div>
                                            </div>
                                            <div class="comment-text">
                                                <p>There are many variations of passage available but the majority have
                                                    suffered alteration in some form by injected humour randomised words
                                                    undoubtable look even slightly believable. If you are going to use a
                                                    passage you need to be sure there isn't anything embarrassing hidden
                                                    in the middle of text. All the generators on the Internet tend to
                                                    repeat predefined chunks as necessary making this the first true
                                                    generator on the Internet.</p>
                                            </div>
                                            <div class="comment-action">
                                                <a href="#"><i class="far fa-reply"></i>Reply</a>
                                                <a href="#"><i class="far fa-thumbs-up"></i>2.5k</a>
                                                <a href="#"><i class="far fa-thumbs-down"></i>1.2k</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <a href="#" class="theme-btn"><span class="fas fa-rotate-left"></span>Load
                                        More</a>
                                </div>
                                <!-- review form -->
                                <div class="comment-form">
                                    <h4>Leave A Review</h4>
                                    <form action="#">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <select class="select">
                                                        <option value="#">Your Rating</option>
                                                        <option value="10">10</option>
                                                        <option value="09">09</option>
                                                        <option value="08">08</option>
                                                        <option value="07">07</option>
                                                        <option value="06">06</option>
                                                        <option value="05">05</option>
                                                        <option value="04">04</option>
                                                        <option value="03">03</option>
                                                        <option value="02">02</option>
                                                        <option value="01">01</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <input type="text" class="form-control"
                                                        placeholder="Your Name*">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <input type="email" class="form-control"
                                                        placeholder="Your Email*">
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <textarea class="form-control" rows="5" placeholder="Your Review*"></textarea>
                                                </div>
                                                <button type="submit" class="theme-btn">Post Review <i
                                                        class="far fa-paper-plane"></i></button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- movie single end -->


    <!-- suggestions -->
    <div class="movie-area pb-80">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="site-heading-inline">
                        <h2 class="site-title">You May Also Like</h2>
                        <a href="#" class="theme-btn">View All<i class="far fa-angles-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="row row-cols-xl-5">
                <div class="col-6 col-md-4 col-lg-3 col-xl">
                    <div class="movie-item">
                        <span class="movie-quality">HD</span>
                        <div class="movie-img">
                            <img src="assets/img/movie/06.jpg" alt="">
                            <a href="#" class="movie-play"><i class="icon-play-3"></i></a>
                        </div>
                        <div class="movie-content">
                            <h6 class="movie-title"><a href="#">Avatar 2</a></h6>
                            <div class="movie-info">
                                <span class="movie-time">2h 10min</span>
                                <div class="movie-genre">
                                    <a href="#">Action,</a>
                                    <a href="#">Fantasy</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-3 col-xl">
                    <div class="movie-item">
                        <span class="movie-quality">HD</span>
                        <div class="movie-img">
                            <img src="assets/img/movie/07.jpg" alt="">
                            <a href="#" class="movie-play"><i class="icon-play-3"></i></a>
                        </div>
                        <div class="movie-content">
                            <h6 class="movie-title"><a href="#">Mission: Impossible - Dead Reckoning Part
                                    One</a></h6>
                            <div class="movie-info">
                                <span class="movie-time">2h 10min</span>
                                <div class="movie-genre">
                                    <a href="#">Action,</a>
                                    <a href="#">Fantasy</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-3 col-xl">
                    <div class="movie-item">
                        <span class="movie-episode">EPS<small>10</small></span>
                        <span class="movie-quality">HD</span>
                        <div class="movie-img">
                            <img src="assets/img/movie/s1.jpg" alt="">
                            <a href="#" class="movie-play"><i class="icon-play-3"></i></a>
                        </div>
                        <div class="movie-content">
                            <h6 class="movie-title"><a href="#">Loki</a></h6>
                            <div class="movie-info">
                                <span class="movie-season">Season 02</span>
                                <div class="movie-genre">
                                    <a href="#">Action,</a>
                                    <a href="#">Fantasy</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-3 col-xl">
                    <div class="movie-item">
                        <span class="movie-quality">CAM</span>
                        <div class="movie-img">
                            <img src="assets/img/movie/10.jpg" alt="">
                            <a href="#" class="movie-play"><i class="icon-play-3"></i></a>
                        </div>
                        <div class="movie-content">
                            <h6 class="movie-title"><a href="#">Blue Beetle</a></h6>
                            <div class="movie-info">
                                <span class="movie-time">2h 10min</span>
                                <div class="movie-genre">
                                    <a href="#">Action,</a>
                                    <a href="#">Fantasy</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-3 col-xl">
                    <div class="movie-item">
                        <span class="movie-episode">EPS<small>10</small></span>
                        <span class="movie-quality">HD</span>
                        <div class="movie-img">
                            <img src="assets/img/movie/s3.jpg" alt="">
                            <a href="#" class="movie-play"><i class="icon-play-3"></i></a>
                        </div>
                        <div class="movie-content">
                            <h6 class="movie-title"><a href="#">Star Trek: Picard</a></h6>
                            <div class="movie-info">
                                <span class="movie-season">Season 03</span>
                                <div class="movie-genre">
                                    <a href="#">Action,</a>
                                    <a href="#">Sci-Fi</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- suggestions end -->

</main>
