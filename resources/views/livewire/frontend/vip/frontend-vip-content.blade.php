<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>WorldSkandi VIP Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
    <style>
       
        body {
            background-color: #000;
            color: white;
            font-family: "Segoe UI", sans-serif;
        }

        .folder-name {
            position: relative;
            z-index: 2;
            margin-top: 100%;
            font-size: 18px;
            font-weight: 250;
            text-align: center;
        }

        @media (min-width: 768px) {
            .bonus-btn {
                width: 100%;
            }
        }

        .search-wrapper {
            position: relative;
        }

        .search-wrapper .fa-search {
            position: absolute;
            top: 50%;
            left: 1rem;
            transform: translateY(-50%);
            color: #fff;
            pointer-events: none;
            font-size: 1rem;
        }

        .search-wrapper input {
            padding-left: 2.5rem !important;
            background-color: #111;
            color: #fff;
            border: none;
            border-radius: 0.5rem;
            font-size: 0.95rem;
            height: 48px;
        }

        ::placeholder {
            color: #ccc !important;

            opacity: 1;
        }

        :-ms-input-placeholder {
            color: #ccc !important;
        }

        ::-ms-input-placeholder {
            color: #ccc !important;
        }

        @media (min-width: 992px) {
            .folder-card {
                width: 80%;
            }
        }

        .profile-card {
            background-color: #161b22;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 15px;
            display: flex;
        }

        .profile-image {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #e91e63;
            margin-right: 15px;
        }

        .badge-custom {
            background-color: #8e205e;
            color: white;
            margin-right: 5px;
            font-size: 0.75rem;
        }

        .time-text {
            color: #b3b3b3;
            font-size: 0.85rem;
            margin-top: 5px;
        }
    </style>
</head>

<body class="bg-black">
    <div class="container text-center py-2">
        <!-- Logo -->
        <img src="assets/img/custom/logo-2.png" alt="Logo" class="img-fluid" />
        <!-- Heading -->
        <h2 class="fw-bold mb-3 m-0 p-0">{{ __('Welcome back') }}, {{ Auth::user()->name ?? '' }}</h2>
        <!-- Card Grid -->
        <div class="container">
            <div class="row g-2 justify-content-center">
                <div class="col-6 col-md-4">
                    <div
                        style="background: linear-gradient(to bottom, #290b1b, #000); border: 2px solid #f9006e; border-radius: 12px; padding: 18px 10px; text-align: center; color: white;">
                        <div style="font-size: 28px; margin-bottom: 6px;">🔥</div>
                        <p style="font-size: 14px; font-weight: 600; margin: 0;">Daily Leaks</p>
                    </div>
                </div>
                <div class="col-6 col-md-4">
                    <div
                        style="background: linear-gradient(to bottom, #290b1b, #000); border: 2px solid #f9006e; border-radius: 12px; padding: 18px 10px; text-align: center; color: white;">
                        <div style="font-size: 28px; margin-bottom: 6px;">❤️</div>
                        <p style="font-size: 14px; font-weight: 600; margin: 0;">{{ __('Favorites') }}</p>
                    </div>
                </div>
                @php
                    $isPremium = Auth::check() && Auth::user()->vip_plan === 'premium';
                @endphp
                <div class="col-md-8">
                    @if($isPremium)
                        <a href="{{ route('frontend.bonus') }}" style="text-decoration: none; display: block;">
                            <div
                                style="background: linear-gradient(to bottom, #290b1b, #000); border: 2px solid #f9006e; border-radius: 12px; padding: 18px 10px; text-align: center; color: white;">
                                <div style="font-size: 28px; margin-bottom: 6px;">🎁</div>
                                <p style="font-size: 14px; font-weight: 600; margin: 0;">Bonusbereich</p>
                            </div>
                        </a>
                    @else
                        <div style="cursor: pointer; background: linear-gradient(to bottom, #290b1b, #000); border: 2px solid #f9006e; border-radius: 12px; padding: 18px 10px; text-align: center; color: white;"
                            data-bs-toggle="modal" data-bs-target="#vipModal">
                            <div style="font-size: 28px; margin-bottom: 6px;">🎁</div>
                            <p style="font-size: 14px; font-weight: 600; margin: 0;">Bonusbereich</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Search Input with Icon -->
        <div class="search-wrapper my-3">
            <i class="fas fa-search"></i>
            <input type="text" class="form-control" placeholder="Suche nach Name, Plattform oder Kategorie" />
        </div>
        <!-- Folder Cards -->
        <style>
            .profile-card {
                background-color: #161b22;
                padding: 15px;
                border-radius: 10px;
                display: flex;
                align-items: center;
                transition: background 0.2s ease;
            }

            .profile-card:hover {
                background-color: #1f2a36;
            }

            .profile-image {
                width: 60px;
                height: 60px;
                border-radius: 50%;
                object-fit: cover;
                border: 2px solid #e91e63;
                margin-right: 15px;
            }

            .badge-custom {
                background-color: #8e205e;
                color: white;
                margin-right: 5px;
                font-size: 0.75rem;
            }

            .time-text {
                color: #b3b3b3;
                font-size: 0.85rem;
                margin-top: 5px;
            }
        </style>

        <div class="container py-4">
            <h4 class="text-white fw-bold mb-4 text-start">VIP</h4>
            <div class="row g-3">

                <!-- Folders -->
                <div class="col-6">
                    <a href="{{ route('frontend.person-folders') }}" class="text-decoration-none d-block h-100">
                        <div class="d-flex align-items-center justify-content-center gap-2 p-3 rounded-3 shadow-sm h-100 w-100"
                            style="background-color: #1c1c1c;">
                            <span style="font-size: 22px;">📁</span>
                            <span class="text-white fw-semibold">Folders</span>
                        </div>
                    </a>
                </div>

                <!-- Most Watched -->
                <div class="col-6">
                    <a href="{{ route('frontend.most-watched') }}" class="text-decoration-none d-block h-100">
                        <div class="d-flex align-items-center justify-content-center gap-2 p-3 rounded-3 shadow-sm h-100 w-100"
                            style="background-color: #1c1c1c;">
                            <span style="font-size: 22px;">🔥</span>
                            <span class="text-white fw-semibold">Most Watched</span>
                        </div>
                    </a>
                </div>

                <!-- Amateur -->
                <div class="col-6">
                    <a href="{{ route('frontend.amateur') }}" class="text-decoration-none d-block h-100">
                        <div class="d-flex align-items-center justify-content-center gap-2 p-3 rounded-3 shadow-sm h-100 w-100"
                            style="background-color: #1c1c1c;">
                            <span style="font-size: 22px;">💋</span>
                            <span class="text-white fw-semibold">Amateur</span>
                        </div>
                    </a>
                </div>

                <!-- Telegram Stars -->
                <div class="col-6">
                    <a href="" class="text-decoration-none d-block h-100">
                        <div class="d-flex align-items-center justify-content-center gap-2 p-3 rounded-3 shadow-sm h-100 w-100"
                            style="background-color: #1c1c1c;">
                            <span style="font-size: 22px;">📱</span>
                            <span class="text-white fw-semibold">Telegram Stars</span>
                        </div>
                    </a>
                </div>

            </div>
        </div>

        <!-- Footer -->
        <!-- bouns Modal / onl;y package 2 can access -->
        <div class="modal fade" id="vipModal" tabindex="-1" aria-labelledby="vipModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="
                        background-color: #0f0f0f;
                        border: 2px solid #d4a73f;
                        border-radius: 16px;
                        padding: 24px;
                        text-align: center;
                        color: #fff;
                        max-width: 400px;
                        margin: auto;
                    ">
                    <div style="font-size: 2.5rem; margin-bottom: 10px;">🔐</div>

                    <p style="font-size: 16px; line-height: 1.6; color: #ddd;">
                        This area is only available from <strong>Package 2</strong> onwards! <br>
                        Includes exclusive Snapchat videos and the best Telegram leaks from Worldskandi.
                    </p>

                    <div class="d-grid gap-2 mt-4">
                        <a href="{{ url('/#plans') }}" class="btn btn-sm" style="
                            background-color: #d4a73f;
                            color: #000;
                            font-weight: bold;
                            padding: 10px;
                            border-radius: 8px;
                            text-decoration: none;
                        ">
                            Upgrade to Package 2
                        </a>
                        <button type="button" class="btn btn-sm" data-bs-dismiss="modal" style="
                                background-color: transparent;
                                border: 1px solid #999;
                                color: #ccc;
                                font-weight: 500;
                                padding: 10px;
                                border-radius: 8px;
                            ">
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</body>

</html>