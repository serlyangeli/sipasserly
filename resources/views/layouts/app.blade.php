<!DOCTYPE html>
<html lang="id" data-bs-theme="{{ session('theme', 'light') }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>SIPAS - @yield('title')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #ADB5B3; /* Abu-abu kehijauan soft */
            --secondary-color: #9AA3A0; /* Lebih gelap dari #ADB5B3 */
            --success-color: #BEC5C2; /* Lebih terang dari #ADB5B3 */
            --accent-color: #CFD5D2; /* Jauh lebih terang */
            --light-bg: #f8f9fa;
            --dark-bg: #3D4442; /* Hijau keabu-abuan gelap */
            --light-text: #f8f9fa;
            --dark-text: #2C312F; /* Sangat gelap untuk kontras */
        }
        
        body {
            transition: background-color 0.3s, color 0.3s;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        [data-bs-theme="dark"] {
            background-color: var(--dark-bg);
            color: var(--light-text);
        }
        
        [data-bs-theme="dark"] .card {
            background-color: #4D5552;
            border-color: #6E7A76;
        }
        
        [data-bs-theme="dark"] .table {
            --bs-table-bg: #4D5552;
            --bs-table-striped-bg: #555D5A;
            --bs-table-hover-bg: #65706C;
            color: var(--light-text);
        }
        
        [data-bs-theme="dark"] .dropdown-menu {
            background-color: #4D5552;
            border-color: #6E7A76;
        }
        
        [data-bs-theme="dark"] .dropdown-item {
            color: var(--light-text);
        }
        
        [data-bs-theme="dark"] .dropdown-item:hover {
            background-color: #65706C;
        }
        
        /* Admin Sidebar - Desktop */
        .admin-sidebar {
            min-height: calc(100vh - 76px);
            background: linear-gradient(180deg, var(--primary-color), var(--secondary-color));
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        /* Mobile Sidebar */
        .mobile-sidebar {
            position: fixed;
            top: 0;
            left: -280px;
            width: 280px;
            height: 100vh;
            background: linear-gradient(180deg, var(--primary-color), var(--secondary-color));
            z-index: 1050;
            transition: left 0.3s ease;
            box-shadow: 2px 0 10px rgba(0,0,0,0.3);
            overflow-y: auto;
        }
        
        .mobile-sidebar.show {
            left: 0;
        }
        
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 1040;
        }
        
        .sidebar-overlay.show {
            display: block;
        }
        
        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid rgba(0,0,0,0.1);
        }
        
        .sidebar-close {
            position: absolute;
            top: 10px;
            right: 10px;
            background: none;
            border: none;
            font-size: 24px;
            color: var(--dark-text);
            cursor: pointer;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }
        
        .sidebar-close:hover {
            background-color: rgba(0,0,0,0.1);
        }
        
        .admin-sidebar .nav-link,
        .mobile-sidebar .nav-link {
            color: var(--dark-text);
            padding: 0.75rem 1rem;
            margin: 0.25rem 0;
            border-radius: 0.5rem;
            transition: all 0.3s;
            font-weight: 500;
            white-space: nowrap;
        }
        
        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active,
        .mobile-sidebar .nav-link:hover,
        .mobile-sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.5);
            transform: translateX(5px);
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            color: var(--dark-text);
        }
        
        .admin-sidebar .nav-link i,
        .mobile-sidebar .nav-link i {
            margin-right: 10px;
            font-size: 1.1rem;
            width: 24px;
            text-align: center;
        }
        
        .sidebar-footer {
            margin-top: auto;
            padding: 20px;
            border-top: 1px solid rgba(0,0,0,0.1);
        }
        
        /* Mobile Menu Toggle Button */
        .mobile-menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            color: var(--dark-text);
            margin-right: 15px;
            padding: 8px;
            border-radius: 8px;
            cursor: pointer;
        }
        
        .mobile-menu-toggle:hover {
            background-color: rgba(0,0,0,0.1);
        }
        
        .stat-card {
            border-radius: 15px;
            border: none;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            border-left: 4px solid var(--primary-color);
            height: 100%;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(173, 181, 179, 0.3);
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            transition: all 0.3s;
            color: var(--dark-text);
        }
        
        .btn-primary:hover {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(173, 181, 179, 0.4);
            color: var(--dark-text);
        }
        
        .btn-outline-primary {
            color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-outline-primary:hover {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: var(--dark-text);
        }
        
        .badge {
            padding: 0.5em 0.8em;
            font-weight: 500;
        }
        
        .badge-pending { 
            background-color: #ffb74d; 
            color: #000; 
        }
        
        .badge-processing { 
            background-color: #4fc3f7; 
            color: #000;
        }
        
        .badge-completed { 
            background-color: #66bb6a; 
            color: #fff;
        }
        
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
            letter-spacing: 1px;
            color: var(--dark-text) !important;
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: var(--dark-text);
            font-weight: 600;
        }
        
        .table thead th {
            background-color: var(--accent-color);
            color: var(--dark-text);
            border-bottom: 2px solid var(--primary-color);
        }
        
        /* Table responsive with horizontal scroll */
        .table-responsive {
            border-radius: 8px;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            margin-bottom: 1rem;
        }
        
        /* Touch-friendly targets */
        .btn, 
        .nav-link, 
        .dropdown-item,
        .sidebar-close,
        .mobile-menu-toggle {
            min-height: 44px;
            min-width: 44px;
        }
        
        /* Content padding for mobile */
        .content-wrapper {
            padding: 1rem;
        }
        
        @media (max-width: 576px) {
            .content-wrapper {
                padding: 0.75rem;
            }
        }
        
        @media (max-width: 768px) {
            /* Hide desktop sidebar on mobile */
            .admin-sidebar {
                display: none;
            }
            
            /* Show mobile menu toggle */
            .mobile-menu-toggle {
                display: inline-block;
            }
            
            /* Adjust main content for mobile */
            .col-lg-10 {
                padding: 0 !important;
            }
            
            /* Card adjustments for mobile */
            .card-body {
                padding: 1rem;
            }
            
            /* Make stat cards stack nicely */
            .row > [class*="col-"] {
                margin-bottom: 1rem;
            }
        }
        
        @media (min-width: 769px) and (max-width: 992px) {
            /* Tablet adjustments */
            .admin-sidebar .nav-link {
                padding: 0.75rem 0.5rem;
                font-size: 0.9rem;
            }
            
            .admin-sidebar .nav-link i {
                margin-right: 5px;
            }
        }
        
        /* Loading states */
        .loading {
            opacity: 0.6;
            pointer-events: none;
        }
        
        /* Smooth scrolling for mobile */
        * {
            -webkit-overflow-scrolling: touch;
        }
        
        a {
            color: var(--primary-color);
            transition: color 0.3s;
            text-decoration: none;
        }
        
        a:hover {
            color: var(--secondary-color);
        }
        
        .text-primary {
            color: var(--primary-color) !important;
        }
        
        .bg-primary {
            background-color: var(--primary-color) !important;
        }
        
        .border-primary {
            border-color: var(--primary-color) !important;
        }
        
        .navbar-dark .navbar-nav .nav-link {
            color: var(--dark-text);
        }
        
        .navbar-dark .navbar-nav .nav-link:hover {
            color: #000;
        }
        
        .navbar-dark .navbar-toggler-icon {
            filter: invert(0.3);
        }
        
        .dropdown-item {
            color: var(--dark-text);
        }
        
        .dropdown-item:hover {
            background-color: var(--accent-color);
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: linear-gradient(90deg, var(--primary-color), var(--secondary-color)); box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div class="container-fluid">
            @auth
                @if(auth()->user()->isAdmin())
                    <!-- Mobile Menu Toggle Button -->
                    <button class="mobile-menu-toggle" id="mobileMenuToggle" type="button">
                        <i class="bi bi-list"></i>
                    </button>
                @endif
            @endauth

            <a class="navbar-brand" href="{{ auth()->check() ? (auth()->user()->isAdmin() ? route('admin.dashboard') : route('siswa.dashboard')) : '/' }}">
                <i class="bi bi-building-gear me-2"></i>SIPAS
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                @if(auth()->user()->isAdmin())
                                    <li><a class="dropdown-item" href="{{ route('admin.profile') }}"><i class="bi bi-gear me-2"></i>Pengaturan</a></li>
                                @else
                                    <li><a class="dropdown-item" href="{{ route('siswa.profile.index') }}"><i class="bi bi-person me-2"></i>Profil</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="dropdown-item w-100"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <button class="btn btn-link nav-link" id="themeToggle">
                                <i class="bi bi-moon-stars" id="themeIcon"></i>
                            </button>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Mobile Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Mobile Sidebar -->
    @auth
        @if(auth()->user()->isAdmin())
            <div class="mobile-sidebar" id="mobileSidebar">
                <div class="sidebar-header">
                    <button class="sidebar-close" id="sidebarClose">
                        <i class="bi bi-x-lg"></i>
                    </button>
                    <h5 class="text-dark mt-4">
                        <i class="bi bi-grid-3x3-gap-fill me-2"></i>
                        Menu Admin
                    </h5>
                </div>
                <nav class="nav flex-column p-3">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.complaints.*') ? 'active' : '' }}" href="{{ route('admin.complaints.index') }}">
                        <i class="bi bi-list-check me-2"></i>Semua Pengaduan
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                        <i class="bi bi-people me-2"></i>Data Siswa
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                        <i class="bi bi-tags me-2"></i>Kategori
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">
                        <i class="bi bi-file-text me-2"></i>Laporan
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.profile') ? 'active' : '' }}" href="{{ route('admin.profile') }}">
                        <i class="bi bi-gear me-2"></i>Pengaturan
                    </a>
                </nav>
                
                <div class="sidebar-footer text-dark small">
                    <hr class="border-dark opacity-25">
                    <p class="text-center mb-0">
                        <i class="bi bi-droplet me-1"></i> SIPAS v1.0<br>
                        <i class="bi bi-calendar3 me-1"></i> {{ now()->format('d M Y') }}
                    </p>
                </div>
            </div>
        @endif
    @endauth

    <!-- Main Content -->
    <div class="container-fluid px-0">
        <div class="row g-0">
            @auth
                @if(auth()->user()->isAdmin())
                    <!-- Desktop Sidebar -->
                    <div class="col-lg-2 col-md-3 admin-sidebar d-none d-md-block p-3">
                        <div class="d-flex flex-column h-100">
                            <div class="text-center mb-4">
                                <h5 class="text-dark">
                                    <i class="bi bi-grid-3x3-gap-fill me-2"></i>
                                    Menu Admin
                                </h5>
                                <hr class="border-dark opacity-25">
                            </div>
                            <nav class="nav flex-column flex-grow-1">
                                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                                </a>
                                <a class="nav-link {{ request()->routeIs('admin.complaints.*') ? 'active' : '' }}" href="{{ route('admin.complaints.index') }}">
                                    <i class="bi bi-list-check me-2"></i>Semua Pengaduan
                                </a>
                                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                                    <i class="bi bi-people me-2"></i>Data Siswa
                                </a>
                                <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                                    <i class="bi bi-tags me-2"></i>Kategori
                                </a>
                                <a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">
                                    <i class="bi bi-file-text me-2"></i>Laporan
                                </a>
                                <a class="nav-link {{ request()->routeIs('admin.profile') ? 'active' : '' }}" href="{{ route('admin.profile') }}">
                                    <i class="bi bi-gear me-2"></i>Pengaturan
                                </a>
                            </nav>
                            
                            <!-- Additional Info in Sidebar -->
                            <div class="mt-auto text-dark small">
                                <hr class="border-dark opacity-25">
                                <p class="text-center mb-0">
                                    <i class="bi bi-droplet me-1"></i> SIPAS v1.0<br>
                                    <i class="bi bi-calendar3 me-1"></i> {{ now()->format('d M Y') }}
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Main Content Area for Admin -->
                    <div class="col-lg-10 col-md-9 ms-sm-auto content-wrapper" id="mainContent">
                        @yield('content')
                    </div>
                @else
                    <!-- Student Content -->
                    <div class="col-12 content-wrapper">
                        @yield('content')
                    </div>
                @endif
            @else
                <!-- Guest Content -->
                <div class="col-12 content-wrapper">
                    @yield('content')
                </div>
            @endauth
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Theme Toggle Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Theme Toggle
            const themeToggle = document.getElementById('themeToggle');
            const themeIcon = document.getElementById('themeIcon');
            const html = document.documentElement;
            
            // Check saved theme
            const savedTheme = localStorage.getItem('theme') || 'light';
            html.setAttribute('data-bs-theme', savedTheme);
            updateIcon(savedTheme);
            
            if (themeToggle) {
                themeToggle.addEventListener('click', function() {
                    const currentTheme = html.getAttribute('data-bs-theme');
                    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                    
                    html.setAttribute('data-bs-theme', newTheme);
                    localStorage.setItem('theme', newTheme);
                    updateIcon(newTheme);
                    
                    // Send to server for session storage
                    fetch('/theme-toggle', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ theme: newTheme })
                    });
                });
            }
            
            function updateIcon(theme) {
                if (themeIcon) {
                    themeIcon.className = theme === 'dark' ? 'bi bi-sun' : 'bi bi-moon-stars';
                }
            }
            
            // Mobile Sidebar Toggle
            const mobileMenuToggle = document.getElementById('mobileMenuToggle');
            const mobileSidebar = document.getElementById('mobileSidebar');
            const sidebarOverlay = document.getElementById('sidebarOverlay');
            const sidebarClose = document.getElementById('sidebarClose');
            
            function openSidebar() {
                if (mobileSidebar) {
                    mobileSidebar.classList.add('show');
                    sidebarOverlay.classList.add('show');
                    document.body.style.overflow = 'hidden';
                }
            }
            
            function closeSidebar() {
                if (mobileSidebar) {
                    mobileSidebar.classList.remove('show');
                    sidebarOverlay.classList.remove('show');
                    document.body.style.overflow = '';
                }
            }
            
            if (mobileMenuToggle) {
                mobileMenuToggle.addEventListener('click', openSidebar);
            }
            
            if (sidebarClose) {
                sidebarClose.addEventListener('click', closeSidebar);
            }
            
            if (sidebarOverlay) {
                sidebarOverlay.addEventListener('click', closeSidebar);
            }
            
            // Close sidebar when clicking a link on mobile
            const mobileNavLinks = document.querySelectorAll('.mobile-sidebar .nav-link');
            mobileNavLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth <= 768) {
                        closeSidebar();
                    }
                });
            });
            
            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth > 768) {
                    closeSidebar();
                }
            });
            
            // Add loading state to forms and buttons
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('submit', function() {
                    const submitBtn = this.querySelector('[type="submit"]');
                    if (submitBtn) {
                        submitBtn.classList.add('loading');
                        submitBtn.disabled = true;
                    }
                });
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>