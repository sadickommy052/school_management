<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Student Dashboard') - {{ config('app.name') }}</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    
    @stack('styles')
    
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
                   SIDEBAR WRAPPER - Fixed position
                ======================================== */
        #sidebar-wrapper {
            width: 280px;
            min-height: 100vh;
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
                   PAGE CONTENT - Fixed margin from sidebar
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
            display: none;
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
                   SIDEBAR OVERLAY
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
                   MAIN CONTENT
                ======================================== */
        .main-content {
            flex: 1;
            padding: 1.5rem;
        }
        
        /* ========================================
                   PAGE HEADER
                ======================================== */
        .page-header {
            background: white;
            padding: 20px 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
        
        .page-header h4 {
            margin: 0;
            color: #2c3e50;
        }
        
        .page-header .breadcrumb {
            margin: 0;
            padding: 0;
            background: transparent;
        }
        
        .page-header .breadcrumb-item a {
            color: #3498db;
            text-decoration: none;
        }
        
        /* ========================================
                   STAT CARDS
                ======================================== */
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border-left: 4px solid #3498db;
            height: 100%;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .stat-card .stat-icon {
            font-size: 2rem;
            opacity: 0.3;
        }
        
        .stat-card .stat-number {
            font-size: 1.8rem;
            font-weight: 700;
            color: #2c3e50;
        }
        
        .stat-card .stat-label {
            color: #7f8c8d;
            font-size: 0.9rem;
        }
        
        /* ========================================
                   GRADE BADGES
                ======================================== */
        .grade-A {
            background: #28a745;
            color: white;
            padding: 4px 10px;
            border-radius: 4px;
            font-weight: bold;
            display: inline-block;
            min-width: 35px;
            text-align: center;
        }
        .grade-B {
            background: #17a2b8;
            color: white;
            padding: 4px 10px;
            border-radius: 4px;
            font-weight: bold;
            display: inline-block;
            min-width: 35px;
            text-align: center;
        }
        .grade-C {
            background: #ffc107;
            color: #212529;
            padding: 4px 10px;
            border-radius: 4px;
            font-weight: bold;
            display: inline-block;
            min-width: 35px;
            text-align: center;
        }
        .grade-D {
            background: #fd7e14;
            color: white;
            padding: 4px 10px;
            border-radius: 4px;
            font-weight: bold;
            display: inline-block;
            min-width: 35px;
            text-align: center;
        }
        .grade-F {
            background: #dc3545;
            color: white;
            padding: 4px 10px;
            border-radius: 4px;
            font-weight: bold;
            display: inline-block;
            min-width: 35px;
            text-align: center;
        }
        
        /* ========================================
                   DIVISION BADGES
                ======================================== */
        .division-I {
            background: #28a745;
            color: white;
            padding: 4px 10px;
            border-radius: 4px;
            display: inline-block;
            min-width: 35px;
            text-align: center;
            font-weight: bold;
        }
        .division-II {
            background: #17a2b8;
            color: white;
            padding: 4px 10px;
            border-radius: 4px;
            display: inline-block;
            min-width: 35px;
            text-align: center;
            font-weight: bold;
        }
        .division-III {
            background: #ffc107;
            color: #212529;
            padding: 4px 10px;
            border-radius: 4px;
            display: inline-block;
            min-width: 35px;
            text-align: center;
            font-weight: bold;
        }
        .division-IV {
            background: #fd7e14;
            color: white;
            padding: 4px 10px;
            border-radius: 4px;
            display: inline-block;
            min-width: 35px;
            text-align: center;
            font-weight: bold;
        }
        .division-0 {
            background: #dc3545;
            color: white;
            padding: 4px 10px;
            border-radius: 4px;
            display: inline-block;
            min-width: 35px;
            text-align: center;
            font-weight: bold;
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
                   NOTIFICATION BADGE
                ======================================== */
        .notification-badge {
            position: relative;
        }
        
        .notification-badge .badge {
            position: absolute;
            top: -8px;
            right: -8px;
            font-size: 10px;
            padding: 3px 6px;
        }
        
        /* ========================================
                   RESPONSIVE
                ======================================== */
        @media (max-width: 768px) {
            .topbar {
                padding: 0.75rem 1rem;
            }
            
            .topbar .menu-toggle-btn {
                display: block;
            }
            
            .topbar .page-title {
                font-size: 0.9rem;
                margin-left: 10px;
            }
            
            .main-content {
                padding: 1rem;
            }
            
            .page-header {
                padding: 15px;
            }
        }
        
        @media (max-width: 480px) {
            .stat-card .stat-number {
                font-size: 1.3rem;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar Overlay for Mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    
    <div class="d-flex" id="wrapper">
        <!-- Include Student Sidebar (ssiderbar) -->
        @include('partials.ssiderbar')
        
        <!-- Page Content -->
        <div id="page-content-wrapper">
            <!-- Include Topbar -->
            @include('partials.topbar')
            
            <!-- Main Content -->
            <div class="main-content">
                <!-- Page Header -->
                <div class="page-header">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h4 class="mb-1">@yield('page-title', 'Student Dashboard')</h4>
                            @hasSection('page-subtitle')
                                <p class="text-muted mb-0">@yield('page-subtitle')</p>
                            @endif
                        </div>
                        <div class="col-md-4 text-md-end">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb justify-content-md-end">
                                    <li class="breadcrumb-item"><a href="{{ route('student.dashboard') }}">Home</a></li>
                                    @yield('breadcrumbs')
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        {!! session('success') !!}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    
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
            
            // Auto toggle on mobile
            if (window.innerWidth < 768) {
                wrapper.classList.add('toggled');
            }
            
            // Handle window resize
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
            
            // Initialize DataTables if table exists
            if ($.fn.DataTable) {
                $('.datatable').DataTable({
                    responsive: true,
                    pageLength: 15,
                    language: {
                        search: "Search:",
                        lengthMenu: "Show _MENU_ entries",
                        info: "Showing _START_ to _END_ of _TOTAL_ entries",
                        paginate: {
                            first: "First",
                            last: "Last",
                            next: "Next",
                            previous: "Previous"
                        }
                    }
                });
            }
        });
    </script>
    
    @stack('scripts')
</body>
</html>