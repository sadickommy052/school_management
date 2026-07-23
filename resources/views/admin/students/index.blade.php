@extends('layouts.dashboard')

@section('title', 'Manage Students')
@section('page-title', 'Students Management')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-user-graduate me-2"></i>All Students
                    <span class="badge bg-primary ms-2">{{ $students->total() }}</span>
                </h5>
                <div>
                    <a href="{{ route('admin.students.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-1"></i>Add Student
                    </a>
                    <div class="btn-group ms-1" role="group">
                        <a href="{{ route('admin.students.export', array_merge(request()->except(['page']), ['format' => 'csv'])) }}" class="btn btn-success btn-sm">
                            <i class="fas fa-file-csv me-1"></i>CSV
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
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

                <!-- Search and Filter -->
                <div class="search-section">
                    <form action="{{ route('admin.students.index') }}" method="GET" id="filterForm">
                        <div class="row g-2 mb-2">
                            <div class="col-md-5">
                                <div class="input-group">
                                    <span class="input-group-text bg-primary text-white">
                                        <i class="fas fa-search"></i>
                                    </span>
                                    <input type="text" 
                                           name="search" 
                                           id="searchInput"
                                           class="form-control" 
                                           placeholder="Search by name, admission number, guardian name, phone..." 
                                           value="{{ request('search') }}"
                                           autocomplete="off">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-search"></i> Search
                                    </button>
                                    @if(request('search'))
                                        <a href="{{ route('admin.students.index', array_merge(request()->except(['search']))) }}" 
                                           class="btn btn-secondary" title="Clear search">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    @endif
                                </div>
                                @if(request('search'))
                                    <small class="text-muted mt-1 d-block">
                                        <i class="fas fa-info-circle"></i> 
                                        Showing results for: <strong>"{{ request('search') }}"</strong>
                                        <span class="badge bg-info ms-2">{{ $students->total() }} found</span>
                                    </small>
                                @endif
                            </div>
                            <div class="col-md-2">
                                <select name="class_id" class="form-select" id="classFilter">
                                    <option value="">All Classes</option>
                                    @foreach($classes ?? [] as $class)
                                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                            {{ $class->form }} {{ $class->stream }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select name="gender" class="form-select" id="genderFilter">
                                    <option value="">All Genders</option>
                                    <option value="Male" {{ request('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ request('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                    <option value="Other" {{ request('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select name="status" class="form-select" id="statusFilter">
                                    <option value="">All Status</option>
                                    <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                            <div class="col-md-1">
                                <a href="{{ route('admin.students.index') }}" class="btn btn-secondary w-100" title="Reset All Filters">
                                    <i class="fas fa-undo"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Advanced Filters -->
                        <div class="row">
                            <div class="col-12">
                                <a class="text-muted text-decoration-none" data-bs-toggle="collapse" href="#advancedFilters" role="button">
                                    <i class="fas fa-chevron-down"></i> Advanced Filters
                                </a>
                            </div>
                        </div>

                        <div class="collapse mt-2" id="advancedFilters">
                            <div class="card card-body bg-light">
                                <div class="row g-2">
                                    <div class="col-md-4">
                                        <label class="form-label small">Date From</label>
                                        <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small">Date To</label>
                                        <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small">Per Page</label>
                                        <select name="per_page" class="form-select" id="perPage">
                                            <option value="15" {{ request('per_page') == 15 ? 'selected' : '' }}>15</option>
                                            <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                                            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                            <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-filter me-1"></i>Apply Filters
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Active Filters Summary -->
                @php
                    $hasFilters = request()->hasAny(['search', 'class_id', 'gender', 'status', 'date_from', 'date_to']);
                @endphp
                
                @if($hasFilters)
                    <div class="mt-3 mb-2">
                        <small class="text-muted">Active filters:</small>
                        @if(request('search'))
                            <span class="badge bg-info ms-1">
                                <i class="fas fa-search me-1"></i>
                                "{{ request('search') }}"
                                <a href="{{ route('admin.students.index', array_merge(request()->except(['search']))) }}" class="text-white ms-1">
                                    <i class="fas fa-times"></i>
                                </a>
                            </span>
                        @endif
                        @if(request('class_id'))
                            <span class="badge bg-primary ms-1">
                                <i class="fas fa-graduation-cap me-1"></i>
                                @php
                                    $selectedClass = $classes->where('id', request('class_id'))->first();
                                @endphp
                                {{ $selectedClass->form ?? '' }} {{ $selectedClass->stream ?? '' }}
                                <a href="{{ route('admin.students.index', array_merge(request()->except(['class_id']))) }}" class="text-white ms-1">
                                    <i class="fas fa-times"></i>
                                </a>
                            </span>
                        @endif
                        @if(request('gender'))
                            <span class="badge bg-secondary ms-1">
                                <i class="fas fa-venus-mars me-1"></i>
                                {{ request('gender') }}
                                <a href="{{ route('admin.students.index', array_merge(request()->except(['gender']))) }}" class="text-white ms-1">
                                    <i class="fas fa-times"></i>
                                </a>
                            </span>
                        @endif
                        @if(request()->has('status') && request('status') !== '')
                            <span class="badge bg-{{ request('status') == '1' ? 'success' : 'danger' }} ms-1">
                                <i class="fas fa-circle me-1"></i>
                                {{ request('status') == '1' ? 'Active' : 'Inactive' }}
                                <a href="{{ route('admin.students.index', array_merge(request()->except(['status']))) }}" class="text-white ms-1">
                                    <i class="fas fa-times"></i>
                                </a>
                            </span>
                        @endif
                        @if(request('date_from'))
                            <span class="badge bg-warning text-dark ms-1">
                                <i class="fas fa-calendar me-1"></i>
                                From: {{ date('M d, Y', strtotime(request('date_from'))) }}
                                <a href="{{ route('admin.students.index', array_merge(request()->except(['date_from']))) }}" class="text-dark ms-1">
                                    <i class="fas fa-times"></i>
                                </a>
                            </span>
                        @endif
                        @if(request('date_to'))
                            <span class="badge bg-warning text-dark ms-1">
                                <i class="fas fa-calendar me-1"></i>
                                To: {{ date('M d, Y', strtotime(request('date_to'))) }}
                                <a href="{{ route('admin.students.index', array_merge(request()->except(['date_to']))) }}" class="text-dark ms-1">
                                    <i class="fas fa-times"></i>
                                </a>
                            </span>
                        @endif
                        <a href="{{ route('admin.students.index') }}" class="badge bg-danger ms-1 text-decoration-none">
                            <i class="fas fa-undo me-1"></i>Clear All
                        </a>
                    </div>
                @endif

                <!-- Results Count -->
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <small class="text-muted">
                            Showing {{ $students->firstItem() ?? 0 }} - {{ $students->lastItem() ?? 0 }} of {{ $students->total() }} students
                        </small>
                    </div>
                    <div>
                        <small class="text-muted">
                            <i class="fas fa-clock me-1"></i>
                            Found in {{ number_format(microtime(true) - LARAVEL_START, 2) }} seconds
                        </small>
                    </div>
                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead class="table-light">
                            <tr>
                                <th>
                                    <a href="{{ route('admin.students.index', array_merge(request()->except(['sort', 'direction']), ['sort' => 'id', 'direction' => request('sort') == 'id' && request('direction') == 'asc' ? 'desc' : 'asc'])) }}" 
                                       class="text-decoration-none text-dark d-flex align-items-center">
                                        #
                                        @if(request('sort') == 'id')
                                            <i class="fas fa-sort-{{ request('direction') == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                        @else
                                            <i class="fas fa-sort text-muted ms-1"></i>
                                        @endif
                                    </a>
                                </th>
                                <th>
                                    <a href="{{ route('admin.students.index', array_merge(request()->except(['sort', 'direction']), ['sort' => 'admission_number', 'direction' => request('sort') == 'admission_number' && request('direction') == 'asc' ? 'desc' : 'asc'])) }}" 
                                       class="text-decoration-none text-dark d-flex align-items-center">
                                        Admission No.
                                        @if(request('sort') == 'admission_number')
                                            <i class="fas fa-sort-{{ request('direction') == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                        @else
                                            <i class="fas fa-sort text-muted ms-1"></i>
                                        @endif
                                    </a>
                                </th>
                                <th>
                                    <a href="{{ route('admin.students.index', array_merge(request()->except(['sort', 'direction']), ['sort' => 'full_name', 'direction' => request('sort') == 'full_name' && request('direction') == 'asc' ? 'desc' : 'asc'])) }}" 
                                       class="text-decoration-none text-dark d-flex align-items-center">
                                        Full Name
                                        @if(request('sort') == 'full_name')
                                            <i class="fas fa-sort-{{ request('direction') == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                        @else
                                            <i class="fas fa-sort text-muted ms-1"></i>
                                        @endif
                                    </a>
                                </th>
                                <th>
                                    <a href="{{ route('admin.students.index', array_merge(request()->except(['sort', 'direction']), ['sort' => 'class_id', 'direction' => request('sort') == 'class_id' && request('direction') == 'asc' ? 'desc' : 'asc'])) }}" 
                                       class="text-decoration-none text-dark d-flex align-items-center">
                                        Class
                                        @if(request('sort') == 'class_id')
                                            <i class="fas fa-sort-{{ request('direction') == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                        @else
                                            <i class="fas fa-sort text-muted ms-1"></i>
                                        @endif
                                    </a>
                                </th>
                                <th>Gender</th>
                                <th>Guardian</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($students as $student)
                            <tr>
                                <td>{{ $students->firstItem() + $loop->index }}</td>
                                <td><strong>{{ $student->admission_number }}</strong></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle me-2 bg-primary text-white">
                                            {{ substr($student->full_name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div>{{ $student->full_name }}</div>
                                            @if(request('search') && stripos($student->full_name, request('search')) !== false)
                                                <span class="badge bg-info">Matched</span>
                                            @endif
                                            @if($student->nationality)
                                                <small class="text-muted ms-1">{{ $student->nationality }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($student->class)
                                        {{ $student->class->form }} {{ $student->class->stream }}
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    @if($student->gender == 'Male')
                                        <span class="badge bg-info">Male</span>
                                    @elseif($student->gender == 'Female')
                                        <span class="badge bg-danger">Female</span>
                                    @else
                                        <span class="badge bg-secondary">Other</span>
                                    @endif
                                </td>
                                <td>
                                    <div>
                                        <small class="d-block">{{ $student->guardian_name ?? 'N/A' }}</small>
                                        <small class="text-muted">{{ $student->guardian_phone ?? '' }}</small>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $student->is_active ? 'success' : 'danger' }}">
                                        {{ $student->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('admin.students.show', $student) }}" class="btn btn-info" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        
                                        <!-- Activate/Deactivate Button -->
                                        @if($student->is_active)
                                            <form action="{{ route('admin.students.deactivate', $student) }}" method="POST" class="d-inline" 
                                                  onsubmit="return confirm('Are you sure you want to deactivate this student?')">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-warning" title="Deactivate">
                                                    <i class="fas fa-user-slash"></i>
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('admin.students.activate', $student) }}" method="POST" class="d-inline" 
                                                  onsubmit="return confirm('Are you sure you want to activate this student?')">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-success" title="Activate">
                                                    <i class="fas fa-user-check"></i>
                                                </button>
                                            </form>
                                        @endif
                                        
                                        <form action="{{ route('admin.students.destroy', $student) }}" method="POST" class="d-inline" 
                                              onsubmit="return confirm('Are you sure you want to delete this student?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <i class="fas fa-search fa-3x text-muted mb-3 d-block"></i>
                                    <h5 class="text-muted">No students found</h5>
                                    <p class="text-muted">Try adjusting your search criteria or filters</p>
                                    <a href="{{ route('admin.students.index') }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-undo me-1"></i>Clear All Filters
                                    </a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        <small class="text-muted">
                            Showing {{ $students->firstItem() ?? 0 }} to {{ $students->lastItem() ?? 0 }} of {{ $students->total() }} entries
                        </small>
                    </div>
                    <div>
                        {{ $students->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .avatar-circle {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 1.1rem;
        flex-shrink: 0;
    }
    .btn-group .btn {
        padding: 0.25rem 0.5rem;
    }
    .table th a {
        color: #212529;
        text-decoration: none;
    }
    .table th a:hover {
        color: #0d6efd;
    }
    .table th a i {
        font-size: 0.8rem;
    }
    .badge a {
        text-decoration: none;
    }
    .badge a:hover {
        opacity: 0.8;
    }
    .search-section {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 15px;
    }
    .search-section .input-group-text {
        border-radius: 0;
    }
    .search-section .input-group .form-control {
        border-radius: 0;
    }
    .search-section .input-group .btn {
        border-radius: 0;
    }
    .table-hover tbody tr:hover {
        background-color: rgba(13, 110, 253, 0.05);
    }
    /* Tooltip styles */
    .btn-group .btn {
        position: relative;
    }
    .btn-group .btn:hover::after {
        content: attr(title);
        position: absolute;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%);
        background: #333;
        color: #fff;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 11px;
        white-space: nowrap;
        margin-bottom: 5px;
        z-index: 1000;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterForm = document.getElementById('filterForm');
        const classFilter = document.getElementById('classFilter');
        const genderFilter = document.getElementById('genderFilter');
        const statusFilter = document.getElementById('statusFilter');
        const perPage = document.getElementById('perPage');

        function autoSubmit() {
            filterForm.submit();
        }

        if (classFilter) classFilter.addEventListener('change', autoSubmit);
        if (genderFilter) genderFilter.addEventListener('change', autoSubmit);
        if (statusFilter) statusFilter.addEventListener('change', autoSubmit);
        if (perPage) perPage.addEventListener('change', autoSubmit);

        // Search with debounce
        const searchInput = document.getElementById('searchInput');
        let searchTimeout;

        if (searchInput) {
            searchInput.addEventListener('keyup', function(e) {
                clearTimeout(searchTimeout);
                if (e.key === 'Enter') {
                    filterForm.submit();
                }
            });

            // Keyboard shortcut: Ctrl+/ to focus search
            document.addEventListener('keydown', function(e) {
                if ((e.ctrlKey || e.metaKey) && e.key === '/') {
                    e.preventDefault();
                    searchInput.focus();
                    searchInput.select();
                }
            });
        }

        // Auto-submit on date change
        document.querySelectorAll('input[type="date"]').forEach(function(input) {
            input.addEventListener('change', function() {
                filterForm.submit();
            });
        });
    });
</script>
@endpush
@endsection