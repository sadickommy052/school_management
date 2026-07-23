@extends('layouts.teacher')

@section('title', 'Teacher Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row">
    <!-- Statistics Cards -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stat-card primary">
            <div class="stat-card-body">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-title">My Students</div>
                    <div class="stat-value">{{ $totalStudents ?? 0 }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stat-card success">
            <div class="stat-card-body">
                <div class="stat-icon">
                    <i class="fas fa-book"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-title">My Subjects</div>
                    <div class="stat-value">{{ $totalSubjects ?? 0 }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stat-card info">
            <div class="stat-card-body">
                <div class="stat-icon">
                    <i class="fas fa-school"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-title">My Classes</div>
                    <div class="stat-value">{{ $totalClasses ?? 0 }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stat-card warning">
            <div class="stat-card-body">
                <div class="stat-icon">
                    <i class="fas fa-edit"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-title">Total Marks</div>
                    <div class="stat-value">{{ $totalMarks ?? 0 }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Class Teacher Section -->
@if($isClassTeacher && $classTeacherOf)
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card border-primary">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-user-tie me-2"></i>Class Teacher: {{ $classTeacherOf->form }} {{ $classTeacherOf->stream }}
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-1"><strong>Total Students:</strong> {{ $classStudents->count() }}</p>
                        <p class="mb-0"><strong>Academic Year:</strong> {{ $classTeacherOf->academicYear->name ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <a href="{{ route('admin.classes.show', $classTeacherOf) }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-eye me-1"></i>View Class
                        </a>
                        <a href="{{ route('teacher.marks.index') }}?class_id={{ $classTeacherOf->id }}" class="btn btn-outline-success btn-sm">
                            <i class="fas fa-edit me-1"></i>Enter Marks
                        </a>
                    </div>
                </div>
                
                @if($classStudents->count() > 0)
                    <div class="table-responsive mt-3">
                        <table class="table table-hover table-sm">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Admission No.</th>
                                    <th>Student Name</th>
                                    <th>Gender</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($classStudents->take(5) as $student)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $student->admission_number }}</td>
                                    <td>{{ $student->full_name }}</td>
                                    <td>{{ $student->gender }}</td>
                                    <td>
                                        <span class="badge bg-{{ $student->is_active ? 'success' : 'danger' }}">
                                            {{ $student->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @if($classStudents->count() > 5)
                            <div class="text-center">
                                <a href="{{ route('admin.classes.show', $classTeacherOf) }}" class="btn btn-sm btn-link">View All {{ $classStudents->count() }} Students</a>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="text-center text-muted py-3">
                        <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                        No students enrolled in this class yet.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endif

<!-- Subject Teaching Assignments -->
@if($assignments->count() > 0)
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-book-open me-2"></i>My Subject Assignments
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($assignments->groupBy('subject_id') as $subjectId => $subjectAssignments)
                        @php
                            $subject = $subjectAssignments->first()->subject;
                            $classes = $subjectAssignments->pluck('class')->unique();
                        @endphp
                        <div class="col-md-4 mb-3">
                            <div class="card h-100 border-{{ $subject->is_active ? 'success' : 'secondary' }}">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <i class="fas fa-book text-primary me-2"></i>
                                        {{ $subject->name }}
                                    </h6>
                                    <p class="card-text small">
                                        <strong>Classes:</strong>
                                        @foreach($classes as $class)
                                            <span class="badge bg-info me-1">{{ $class->form }} {{ $class->stream }}</span>
                                        @endforeach
                                    </p>
                                    <a href="{{ route('teacher.marks.index') }}?subject_id={{ $subject->id }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-edit me-1"></i>Manage Marks
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Quick Actions -->
@if($assignments->count() > 0 || $isClassTeacher)
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card">
                
            
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Recent Marks -->
@if(isset($recentMarks) && $recentMarks->count() > 0)
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-clock me-2"></i>Recent Marks Entered
                </h5>
                <a href="{{ route('teacher.marks.index') }}" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Subject</th>
                                <th>Class</th>
                                <th>Score</th>
                                <th>Grade</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentMarks as $mark)
                            <tr>
                                <td>{{ $mark->student->full_name ?? 'N/A' }}</td>
                                <td>{{ $mark->subject->name ?? 'N/A' }}</td>
                                <td>{{ $mark->class->form ?? '' }} {{ $mark->class->stream ?? '' }}</td>
                                <td>{{ $mark->total_score ?? 0 }}%</td>
                                <td>
                                    <span class="badge grade-{{ $mark->grade }}">
                                        {{ $mark->grade ?? 'N/A' }}
                                    </span>
                                </td>
                                <td>{{ $mark->created_at->format('d/m/Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

@push('styles')
<style>
    .stat-card {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        height: 100%;
        transition: all 0.3s ease;
        border-left: 4px solid;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }
    
    .stat-card .stat-card-body {
        display: flex;
        align-items: center;
    }
    
    .stat-card .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-right: 15px;
        flex-shrink: 0;
    }
    
    .stat-card.primary .stat-icon {
        background: rgba(102, 126, 234, 0.1);
        color: #667eea;
    }
    .stat-card.primary { border-color: #667eea; }
    
    .stat-card.success .stat-icon {
        background: rgba(46, 204, 113, 0.1);
        color: #2ecc71;
    }
    .stat-card.success { border-color: #2ecc71; }
    
    .stat-card.info .stat-icon {
        background: rgba(52, 152, 219, 0.1);
        color: #3498db;
    }
    .stat-card.info { border-color: #3498db; }
    
    .stat-card.warning .stat-icon {
        background: rgba(243, 156, 18, 0.1);
        color: #f39c12;
    }
    .stat-card.warning { border-color: #f39c12; }
    
    .stat-card .stat-info {
        flex: 1;
    }
    
    .stat-card .stat-title {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #6c757d;
    }
    
    .stat-card .stat-value {
        font-size: 1.8rem;
        font-weight: 700;
        color: #2c3e50;
    }
    
    .btn.w-100 {
        border-radius: 10px;
        transition: all 0.3s ease;
    }
    
    .btn.w-100:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    
    .card.border-primary {
        border: 2px solid #667eea !important;
    }
    
    .grade-A { background: #28a745; color: #fff; }
    .grade-B { background: #5bc0de; color: #fff; }
    .grade-C { background: #ffc107; color: #000; }
    .grade-D { background: #fd7e14; color: #fff; }
    .grade-E { background: #6c757d; color: #fff; }
    .grade-F { background: #dc3545; color: #fff; }
    
    .card {
        border: none;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        border-radius: 12px;
    }
    
    .card-header {
        background: #fff;
        border-bottom: 1px solid #f0f0f0;
        padding: 15px 20px;
        border-radius: 12px 12px 0 0 !important;
    }
    
    .card-title {
        font-weight: 600;
        color: #2c3e50;
    }
</style>
@endpush
@endsection
