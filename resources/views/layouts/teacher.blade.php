<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Teacher Dashboard')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --sidebar-width: 260px;
            --topbar-height: 70px;
            --primary-color: #28a745;
            --secondary-color: #20c997;
        }
        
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
        
        /* ========== SIDEBAR ========== */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, #1e3a2f 0%, #0d1f18 100%);
            color: #fff;
            transition: all 0.3s ease;
            z-index: 1000;
            overflow-y: auto;
            overflow-x: hidden;
            padding-bottom: 20px;
        }
        
        .sidebar::-webkit-scrollbar {
            width: 5px;
        }
        
        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
        }
        
        .sidebar-brand {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .sidebar-brand a {
            color: #fff;
            text-decoration: none;
            font-size: 1.3rem;
            font-weight: 700;
        }
        
        .sidebar-brand a i {
            color: var(--primary-color);
        }
        
        .sidebar-user {
            padding: 20px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .sidebar-user .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-right: 12px;
        }
        
        .sidebar-user .user-info {
            flex: 1;
        }
        
        .sidebar-user .user-name {
            font-weight: 600;
            font-size: 0.95rem;
        }
        
        .sidebar-user .user-role .badge {
            font-size: 0.7rem;
            padding: 3px 10px;
        }
        
        .sidebar-menu {
            list-style: none;
            padding: 10px 0;
            margin: 0;
        }
        
        .sidebar-menu .menu-title {
            padding: 15px 20px 8px;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255, 255, 255, 0.4);
            font-weight: 700;
        }
        
        .sidebar-menu li {
            padding: 0 15px;
            margin-bottom: 2px;
        }
        
        .sidebar-menu li a {
            display: flex;
            align-items: center;
            padding: 10px 15px;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }
        
        .sidebar-menu li a:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
        }
        
        .sidebar-menu li.active a {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: #fff;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
        }
        
        .sidebar-menu li a i {
            width: 25px;
            margin-right: 10px;
            font-size: 1rem;
        }
        
        .sidebar-menu li a span {
            flex: 1;
        }
        
        /* ========== TOPBAR ========== */
        .topbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            height: var(--topbar-height);
            background: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 25px;
            z-index: 999;
            transition: all 0.3s ease;
        }
        
        .topbar-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .sidebar-toggle {
            background: none;
            border: none;
            font-size: 1.3rem;
            color: #2c3e50;
            cursor: pointer;
            padding: 8px;
            display: none;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .sidebar-toggle:hover {
            background: #f0f2f5;
        }
        
        .page-info {
            display: flex;
            flex-direction: column;
        }
        
        .page-title {
            font-weight: 700;
            color: #2c3e50;
            margin: 0;
            font-size: 1.1rem;
            line-height: 1.2;
        }
        
        .page-subtitle {
            font-size: 0.7rem;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .topbar-date {
            font-size: 0.85rem;
            color: #6c757d;
            display: flex;
            align-items: center;
            gap: 5px;
            padding: 5px 15px;
            background: #f8f9fa;
            border-radius: 20px;
            border: 1px solid #e9ecef;
        }
        
        .topbar-date i {
            color: var(--primary-color);
        }
        
        .topbar-right .dropdown-toggle {
            border: none;
            background: transparent;
            padding: 8px 12px;
            border-radius: 10px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .topbar-right .dropdown-toggle:hover {
            background: #f0f2f5;
        }
        
        .topbar-right .dropdown-toggle::after {
            display: none;
        }
        
        /* User Dropdown */
        .user-dropdown .user-btn {
            padding: 5px 12px 5px 5px;
            border-radius: 30px;
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            transition: all 0.3s ease;
            gap: 8px;
            display: flex;
            align-items: center;
        }
        
        .user-dropdown .user-btn:hover {
            background: #e9ecef;
            transform: scale(1.02);
        }
        
        .user-dropdown .user-btn::after {
            display: none;
        }
        
        .user-avatar-img {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .user-name {
            font-size: 0.9rem;
            font-weight: 500;
            color: #2c3e50;
        }
        
        .user-role-badge {
            font-size: 0.6rem;
            padding: 2px 10px;
            border-radius: 20px;
        }
        
        .user-dropdown .dropdown-menu {
            border: none;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.12);
            border-radius: 12px;
            padding: 0;
            min-width: 280px;
            margin-top: 8px;
        }
        
        .user-profile-header {
            padding: 20px;
            text-align: center;
            background: linear-gradient(135deg, #28a74515, #20c99715);
            border-radius: 12px 12px 0 0;
        }
        
        .user-profile-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            border: 3px solid #28a745;
            margin-bottom: 10px;
        }
        
        .user-profile-info {
            text-align: center;
        }
        
        .user-profile-info .fw-bold {
            font-size: 1rem;
        }
        
        .user-profile-info .text-muted {
            font-size: 0.8rem;
        }
        
        .user-dropdown .dropdown-item {
            padding: 10px 20px;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }
        
        .user-dropdown .dropdown-item:hover {
            background: #f8f9fa;
            padding-left: 25px;
        }
        
        .user-dropdown .dropdown-item i {
            width: 20px;
            text-align: center;
        }
        
        .logout-item {
            color: #dc3545 !important;
        }
        
        .logout-item:hover {
            background: #f8d7da !important;
        }
        
        /* ========== MAIN CONTENT ========== */
        .main-content {
            margin-left: var(--sidebar-width);
            margin-top: var(--topbar-height);
            padding: 25px;
            min-height: calc(100vh - var(--topbar-height));
            transition: all 0.3s ease;
            background: #f0f2f5;
            position: relative;
            z-index: 1;
        }
        
        /* ========== RESPONSIVE ========== */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
                width: 280px;
            }
            
            .sidebar.open {
                transform: translateX(0);
            }
            
            .topbar {
                left: 0;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .sidebar-toggle {
                display: block !important;
            }
            
            .topbar-date {
                display: none;
            }
        }
        
        @media (max-width: 768px) {
            .topbar {
                padding: 0 15px;
                height: 60px;
            }
            
            .main-content {
                padding: 15px;
                margin-top: 60px;
            }
            
            :root {
                --topbar-height: 60px;
            }
            
            .user-name {
                display: none;
            }
        }
        
        @media (max-width: 576px) {
            .page-subtitle {
                display: none;
            }
            
            .page-title {
                font-size: 0.95rem;
            }
            
            .topbar-right {
                gap: 10px;
            }
            
            .user-dropdown .dropdown-menu {
                min-width: 250px;
                right: -20px !important;
            }
        }
    </style>
    
    @stack('styles')
</head>
<body>
    @include('partials.tsidebar')
    @include('partials.topbar')
    
    <div class="main-content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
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

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Sidebar Toggle
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('open');
        });

        // Close sidebar on outside click (mobile)
        document.addEventListener('click', function(event) {
            const sidebar = document.querySelector('.sidebar');
            const toggleBtn = document.getElementById('sidebarToggle');
            
            if (window.innerWidth <= 992) {
                if (!sidebar.contains(event.target) && !toggleBtn.contains(event.target)) {
                    sidebar.classList.remove('open');
                }
            }
        });
    </script>
    
    @stack('scripts')
</body>
</html>
