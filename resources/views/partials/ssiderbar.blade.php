<!-- Sidebar -->
<div id="sidebar-wrapper">
    <div class="brand">
        <h4><i class="fas fa-graduation-cap me-2"></i>{{ config('app.name') }}</h4>
        <small>Student Portal</small>
    </div>
    
    <div class="sidebar-user">
        <div class="user-avatar">
            <div class="avatar-circle bg-info">
                {{ substr(auth()->user()->name ?? 'S', 0, 1) }}
            </div>
        </div>
        <div class="user-info">
            <div class="user-name">{{ auth()->user()->name ?? 'Student' }}</div>
            <div class="user-role">
                <span class="badge bg-success">Student</span>
            </div>
        </div>
    </div>
    
    <ul class="sidebar-menu">
        <li class="nav-section">Main Navigation</li>
        
        <li>
            <a href="{{ route('student.dashboard') }}" class="{{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i>
                <span>Dashboard</span>
            </a>
        </li>
        
        <li>
            <a href="{{ route('student.reports.index') }}" class="{{ request()->routeIs('student.reports.*') ? 'active' : '' }}">
                <i class="fas fa-file-alt"></i>
                <span>My Report</span>
            </a>
        </li>
    </ul>
</div>

<style>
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
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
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
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        display: flex;
        align-items: center;
        gap: 12px;
        flex-shrink: 0;
    }
    
    .sidebar-user .user-avatar {
        flex-shrink: 0;
    }
    
    .avatar-circle {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        font-weight: 600;
        color: white;
        border: 2px solid rgba(255, 255, 255, 0.2);
        background: #4e8df5;
        margin: 0 auto;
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
        color: rgba(255, 255, 255, 0.6);
        text-decoration: none;
        transition: all 0.3s ease;
        border-left: 3px solid transparent;
        gap: 12px;
        font-size: 0.9rem;
        cursor: pointer;
    }
    
    .sidebar-menu li a:hover {
        color: #fff;
        background: rgba(255, 255, 255, 0.05);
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
       RESPONSIVE
    ======================================== */
    @media (max-width: 768px) {
        #sidebar-wrapper {
            transform: translateX(-280px);
        }
        
        #sidebar-wrapper.open {
            transform: translateX(0);
        }
    }
</style>