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
        padding: 0;
        margin: 0;
    }

    .container {
        max-width: 100%;
        padding: 0 15px;
    }

    .search-wrapper {
        position: relative;
        margin: 20px 0;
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
        width: 100%;
    }

    ::placeholder {
        color: #ccc !important;
        opacity: 1;
    }

    .section-title {
        font-size: 1.5rem;
        font-weight: 600;
        margin: 20px 0 15px 0;
        text-align: left;
    }

    .profile-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        margin-top: 15px;
    }

    .profile-card {
        background-color: #161b22;
        padding: 12px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        transition: background 0.2s ease;
    }

    .profile-card:hover {
        background-color: #1f2a36;
    }

    .profile-image {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #e91e63;
        margin-right: 12px;
    }

    .profile-info {
        flex: 1;
    }

    .profile-name {
        font-size: 0.95rem;
        font-weight: 500;
        margin-bottom: 5px;
        text-align: left;
    }

    .badge-custom {
        background-color: #8e205e;
        color: white;
        margin-right: 5px;
        font-size: 0.65rem;
        padding: 3px 6px;
        border-radius: 4px;
        display: inline-block;
        margin-bottom: 2px;
    }

    .time-text {
        color: #b3b3b3;
        font-size: 0.75rem;
        margin-top: 3px;
        text-align: left;
    }

    .logo-container {
        padding: 20px 0 15px 0;
        text-align: center;
    }

    .logo-container img {
        max-width: 100%;
        height: auto;
        max-height: 80px; /* Default size for mobile */
        width: auto;
    }

    /* Tablet and larger screens */
    @media (min-width: 768px) {
        .profile-grid {
            gap: 15px;
        }
        
        .profile-card {
            padding: 15px;
        }
        
        .profile-image {
            width: 60px;
            height: 60px;
        }
        
        .profile-name {
            font-size: 1rem;
        }
        
        .badge-custom {
            font-size: 0.75rem;
        }
        
        .time-text {
            font-size: 0.85rem;
        }
        
        .logo-container img {
            max-height: 100px; /* Larger logo for tablets */
        }
    }

    /* Desktop screens */
    @media (min-width: 992px) {
        .logo-container img {
            max-height: 120px; /* Even larger logo for desktop */
        }
        
        .container {
            max-width: 992px;
            margin: 0 auto;
        }
    }
</style>
</head>

<body class="bg-black">
    <div class="container">
        <!-- Logo -->
        <!-- Logo with responsive sizing -->
    <div class="logo-container">
        <img src="assets/img/custom/logo-2.png" alt="Logo" class="responsive-logo" />
    </div>

        <!-- Search Input with Icon -->
        <div class="search-wrapper">
            <i class="fas fa-search"></i>
            <input type="text" class="form-control" placeholder="Suche nach Name, Plattform oder Kategorie" />
        </div>

        <!-- Section Title -->
        <h3 class="section-title">Our Fokuss</h3>

        <!-- Profile Grid -->
        <div class="profile-grid m-2">
            <!-- Profile Card 1 -->
            @foreach($personFolders as $folder)
            <a href="{{ route('frontend.folder-person-content', ['name' => $folder->name, 'id' => $folder->id]) }}"
                                class="text-decoration-none text-white d-block h-100">
                <div class="profile-card">
                    <img src="{{ $folder->image ? asset('storage/' . $folder->image) : asset('assets/img/default-folder.png') }}"
                        class="profile-image" alt="{{ $folder->name }}">
                    <div class="profile-info">
                        <h5 class="profile-name">{{ $folder->name }}</h5>
                        <div>
                            <span class="badge-custom">USA</span>
                            <span class="badge-custom">Model</span>
                        </div>
                        <div class="time-text">Vor 10 Minuten</div>
                    </div>
                </div>
            </a>
            @endforeach

        </div>
        <!-- Add more profile cards as needed -->
    </div>
</body>
</html>