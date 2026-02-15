<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - SamsatEase</title>

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/icons/bootstrap-icons.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        :root {
            --primary-color: #1e3a8a;
            --secondary-color: #3b82f6;
            --accent-color: #60a5fa;
            --sidebar-width: 240px;
            --sidebar-collapsed-width: 60px;
        }

        body {
            background: #f8fafc;
            min-height: 100vh;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            font-size: 14px;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* SIDEBAR - DIPERBAIKI */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, var(--primary-color) 0%, #1e40af 100%);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }

        .sidebar-logo {
            padding: 1.2rem 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
            background: rgba(255, 255, 255, 0.05);
        }

        .sidebar-logo h3 {
            font-weight: 600;
            color: white;
            margin: 0;
            font-size: 1.25rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            transition: all 0.3s ease;
        }

        .sidebar-logo .logo-icon {
            color: #60a5fa;
            font-size: 1.4rem;
        }

        /* USER PROFILE - DIPERBAIKI */
        .user-profile {
            padding: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s ease;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .user-info {
            flex: 1;
            min-width: 0;
            transition: opacity 0.3s ease;
        }

        .user-name {
            font-weight: 500;
            font-size: 0.9rem;
            margin: 0;
            color: white;
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-role {
            font-size: 0.8rem;
            color: #cbd5e1;
            margin: 2px 0 0 0;
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #10b981;
            display: inline-block;
            flex-shrink: 0;
        }

        /* MENU SECTION TITLE - DIPERBAIKI */
        .menu-section {
            margin-top: 1.2rem;
            padding: 0 1rem;
            transition: all 0.3s ease;
        }

        .menu-title {
            font-size: 0.75rem;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
            margin-bottom: 0.5rem;
            display: block;
            padding-left: 0.5rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* MENU STYLING - DIPERBAIKI */
        .sidebar-menu {
            flex: 1;
            padding: 1rem 0;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }

        .menu-item {
            display: flex;
            align-items: center;
            color: #e2e8f0;
            text-decoration: none;
            padding: 0.7rem 1rem;
            margin: 0.15rem 0.75rem;
            border-radius: 8px;
            transition: all 0.2s ease;
            position: relative;
            gap: 12px;
            white-space: nowrap;
        }

        .menu-item:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateX(3px);
        }

        .menu-item.active {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
        }

        .menu-item.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            height: 60%;
            width: 3px;
            background: white;
            border-radius: 0 2px 2px 0;
        }

        .menu-item i {
            font-size: 1.1rem;
            width: 24px;
            text-align: center;
            flex-shrink: 0;
        }

        .menu-item span {
            font-size: 0.9rem;
            font-weight: 400;
            flex: 1;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Collapsed sidebar styles - DIPERBAIKI */
        .sidebar.collapsed .menu-item span,
        .sidebar.collapsed .user-info,
        .sidebar.collapsed .sidebar-logo h3 span,
        .sidebar.collapsed .menu-section,
        .sidebar.collapsed .menu-title {
            display: none;
        }

        .sidebar.collapsed .sidebar-logo h3 {
            justify-content: center;
        }

        .sidebar.collapsed .menu-item {
            justify-content: center;
            padding: 0.7rem 0;
            margin: 0.15rem 0.5rem;
            gap: 0;
        }

        .sidebar.collapsed .menu-item i {
            margin: 0;
            font-size: 1.2rem;
        }

        .sidebar.collapsed .user-profile {
            justify-content: center;
            padding: 1rem 0.5rem;
        }

        /* FOOTER - DIPERBAIKI */
        .footer-custom {
            padding: 1rem;
            text-align: center;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.75rem;
            color: #cbd5e1;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            transition: all 0.3s ease;
        }

        .sidebar.collapsed .footer-custom {
            padding: 1rem 0.5rem;
            font-size: 0.7rem;
        }

        /* MAIN CONTENT AREA */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: all 0.3s ease;
            position: relative;
            width: calc(100% - var(--sidebar-width));
        }

        .sidebar.collapsed ~ .main-wrapper {
            margin-left: var(--sidebar-collapsed-width);
            width: calc(100% - var(--sidebar-collapsed-width));
        }

        /* NAVBAR */
        .navbar-custom {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 0 1.5rem;
            position: sticky;
            top: 0;
            z-index: 999;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
        }

        .navbar-left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .sidebar-toggle {
            background: none;
            border: none;
            color: var(--primary-color);
            font-size: 1.3rem;
            cursor: pointer;
            width: 42px;
            height: 42px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .sidebar-toggle:hover {
            background: #f1f5f9;
        }

        .page-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--primary-color);
            margin: 0;
        }

        /* NAVBAR RIGHT CONTROLS */
        .navbar-right {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        /* TIME DISPLAY */
        .time-display {
            background: #f1f5f9;
            padding: 0.6rem 1rem;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .time-icon {
            color: var(--secondary-color);
            font-size: 1rem;
        }

        .time-content {
            flex: 1;
        }

        .current-time {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--primary-color);
            font-family: 'Courier New', monospace;
        }

        .current-date {
            font-size: 0.8rem;
            color: #64748b;
        }

        /* USER MENU DROPDOWN */
        .user-dropdown {
            position: relative;
        }

        .user-menu-btn {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: none;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 1.1rem;
        }

        .user-menu-btn:hover {
            transform: scale(1.05);
        }

        .dropdown-menu-custom {
            position: absolute;
            right: 0;
            top: calc(100% + 8px);
            background: white;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            min-width: 220px;
            padding: 0.5rem;
            border: none;
            display: none;
            z-index: 1001;
        }

        .dropdown-menu-custom.show {
            display: block;
        }

        .dropdown-header {
            padding: 0.8rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .dropdown-header .user-name {
            color: var(--primary-color);
            font-size: 0.95rem;
            font-weight: 600;
            margin: 0;
        }

        .dropdown-header .user-role {
            color: #64748b;
            font-size: 0.8rem;
            margin: 3px 0 0 0;
        }

        .dropdown-item-custom {
            padding: 0.7rem 0.8rem;
            color: #475569;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            border-radius: 6px;
            transition: all 0.15s ease;
            margin: 0.1rem 0;
            font-size: 0.9rem;
            width: 100%;
            background: none;
            border: none;
            text-align: left;
            cursor: pointer;
        }

        .dropdown-item-custom:hover {
            background: #f1f5f9;
            color: var(--primary-color);
        }

        .dropdown-item-custom i {
            width: 18px;
            text-align: center;
            color: #94a3b8;
            font-size: 0.9rem;
        }

        .dropdown-divider-custom {
            margin: 0.4rem 0.75rem;
            border-top: 1px solid #e2e8f0;
        }

        /* CONTENT WRAPPER */
        .content-wrapper {
            padding: 1.5rem;
            min-height: calc(100vh - 64px);
            overflow-y: auto;
        }

        /* BREADCRUMB */
        .breadcrumb-custom {
            background: white;
            padding: 1rem 1.25rem;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            margin-bottom: 1.5rem;
            border: 1px solid #e2e8f0;
        }

        .breadcrumb {
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .breadcrumb-item {
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .breadcrumb-item a {
            color: var(--secondary-color);
            text-decoration: none;
            transition: color 0.15s;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .breadcrumb-item a:hover {
            color: var(--primary-color);
        }

        .breadcrumb-item.active {
            color: var(--primary-color);
            font-weight: 500;
        }

        /* CONTENT CARD */
        .content-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border: 1px solid #e2e8f0;
        }

        /* OVERLAY MOBILE */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }

        .sidebar-overlay.show {
            display: block;
        }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
                width: 260px;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-wrapper {
                margin-left: 0 !important;
                width: 100% !important;
            }

            .sidebar-overlay.show {
                display: block;
            }

            .content-wrapper {
                padding: 1rem;
            }
        }

        @media (max-width: 768px) {
            .time-display {
                display: none;
            }

            .navbar-custom {
                padding: 0 1rem;
                height: 60px;
            }

            .page-title {
                font-size: 1.1rem;
            }

            .sidebar-toggle {
                width: 38px;
                height: 38px;
            }

            .user-menu-btn {
                width: 38px;
                height: 38px;
            }
        }

        @media (max-width: 576px) {
            .navbar-right {
                gap: 1rem;
            }

            .content-wrapper {
                padding: 0.75rem;
            }

            .breadcrumb-custom {
                padding: 0.75rem 1rem;
            }

            .content-card {
                padding: 1rem;
            }
        }

        /* CUSTOM SCROLLBAR */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>
<body>
    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <!-- Logo -->
        <div class="sidebar-logo">
            <h3>
                <i class="bi bi-shield-check logo-icon"></i>
                <span>SamsatEase</span>
            </h3>
        </div>

        <!-- User Profile -->
        <div class="user-profile">
            <div class="user-avatar">
                <i class="bi bi-person"></i>
            </div>
            <div class="user-info">
                <p class="user-name">{{ auth()->user()->name }}</p>
                <p class="user-role">
                    <span class="status-dot"></span>
                    {{ auth()->user()->role }}
                </p>
            </div>
        </div>

        <!-- Menu -->
        <nav class="sidebar-menu">
            @if(auth()->user()->role === 'master')
                <a href="{{ route('master.dashboard') }}"
                class="menu-item {{ request()->routeIs('master.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('master.users.index') }}"
                class="menu-item {{ request()->routeIs('master.users.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span>User</span>
                </a>

                <a href="{{ route('master.merks.index') }}"
                class="menu-item {{ request()->routeIs('master.merks.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i>
                    <span>Merk</span>
                </a>

                <a href="{{ route('master.dealers.index') }}"
                class="menu-item {{ request()->routeIs('master.dealers.*') ? 'active' : '' }}">
                    <i class="bi bi-building"></i>
                    <span>Dealer</span>
                </a>

                <a href="{{ route('master.types.index') }}"
                class="menu-item {{ request()->routeIs('master.types.*') ? 'active' : '' }}">
                    <i class="bi bi-bicycle"></i>
                    <span>Tipe</span>
                </a>

                <a href="{{ route('master.wilayahs.index') }}"
                class="menu-item {{ request()->routeIs('master.wilayahs.*') ? 'active' : '' }}">
                    <i class="bi bi-geo-alt"></i>
                    <span>Wilayah</span>
                </a>

                <a href="{{ route('master.biaya.index') }}"
                class="menu-item {{ request()->routeIs('master.biaya.*') ? 'active' : '' }}">
                    <i class="bi bi-cash-stack"></i>
                    <span>Biaya</span>
                </a>
            @endif

            @if(auth()->user()->role === 'admin')
                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}"
                class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>

                <!-- MANAGEMENT / TRANSAKSI -->
                <a href="{{ route('admin.management.index') }}"
                class="menu-item {{ request()->routeIs('admin.transaksi.management') ? 'active' : '' }}">
                    <i class="bi bi-kanban"></i>
                    <span>Management</span>
                </a>

                <!-- PER DEALER -->
                <a href="{{ route('admin.transaksi.dealer') }}"
                class="menu-item {{ request()->routeIs('admin.transaksi.dealer') ? 'active' : '' }}">
                    <i class="bi bi-building"></i>
                    <span>Per Dealer</span>
                </a>

                <!-- REKAP / PERHITUNGAN -->
                <a href="{{ route('admin.rekap.index') }}"
                class="menu-item {{ request()->routeIs('admin.rekap.index') ? 'active' : '' }}">
                    <i class="bi bi-calculator"></i>
                    <span>Jumlah / Perhitungan</span>
                </a>

                <!-- EXPORT REKAPAN -->
                <a href="{{ route('admin.export.rekap') }}"
                class="menu-item {{ request()->routeIs('admin.export.rekap') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-excel"></i>
                    <span>Export Rekapan</span>
                </a>

                <!-- PRINT TAGIHAN -->
                <a href="{{ route('admin.export.tagihan') }}"
                class="menu-item {{ request()->routeIs('admin.export.tagihan') ? 'active' : '' }}">
                    <i class="bi bi-receipt"></i>
                    <span>Print Tagihan</span>
                </a>

                <!-- PRINT BPKB -->
                <a href="{{ route('admin.bpkb.index') }}"
                class="menu-item {{ request()->routeIs('admin.bpkb.*') ? 'active' : '' }}">
                    <i class="bi bi-journal-text"></i>
                    <span>Print BPKB</span>
                </a>
            @endif
        </nav>

        <!-- Footer -->
        <div class="footer-custom">
            SIM-STNK © {{ date('Y') }}
        </div>
    </aside>

    <!-- Overlay for mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- MAIN WRAPPER -->
    <div class="main-wrapper" id="mainWrapper">
        <!-- Navbar -->
        <nav class="navbar-custom">
            <div class="navbar-left">
                <button class="sidebar-toggle" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
                <h1 class="page-title">@yield('title', 'Dashboard')</h1>
            </div>

            <div class="navbar-right">
                <!-- Time Display -->
                <div class="time-display">
                    <i class="bi bi-clock time-icon"></i>
                    <div class="time-content">
                        <div class="current-time" id="currentTime">00:00:00</div>
                        <div class="current-date" id="currentDate">Hari, 1 Januari 2023</div>
                    </div>
                </div>

                <!-- User Menu -->
                <div class="user-dropdown">
                    <button class="user-menu-btn" id="userMenuBtn">
                        <i class="bi bi-person"></i>
                    </button>
                    <div class="dropdown-menu-custom" id="userDropdown">
                        <div class="dropdown-header">
                            <p class="user-name">{{ auth()->user()->name }}</p>
                            <p class="user-role">{{ auth()->user()->role }}</p>
                        </div>
                        <div class="dropdown-divider-custom"></div>
                        <a href="{{ route('profile.settings') }}" class="dropdown-item-custom">
                            <i class="bi bi-gear"></i>
                            Profile Settings
                        </a>
                        <div class="dropdown-divider-custom"></div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item-custom w-100 text-start">
                                <i class="bi bi-box-arrow-right"></i>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Content -->
        <div class="content-wrapper">
            <!-- Breadcrumb -->
            <nav class="breadcrumb-custom">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('master.dashboard') }}">
                            <i class="bi bi-house-door me-1"></i>Home
                        </a>
                    </li>
                    <li class="breadcrumb-item active">@yield('title', 'Dashboard')</li>
                </ol>
            </nav>

            <!-- Main Content -->
            <div class="content-card">
                @yield('content')
            </div>
        </div>
    </div>

<!-- Bootstrap JS -->
<script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    // Update waktu real-time
    function updateTime() {
        const now = new Date();
        const optionsDate = {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        };
        const optionsTime = {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        };

        const dateStr = now.toLocaleDateString('id-ID', optionsDate);
        const timeStr = now.toLocaleTimeString('id-ID', optionsTime);

        document.getElementById('currentTime').textContent = timeStr;
        document.getElementById('currentDate').textContent = dateStr;
    }

    // Update waktu setiap detik
    updateTime();
    setInterval(updateTime, 1000);

    // Toggle sidebar dengan localStorage
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    // Cek state sidebar dari localStorage saat halaman dimuat
    document.addEventListener('DOMContentLoaded', () => {
        const sidebarState = localStorage.getItem('sidebarCollapsed');

        if (sidebarState === 'true') {
            // Jika state collapsed disimpan, terapkan class collapsed
            sidebar.classList.add('collapsed');
        } else if (sidebarState === 'false') {
            // Jika state expanded disimpan, hapus class collapsed
            sidebar.classList.remove('collapsed');
        }
        // Jika tidak ada state yang disimpan, biarkan default (expanded)

        console.log('Sidebar state loaded from localStorage:', sidebarState);
    });

    sidebarToggle.addEventListener('click', () => {
        if (window.innerWidth >= 992) {
            // Desktop: toggle collapse
            sidebar.classList.toggle('collapsed');

            // Simpan state ke localStorage
            const isCollapsed = sidebar.classList.contains('collapsed');
            localStorage.setItem('sidebarCollapsed', isCollapsed);

            // Log untuk debugging (bisa dihapus)
            console.log('Sidebar collapsed state saved to localStorage:', isCollapsed);
        } else {
            // Mobile: toggle show (tidak disimpan ke localStorage)
            sidebar.classList.toggle('show');
            sidebarOverlay.classList.toggle('show');
        }
    });

    // Close sidebar on overlay click (mobile)
    sidebarOverlay.addEventListener('click', () => {
        sidebar.classList.remove('show');
        sidebarOverlay.classList.remove('show');
    });

    // User dropdown
    const userMenuBtn = document.getElementById('userMenuBtn');
    const userDropdown = document.getElementById('userDropdown');

    userMenuBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        userDropdown.classList.toggle('show');
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', (e) => {
        if (!userMenuBtn.contains(e.target) && !userDropdown.contains(e.target)) {
            userDropdown.classList.remove('show');
        }
    });

    // Close sidebar when clicking menu item on mobile
    document.querySelectorAll('.menu-item').forEach(item => {
        item.addEventListener('click', () => {
            if (window.innerWidth < 992) {
                sidebar.classList.remove('show');
                sidebarOverlay.classList.remove('show');
            }
        });
    });

    // Handle window resize
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 992) {
            sidebar.classList.remove('show');
            sidebarOverlay.classList.remove('show');
        }
    });
</script>
@stack('scripts')

</body>
</html>
