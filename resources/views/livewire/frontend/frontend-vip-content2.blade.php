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
            color: #f0e7df;
        }

        .section-btn {
            background-color: #1a1a1a;
            border: none;
            color: #fff;
        }

        .section-btn:hover {
            background-color: #292929;
        }

        .rounded-card {
            border-radius: 12px;
            overflow: hidden;
            background-color: #1a1a1a;
        }

        video {
            width: 100%;
            border-radius: 12px;
        }
    </style>
</head>

<body class="bg-black">
    <div class="container text-center py-2">


        <!-- Logo -->
        <img src="assets/img/custom/logo-2.png" alt="Logo" class="img-fluid" />
        <!-- Heading -->
        <h2 class="fw-bold m-0 p-0">Willkommen zurück, username</h2>
        <p class="">Deine private Fantasiewelt wartet.</p>
        <style>
            .custom-btn {
                height: 140px;
                border: 2px solid #ffffff33;
                border-radius: 12px;
                background-color: #000;
                color: white;
                display: flex;
                justify-content: center;
                align-items: center;
                font-size: 1.2rem;
                font-weight: 500;
                width: 100%;
            }

            @media (max-width: 576px) {
                .custom-btn {
                    height: 100px;
                    font-size: 1rem;
                    padding: 0.75rem;
                }
            }
        </style>

        <div class="row g-3 my-4 row-cols-2 row-cols-md-3 row-cols-lg-4">
            <div class="col">
                <button class="btn custom-btn">Daily Leaks</button>
            </div>
            <div class="col">
                <button class="btn custom-btn">Only Premium Girls</button>
            </div>
            <div class="col">
                <button class="btn custom-btn">Sortiert nach Plattform</button>
            </div>
            <div class="col">
                <button class="btn custom-btn">Sammlungen / Archive</button>
            </div>
        </div>

     <style>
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
        color: #ccc !important; /* ✅ Light gray text */
        opacity: 1;
    }

    :-ms-input-placeholder {
        color: #ccc !important;
    }

    ::-ms-input-placeholder {
        color: #ccc !important;
    }
</style>


<!-- Search Input with Icon -->
<div class="search-wrapper mb-4">
    <i class="fas fa-search"></i>
    <input type="text" class="form-control"
           placeholder="Suche nach Name, Plattform oder Kategorie" />
</div>

        <!-- Recommended Section -->
        <style>
            .rounded-card img {
                width: 100%;
                border-radius: 12px;
                object-fit: cover;
                filter: blur(4px);
            }

            .rounded-card p {
                color: #fff;
                margin-top: 8px;
                font-size: 0.95rem;
            }
        </style>

        <!-- Recommended Section -->
        <h5 class="text-start text-white">Empfohlen für dich</h5>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3 mb-4">
            <div class="col">
                <div class="rounded-card">
                    <img src="{{ asset('assets/img/movie/1.jpg') }}" alt="Only Premium Girls">
                    <p>Only Premium Girls</p>
                </div>
            </div>
            <div class="col">
                <div class="rounded-card">
                    <img src="{{ asset('assets/img/movie/2.jpg') }}" alt="Sortiert nach Plattform">
                    <p>Sortiert nach Plattform</p>
                </div>
            </div>
            <div class="col">
                <div class="rounded-card">
                    <img src="{{ asset('assets/img/movie/3.jpg') }}" alt="Audio-Erotik / Dirty Talks">
                    <p>Audio-Erotik / Dirty Talks</p>
                </div>
            </div>
        </div>

        <!-- Favorites Section -->
        <h5 class="text-start text-white">Favoriten</h5>
        <div class="row row-cols-1 row-cols-md-3 g-3">
            <div class="col">
                <div class="rounded-card">
                    <img src="{{ asset('assets/img/movie/4.jpg') }}" alt="Favorit 1">
                    <p>Favorit 1</p>
                </div>
            </div>
            <div class="col">
                <div class="rounded-card">
                    <img src="{{ asset('assets/img/movie/7.jpg') }}" alt="Favorit 2">
                    <p>Favorit 2</p>
                </div>
            </div>
            <div class="col">
                <div class="rounded-card">
                    <img src="{{ asset('assets/img/movie/8.jpg') }}" alt="Favorit 3">
                    <p>Favorit 3</p>
                </div>
            </div>
        </div>


    </div>
</body>

</html>