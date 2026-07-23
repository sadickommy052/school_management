<!-- Topbar -->
<div class="topbar">
    <!-- Left Side -->
    <div class="topbar-left">
        <button id="sidebarToggle" class="sidebar-toggle">
            <i class="fas fa-bars"></i>
        </button>
        <div class="page-info">
            <h5 class="page-title">@yield('page-title', 'Dashboard')</h5>
            <span class="page-subtitle">{{ ucfirst(auth()->user()->role) }} Panel</span>
        </div>
    </div>
    
    <!-- Right Side -->
    <div class="topbar-right">
        <!-- Date & Time -->
        <div class="topbar-date">
            <i class="fas fa-calendar-alt me-1"></i>
            <span>{{ now()->format('d M Y') }}</span>
            <i class="fas fa-clock ms-2 me-1"></i>
            <span>{{ now()->format('h:i A') }}</span>
        </div>

        <!-- User Profile -->
        <div class="dropdown user-dropdown">
            <button class="btn btn-light dropdown-toggle user-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=667eea&color=fff&size=32" 
                     alt="{{ auth()->user()->name }}" 
                     class="user-avatar-img">
                <span class="user-name">{{ auth()->user()->name }}</span>
                <span class="badge user-role-badge bg-{{ auth()->user()->isAdmin() ? 'danger' : (auth()->user()->isTeacher() ? 'success' : 'info') }}">
                    {{ ucfirst(auth()->user()->role) }}
                </span>
            </button>
            <div class="dropdown-menu dropdown-menu-end">
                <div class="user-profile-header">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=667eea&color=fff&size=60" 
                         alt="{{ auth()->user()->name }}" 
                         class="user-profile-avatar">
                    <div class="user-profile-info">
                        <div class="fw-bold">{{ auth()->user()->name }}</div>
                        <div class="text-muted small">{{ auth()->user()->email }}</div>
                        <span class="badge user-role-badge bg-{{ auth()->user()->isAdmin() ? 'danger' : (auth()->user()->isTeacher() ? 'success' : 'info') }}">
                            {{ ucfirst(auth()->user()->role) }}
                        </span>
                    </div>
                </div>
                <div class="dropdown-divider"></div>
                
                <!-- Profile Link - Dynamic based on user role -->
                @php
                    $role = auth()->user()->role;
                    $profileRoute = $role . '.profile';
                @endphp
                
                <a class="dropdown-item" href="{{ route($profileRoute) }}">
                    <i class="fas fa-user-circle me-2"></i> My Profile
                </a>
                
                <div class="dropdown-divider"></div>
                
                <!-- Logout -->
                <a class="dropdown-item text-danger logout-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form-topbar').submit();">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </a>
                <form id="logout-form-topbar" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .topbar {
        position: fixed;
        top: 0;
        right: 0;
        left: 280px;
        height: 65px;
        background: #ffffff;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        z-index: 999;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 25px;
        transition: all 0.3s ease;
        border-bottom: 1px solid #e9ecef;
    }
    
    /* Left Side */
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
        padding: 8px 10px;
        border-radius: 8px;
        transition: all 0.3s ease;
        display: none;
    }
    
    .sidebar-toggle:hover {
        background: #f0f2f5;
    }
    
    .page-info {
        display: flex;
        flex-direction: column;
    }
    
    .page-title {
        font-size: 1.15rem;
        font-weight: 600;
        color: #2c3e50;
        margin: 0;
        line-height: 1.3;
    }
    
    .page-subtitle {
        font-size: 0.75rem;
        color: #95a5a6;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    
    /* Right Side */
    .topbar-right {
        display: flex;
        align-items: center;
        gap: 20px;
    }
    
    .topbar-date {
        display: flex;
        align-items: center;
        font-size: 0.85rem;
        color: #555;
        background: #f8f9fa;
        padding: 6px 15px;
        border-radius: 20px;
        border: 1px solid #e9ecef;
    }
    
    .topbar-date i {
        color: #6c757d;
    }
    
    /* User Dropdown */
    .user-dropdown {
        position: relative;
    }
    
    .user-btn {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 6px 12px 6px 6px;
        border-radius: 30px;
        border: 1px solid #e9ecef;
        background: white;
        transition: all 0.3s ease;
    }
    
    .user-btn:hover {
        background: #f8f9fa;
        border-color: #dee2e6;
    }
    
    .user-avatar-img {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #e9ecef;
    }
    
    .user-name {
        font-size: 0.9rem;
        font-weight: 500;
        color: #2c3e50;
        max-width: 120px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .user-role-badge {
        font-size: 0.6rem;
        padding: 2px 10px;
        border-radius: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    
    /* User Profile Header in Dropdown */
    .user-profile-header {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px 20px;
        background: #f8f9fa;
        border-radius: 8px 8px 0 0;
    }
    
    .user-profile-avatar {
        width: 55px;
        height: 55px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #fff;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .user-profile-info {
        flex: 1;
    }
    
    .user-profile-info .fw-bold {
        font-size: 0.95rem;
        color: #2c3e50;
    }
    
    .user-profile-info .text-muted {
        font-size: 0.75rem;
    }
    
    .user-profile-info .user-role-badge {
        margin-top: 3px;
        display: inline-block;
    }
    
    /* Dropdown Items */
    .dropdown-menu {
        min-width: 220px;
        padding: 0;
        border: none;
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.12);
        margin-top: 12px;
        overflow: hidden;
    }
    
    .dropdown-menu .dropdown-item {
        padding: 10px 20px;
        font-size: 0.9rem;
        color: #2c3e50;
        transition: all 0.2s ease;
    }
    
    .dropdown-menu .dropdown-item:hover {
        background: #f0f2f5;
    }
    
    .dropdown-menu .dropdown-item i {
        width: 20px;
        color: #6c757d;
    }
    
    .dropdown-menu .logout-item {
        color: #dc3545;
    }
    
    .dropdown-menu .logout-item:hover {
        background: #f8d7da;
        color: #dc3545;
    }
    
    .dropdown-divider {
        margin: 0;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .topbar {
            left: 0;
            padding: 0 15px;
            height: 60px;
        }
        
        .sidebar-toggle {
            display: block;
        }
        
        .page-title {
            font-size: 1rem;
        }
        
        .topbar-date {
            display: none;
        }
        
        .user-name {
            display: none;
        }
        
        .user-btn {
            padding: 6px;
        }
        
        .user-role-badge {
            display: none;
        }
    }
    
    @media (max-width: 480px) {
        .page-subtitle {
            display: none;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Sidebar toggle functionality
        const sidebarToggle = document.getElementById('sidebarToggle');
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', function() {
                const wrapper = document.getElementById('wrapper');
                if (wrapper) {
                    wrapper.classList.toggle('toggled');
                }
            });
        }
    });
</script>