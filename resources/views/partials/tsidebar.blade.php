<!-- Teacher Sidebar -->
<div class="sidebar">
    <div class="sidebar-brand">
        <a href="{{ route('home') }}">
            <i class="fas fa-trophy me-2"></i>
            <span>Result & Ranking</span>
        </a>
    </div>
    
    <div class="sidebar-user">
        <div class="user-avatar">
            <i class="fas fa-user-circle"></i>
        </div>
        <div class="user-info">
            <div class="user-name">{{ auth()->user()->name }}</div>
            <div class="user-role">
                <span class="badge bg-success">Teacher</span>
            </div>
        </div>
    </div>

    <ul class="sidebar-menu">
        <li class="menu-title">MAIN</li>
        <li class="{{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">
            <a href="{{ route('teacher.dashboard') }}">
                <i class="fas fa-chart-pie"></i>
                <span>Dashboard</span>
            </a>
        </li>
        
        <li class="menu-title">CLASSES</li>
        <li class="{{ request()->routeIs('teacher.classes.*') ? 'active' : '' }}">
            <a href="{{ route('teacher.classes.index') }}">
                <i class="fas fa-school"></i>
                <span>My Classes</span>
            </a>
        </li>
        
        <li class="menu-title">MARKS</li>
        <li class="{{ request()->routeIs('teacher.marks.*') ? 'active' : '' }}">
            <a href="{{ route('teacher.marks.index') }}">
                <i class="fas fa-edit"></i>
                <span>Manage Marks</span>
            </a>
        </li>
        
        <li class="menu-title">IMPORT</li>
        <li class="{{ request()->routeIs('teacher.excel.*') ? 'active' : '' }}">
            <a href="{{ route('teacher.excel.upload') }}">
                <i class="fas fa-file-import"></i>
                <span>Import/Export Marks</span>
            </a>
        </li>
        
        <li class="menu-title">RESULTS</li>
        <li class="{{ request()->routeIs('teacher.results.*') ? 'active' : '' }}">
            <a href="{{ route('teacher.results.index') }}">
                <i class="fas fa-chart-line"></i>
                <span>View Results</span>
            </a>
        </li>
    </ul>
</div>