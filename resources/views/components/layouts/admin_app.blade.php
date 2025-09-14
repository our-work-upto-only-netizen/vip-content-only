<!doctype html>
<html class="no-js is_dark" lang="zxx">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Video - Admin Dashboard</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/custom/logo.png') }}">

    <style>
        :root {
            --dark-bg: #0c1427;
            --card-bg: #1a2238;
            --sidebar-bg: #141b2d;
            --accent-color: #fdaf30;
            --text-primary: #e2e8f0;
            --text-secondary: #94a3b8;
            --border-color: #2d3748;
            --hover-bg: #22304a;
        }

        body {
            background-color: var(--dark-bg);
            color: var(--text-primary);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        .sidebar {
            background-color: var(--sidebar-bg);
            height: 100vh;
            padding: 0;
            position: fixed;
            width: 250px;
            z-index: 1000;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease;
        }

        .sidebar .logo {
            padding: 20px;
            border-bottom: 1px solid var(--border-color);
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--accent-color);
            display: flex;
            align-items: center;
        }

        .sidebar .nav-link {
            color: var(--text-secondary);
            padding: 12px 20px;
            margin: 5px 15px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: var(--hover-bg);
            color: white;
        }

        .sidebar .nav-link i {
            width: 24px;
            text-align: center;
            margin-right: 12px;
        }

        /* Logout button styling */
        .sidebar .logout-container {
            margin-top: auto;
            border-top: 1px solid var(--border-color);
            padding: 15px 0;
        }

        .sidebar .logout-btn {
            background: transparent;
            border: none;
            width: 100%;
            text-align: left;
            color: var(--text-secondary);
            padding: 12px 35px;
            margin: 0;
            border-radius: 0;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }

        .sidebar .logout-btn:hover {
            background-color: var(--hover-bg);
            color: white;
            cursor: pointer;
        }

        .sidebar .logout-btn i {
            width: 24px;
            text-align: center;
            margin-right: 12px;
        }

        /* Main Content */
        .main-content {
            margin-left: 250px;
            padding: 20px;
            width: calc(100% - 250px);
            box-sizing: border-box;
            transition: margin 0.3s ease;
        }

        /* Topbar */
        .topbar {
            background-color: var(--card-bg);
            padding: 15px 25px;
            border-radius: 8px;
            /* margin-bottom: 25px; */
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .notification-badge {
            position: relative;
            font-size: 1.2rem;
        }

        .notification-badge::after {
            content: '';
            position: absolute;
            top: -3px;
            right: -3px;
            width: 10px;
            height: 10px;
            background-color: var(--accent-color);
            border-radius: 50%;
            border: 2px solid var(--card-bg);
        }

        /* Cards */
        .card {
            background-color: var(--card-bg);
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card-title {
            color: var(--text-primary);
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        /* Badges */
        .paid-badge {
            background-color: #10b981;
            color: white;
            border-radius: 4px;
            padding: 4px 10px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
        }

        .pending-badge {
            background-color: #f59e0b;
            color: white;
            border-radius: 4px;
            padding: 4px 10px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
        }

        .failed-badge {
            background-color: #ef4444;
            color: white;
            border-radius: 4px;
            padding: 4px 10px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
        }

        .refunded-badge {
            background-color: #8b5cf6;
            color: white;
            border-radius: 4px;
            padding: 4px 10px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
        }

        /* Action buttons */
        .btn-action {
            padding: 5px 10px;
            margin: 0 2px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-view {
            background-color: #0d6efd;
            color: white;
        }

        .btn-view:hover {
            background-color: #0b5ed7;
        }

        .btn-refund {
            background-color: #8b5cf6;
            color: white;
        }

        .btn-refund:hover {
            background-color: #7c3aed;
        }

        .btn-delete {
            background-color: #dc3545;
            color: white;
        }

        .btn-delete:hover {
            background-color: #bb2d3b;
        }

        /* Pagination */
        .pagination-container {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }

        .page-link {
            background-color: var(--sidebar-bg);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
        }

        .page-link:hover {
            background-color: var(--sidebar-bg);
            color: var(--accent-color);
        }

        .page-item.active .page-link {
            background-color: var(--sidebar-bg);
            border-color: var(--accent-color);
            color: var(--text-primary);
        }

        /* Page header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .export-btn {
            background-color: var(--accent-color);
            color: var(--dark-bg);
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            font-weight: 600;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .export-btn:hover {
            background-color: #e69c1f;
            transform: translateY(-2px);
        }

        /* Mobile Toggle Button */
        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            color: var(--text-primary);
            font-size: 1.5rem;
            cursor: pointer;
            margin-right: 15px;
        }

        .topbar-left {
            display: flex;
            align-items: center;
        }

        /* Stats cards */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-card {
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .stat-card i {
            font-size: 1.8rem;
            color: var(--accent-color);
            margin-bottom: 15px;
        }

        .stat-card h3 {
            font-weight: 700;
            margin: 10px 0;
            color: var(--text-primary);
        }

        .stat-card p {
            color: var(--text-secondary);
            margin: 0;
            font-size: 0.9rem;
        }

        /* Responsive adjustments */
        @media (max-width: 992px) {
            .main-content {
                padding: 15px;
            }

            .topbar {
                padding: 12px 20px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                width: 100%;
            }

            .mobile-toggle {
                display: block;
            }

            .topbar h3 {
                font-size: 1.2rem;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .page-header-actions {
                margin-top: 15px;
                width: 100%;
                display: flex;
                justify-content: space-between;
            }
        }

        @media (max-width: 576px) {
            .main-content {
                padding: 10px;
            }

            .topbar {
                flex-direction: column;
                align-items: flex-start;
                padding: 15px;
            }

            .topbar .topbar-left {
                width: 100%;
                justify-content: space-between;
                margin-bottom: 10px;
            }

            .topbar h3 {
                margin-bottom: 0;
            }

            .mobile-toggle {
                margin-right: 0;
            }

            .page-header-actions {
                flex-direction: column;
                gap: 10px;
            }
        }

        /* Overlay for mobile */
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 999;
            display: none;
        }

        .sidebar-overlay.active {
            display: block;
        }
    </style>

    @stack('styles')
    @livewireStyles
</head>

<body>
    <!-- Mobile overlay for closing sidebar -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="sidebar" id="sidebar">
                <a href="{{ route('frontend.home') }}" class="logo text-decoration-none">
                    <i class="fas fa-video me-2"></i><span>Video</span>
                </a>

                <nav class="nav flex-column mt-4">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                        href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
                    </a>

                    <a class="nav-link {{ request()->routeIs('admin.videos') ? 'active' : '' }}"
                        href="{{ route('admin.videos') }}">
                        <i class="fas fa-video"></i> <span>Videos</span>
                    </a>

                    {{-- <a class="nav-link" href="#">
                        <i class="fas fa-heart"></i> <span>Memberships</span>
                    </a> --}}

                    <a class="nav-link" href="{{ route('admin.person-folders.manager') }}">
                        <i class="fas fa-users"></i> <span>Person Folders</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.users') ? 'active' : '' }}"
                        href="{{ route('admin.users') }}">
                        <i class="fas fa-users"></i> <span>Users</span>
                    </a>

                    <a class="nav-link" href="{{ route('admin.categories.manager') }}">
                        <i class="fas fa-folder"></i> <span>Category</span>
                    </a> 

                    <a class="nav-link {{ request()->routeIs('admin.payments') ? 'active' : '' }}"
                        href="{{ route('admin.payments') }}">
                        <i class="fas fa-dollar-sign"></i> <span>Payments</span>
                    </a>

                    <a class="nav-link {{ request()->routeIs('admin.analytics') ? 'active' : '' }}"
                        href="{{ route('admin.analytics') }}">
                        <i class="fas fa-chart-line"></i> <span>Analytics</span>
                    </a>

                    <a class="nav-link {{ request()->routeIs('admin.tickets') ? 'active' : '' }}"
                        href="{{ route('admin.tickets') }}">
                        <i class="fas fa-ticket-alt"></i> <span>Tickets</span>
                    </a>


                    <a class="nav-link" href="{{ route('admin.setting') }}">
                        <i class="fas fa-cog"></i> <span>Settings</span>
                    </a>
                </nav>

                <!-- Logout button at bottom of sidebar -->
                <div class="logout-container">
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="logout-btn" id="logoutBtn">
                            <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
                        </button>
                    </form>
                </div>

            </div>
            <!-- Main Content -->
            <div class="main-content" id="mainContent">
                <!-- Topbar -->
                <!-- Topbar -->
                <div class="topbar py-2 px-3 border-bottom bg-dark mb-4">
                    <div class="container-fluid">
                        <div class="d-flex justify-content-between align-items-center">

                            <!-- Left side: Title (hidden on small) and Hamburger (only on small) -->
                            <div class="d-flex align-items-center">
                                <!-- Hamburger for small screens -->
                                <button class="btn d-md-none text-white me-2 p-0" id="mobileToggle">
                                    <i class="fas fa-bars fs-4"></i>
                                </button>

                                <!-- Title (only show on md and up) -->
                                <h3 class="text-white mb-0 d-none d-md-block">{{ __('Admin Dashboard') }}</h3>
                            </div>

                            <!-- Right side: Notification and Profile -->
                            <div class="d-flex align-items-center gap-3">
                                <!-- Notification -->
                                <a href="#" class="text-warning fs-5">
                                    <i class="fas fa-bell"></i>
                                </a>

                                <!-- Profile Dropdown -->
                                <div class="dropdown">
                                    <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle"
                                        id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                        {{-- <img
                                            src="https://ui-avatars.com/api/?name=Admin&background=fdaf30&color=fff"
                                            class="rounded-circle" width="40" alt="Admin"> --}}


                                        <div class="col-md-12 mb-3 text-center">
                                            @if(Auth::user() && Auth::user()->image)
                                                <img src="{{ asset('storage/' . Auth::user()->image) }}" alt="Profile"
                                                    class="rounded-circle"
                                                    style="width:40px; height:40px; border-radius:50%; object-fit:cover; border:2px solid #555;">
                                            @else
                                                <img src="https://ui-avatars.com/api/?name=Admin&background=fdaf30&color=fff"
                                                    alt="Profile"
                                                    style="width:120px; height:120px; border-radius:50%; object-fit:cover; border:2px solid #555;">
                                            @endif
                                        </div>

                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('admin.setting') }}">
                                                {{ __('Profile') }}
                                            </a>
                                        </li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li>
                                            <form method="POST" action="{{ route('admin.logout') }}">
                                                @csrf
                                                <button type="submit" class="dropdown-item text-danger">
                                                    {{ __('Logout') }}
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                {{ $slot }}
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Mobile sidebar toggle
        document.addEventListener('DOMContentLoaded', function () {
            const mobileToggle = document.getElementById('mobileToggle');
            const sidebar = document.getElementById('sidebar');
            const sidebarOverlay = document.getElementById('sidebarOverlay');
            const mainContent = document.getElementById('mainContent');

            if (mobileToggle) {
                mobileToggle.addEventListener('click', function () {
                    sidebar.classList.toggle('active');
                    sidebarOverlay.classList.toggle('active');
                });
            }

            if (sidebarOverlay) {
                sidebarOverlay.addEventListener('click', function () {
                    sidebar.classList.remove('active');
                    sidebarOverlay.classList.remove('active');
                });
            }
        });
    </script>

    @stack('scripts')
    @livewireScripts
</body>

</html>