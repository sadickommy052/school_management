<!-- Sidebar -->
<div id="sidebar-wrapper">
    <!-- Brand -->
    <div class="brand">
        <h4><i class="fas fa-graduation-cap me-2"></i>{{ config('app.name') }}</h4>
        <small>School Management System</small>
    </div>
    
    <!-- User Info -->
    <div class="sidebar-user">
        <div class="user-avatar">
            <img src="{{ Auth::user()->profile_photo_url ?? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name ?? 'Admin') . '&background=4e8df5&color=fff&size=40' }}" 
                 alt="{{ Auth::user()->name ?? 'Admin' }}" 
                 class="rounded-circle" 
                 width="40" 
                 height="40">
        </div>
        <div class="user-info">
            <div class="user-name">{{ Auth::user()->name ?? 'Administrator' }}</div>
            <div class="user-role">
                <span class="badge bg-primary">Administrator</span>
            </div>
        </div>
    </div>
    
    <!-- Menu -->
    <ul class="sidebar-menu">
        <li class="nav-section">Main Navigation</li>
        
        <li>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i>
                <span>Dashboard</span>
            </a>
        </li>
        
        <li class="nav-section">Management</li>
        
        <li>
            <a href="{{ route('admin.students.index') ?? '#' }}" class="{{ request()->routeIs('admin.students.*') ? 'active' : '' }}">
                <i class="fas fa-user-graduate"></i>
                <span>Students</span>
            </a>
        </li>
        
        <li>
            <a href="{{ route('admin.teachers.index') ?? '#' }}" class="{{ request()->routeIs('admin.teachers.*') ? 'active' : '' }}">
                <i class="fas fa-chalkboard-teacher"></i>
                <span>Teachers</span>
            </a>
        </li>
        
        <li>
            <a href="{{ route('admin.classes.index') ?? '#' }}" class="{{ request()->routeIs('admin.classes.*') ? 'active' : '' }}">
                <i class="fas fa-school"></i>
                <span>Classes</span>
            </a>
        </li>
        
        <li>
            <a href="{{ route('admin.subjects.index') ?? '#' }}" class="{{ request()->routeIs('admin.subjects.*') ? 'active' : '' }}">
                <i class="fas fa-book"></i>
                <span>Subjects</span>
            </a>
        </li>
        
        <li class="nav-section">Assignments</li>
        
        <li>
            <a href="{{ route('admin.assignments.index') }}" class="{{ request()->routeIs('admin.assignments.*') ? 'active' : '' }}">
                <i class="fas fa-user-plus"></i>
                <span>Assign Teacher to Subject</span>
            </a>
        </li>
        
    </ul>
</div>