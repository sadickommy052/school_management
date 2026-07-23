<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - {{ config('app.name') }}</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* ========================================
                   GLOBAL RESET
                ======================================== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            overflow-x: hidden;
        }
        
        /* ========================================
                   WRAPPER
                ======================================== */
        #wrapper {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }
        
        /* ========================================
                   SIDEBAR WRAPPER
                ======================================== */
        #sidebar-wrapper {
            min-width: 280px;
            width: 280px;
            background: #1a1a2e;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            overflow-y: auto;
            transition: transform 0.3s ease;
            z-index: 1050;
            display: flex;
            flex-direction: column;
        }
        
        #sidebar-wrapper::-webkit-scrollbar {
            width: 5px;
        }
        
        #sidebar-wrapper::-webkit-scrollbar-track {
            background: #1a1a2e;
        }
        
        #sidebar-wrapper::-webkit-scrollbar-thumb {
            background: #4e8df5;
            border-radius: 10px;
        }
        
        /* ========================================
                   SIDEBAR BRAND
                ======================================== */
        .brand {
            padding: 20px 20px 15px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            flex-shrink: 0;
        }
        
        .brand h4 {
            margin: 0;
            font-weight: 700;
            color: #fff;
            font-size: 1.2rem;
        }
        
        .brand h4 i {
            color: #4e8df5;
        }
        
        .brand small {
            color: #8a9bb5;
            font-size: 0.7rem;
            display: block;
            margin-top: 2px;
        }
        
        /* ========================================
                   SIDEBAR USER
                ======================================== */
        .sidebar-user {
            padding: 20px 20px 15px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }
        
        .sidebar-user .user-avatar {
            flex-shrink: 0;
        }
        
        .sidebar-user .user-avatar img {
            border: 2px solid rgba(255,255,255,0.2);
        }
        
        .sidebar-user .user-info {
            flex: 1;
            min-width: 0;
        }
        
        .sidebar-user .user-name {
            color: #fff;
            font-weight: 600;
            font-size: 0.95rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .sidebar-user .user-role .badge {
            font-size: 0.65rem;
            padding: 3px 10px;
            font-weight: 500;
        }
        
        /* ========================================
                   SIDEBAR MENU
                ======================================== */
        .sidebar-menu {
            list-style: none;
            padding: 10px 0 20px;
            margin: 0;
            flex: 1;
        }
        
        .sidebar-menu .nav-section {
            padding: 15px 20px 5px;
            font-size: 0.65rem;
            text-transform: uppercase;
            color: #6c7a94;
            letter-spacing: 1px;
            font-weight: 700;
        }
        
        .sidebar-menu li a {
            display: flex;
            align-items: center;
            padding: 10px 20px;
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
            gap: 12px;
            font-size: 0.9rem;
            cursor: pointer;
        }
        
        .sidebar-menu li a:hover {
            color: #fff;
            background: rgba(255,255,255,0.05);
            border-left-color: #4e8df5;
        }
        
        .sidebar-menu li a.active {
            color: #fff;
            background: rgba(78, 141, 245, 0.15);
            border-left-color: #4e8df5;
        }
        
        .sidebar-menu li a i {
            width: 22px;
            text-align: center;
            font-size: 0.95rem;
            flex-shrink: 0;
        }
        
        .sidebar-menu li a .badge {
            font-size: 0.7rem;
            padding: 2px 8px;
            margin-left: auto !important;
        }
        
        /* ========================================
                   CUSTOM BADGE COLORS
                ======================================== */
        .bg-purple {
            background-color: #6f42c1 !important;
        }
        
        .bg-orange {
            background-color: #fd7e14 !important;
        }
        
        /* ========================================
                   TOGGLE STYLES
                ======================================== */
        #wrapper.toggled #sidebar-wrapper {
            transform: translateX(-280px);
        }
        
        @media (min-width: 769px) {
            #sidebar-wrapper {
                transform: translateX(0) !important;
            }
        }
        
        @media (max-width: 768px) {
            #sidebar-wrapper {
                transform: translateX(-280px);
            }
            #wrapper.toggled #sidebar-wrapper {
                transform: translateX(0);
            }
        }
        
        /* ========================================
                   PAGE CONTENT
                ======================================== */
        #page-content-wrapper {
            flex: 1;
            min-height: 100vh;
            background: #f0f2f5;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            margin-left: 280px;
            width: calc(100% - 280px);
        }
        
        @media (max-width: 768px) {
            #page-content-wrapper {
                margin-left: 0;
                width: 100%;
            }
        }
        
        /* ========================================
                   TOPBAR
                ======================================== */
        .topbar {
            background: #ffffff;
            border-bottom: 1px solid #e9ecef;
            padding: 0.75rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 999;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .topbar .menu-toggle-btn {
            background: #4e8df5;
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            color: #fff;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .topbar .menu-toggle-btn:hover {
            background: #3a7bd5;
        }
        
        .topbar .page-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #2c3e50;
            margin: 0;
            margin-left: 15px;
        }
        
        .topbar .user-menu {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .topbar .user-menu .dropdown-toggle::after {
            display: none;
        }
        
        /* ========================================
                   STAT CARDS
                ======================================== */
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            border-left: 4px solid #4e8df5;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.2s;
            height: 100%;
        }
        
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        
        .stat-label {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6c757d;
            font-weight: 600;
        }
        
        .stat-number {
            font-size: 1.8rem;
            font-weight: 700;
            color: #2d3748;
            line-height: 1.2;
        }
        
        .stat-icon {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(78, 141, 245, 0.1);
            font-size: 1.5rem;
        }
        
        .stat-change {
            font-size: 0.8rem;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 20px;
        }
        
        .stat-change.up {
            color: #28a745;
            background: rgba(40, 167, 69, 0.1);
        }
        
        .stat-change.down {
            color: #dc3545;
            background: rgba(220, 53, 69, 0.1);
        }
        
        .text-purple {
            color: #6f42c1;
        }
        
        .text-orange {
            color: #fd7e14;
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* ========================================
                   CARD STYLES
                ======================================== */
        .card {
            border: none;
            box-shadow: 0 0 20px rgba(0,0,0,0.05);
            border-radius: 12px;
        }
        
        .card-header {
            background: #fff;
            border-bottom: 1px solid #e9ecef;
            padding: 1rem 1.5rem;
            border-radius: 12px 12px 0 0 !important;
        }
        
        .card-body {
            padding: 1.5rem;
        }
        
        .table th {
            border-top: none;
            font-weight: 600;
            color: #4a5568;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .table td {
            vertical-align: middle;
        }
        
        .table-hover tbody tr:hover {
            background-color: #f8f9fa;
        }
        
        .badge {
            padding: 5px 12px;
            font-weight: 500;
        }
        
        /* ========================================
                   OVERLAY FOR MOBILE
                ======================================== */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1049;
        }
        
        .sidebar-overlay.active {
            display: block;
        }
        
        /* ========================================
                   RESPONSIVE
                ======================================== */
        @media (max-width: 768px) {
            .topbar {
                padding: 0.75rem 1rem;
            }
            
            .topbar .page-title {
                font-size: 0.9rem;
                margin-left: 10px;
            }
            
            .sidebar-overlay.active {
                display: block;
            }
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Sidebar Overlay for Mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    
    <div class="d-flex" id="wrapper">
        <!-- Include Sidebar from partials -->
        @include('partials.siderbar')
        
        <!-- Page Content -->
        <div id="page-content-wrapper">
            <!-- Include Topbar from partials -->
            @include('partials.topbar')
            
            <!-- Main Content -->
            <div class="container-fluid px-4 py-4">
                <!-- Page Header -->
                <div class="row mb-4">
                    <div class="col">
                        <h1 class="display-6">@yield('page-title', 'Dashboard')</h1>
                        @hasSection('page-subtitle')
                            <p class="text-muted">@yield('page-subtitle')</p>
                        @endif
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                                @yield('breadcrumbs')
                            </ol>
                        </nav>
                    </div>
                </div>
                
                <!-- Content -->
                @yield('content')
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery (optional) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Custom Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle sidebar
            const menuToggle = document.getElementById('menu-toggle');
            const wrapper = document.getElementById('wrapper');
            const sidebarOverlay = document.getElementById('sidebarOverlay');
            
            if (menuToggle) {
                menuToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    wrapper.classList.toggle('toggled');
                    if (sidebarOverlay) {
                        sidebarOverlay.classList.toggle('active');
                    }
                });
            }
            
            // Close sidebar when overlay is clicked
            if (sidebarOverlay) {
                sidebarOverlay.addEventListener('click', function() {
                    wrapper.classList.remove('toggled');
                    this.classList.remove('active');
                });
            }
            
            // Auto close on window resize (when going to desktop)
            window.addEventListener('resize', function() {
                if (window.innerWidth > 768) {
                    wrapper.classList.remove('toggled');
                    if (sidebarOverlay) {
                        sidebarOverlay.classList.remove('active');
                    }
                }
            });
            
            // Auto-hide alerts after 5 seconds
            setTimeout(function() {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(function(alert) {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 5000);
        });
    </script>
    
    @stack('scripts')
</body>
</html>