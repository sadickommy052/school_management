@extends('layouts.teacher')

@section('title', 'Marks Management')
@section('page-title', 'Marks Management')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-edit me-2"></i>Marks Management
                </h5>
            </div>
            <div class="card-body">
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
                        {!! session('error') !!}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="row">
                    <!-- Import Marks Card -->
                    <div class="col-md-6 mb-4">
                        <div class="card bg-light h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-file-import fa-3x text-primary mb-3"></i>
                                <h5>Import Marks</h5>
                                <p class="text-muted">Upload Excel or CSV file with marks</p>
                                <ul class="text-start text-muted small">
                                    <li>Supported: .xlsx, .xls, .csv</li>
                                    <li>Format: admission_number, student_name, subject1, subject2, ...</li>
                                    <li>Max file size: 10MB</li>
                                </ul>
                                <a href="{{ route('teacher.excel.upload') }}" class="btn btn-primary mt-2">
                                    <i class="fas fa-upload me-2"></i>Go to Import
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Export Marks Card -->
                    <div class="col-md-6 mb-4">
                        <div class="card bg-light h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-file-export fa-3x text-success mb-3"></i>
                                <h5>Export Marks</h5>
                                <p class="text-muted">Download marks as Excel or CSV file</p>
                                <ul class="text-start text-muted small">
                                    <li>Export as Excel (.xlsx)</li>
                                    <li>Each student in one row</li>
                                    <li>Each subject in its own column</li>
                                    <li>Includes Total, Average, Grade, Remarks</li>
                                </ul>
                                <a href="{{ route('teacher.excel.upload') }}" class="btn btn-success mt-2">
                                    <i class="fas fa-download me-2"></i>Go to Export
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Export Form -->
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-success text-white">
                                <h6 class="card-title mb-0">
                                    <i class="fas fa-file-excel me-2"></i>Quick Export Marks
                                </h6>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('teacher.excel.export-results') }}" method="GET" target="_blank" class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label">Select Class</label>
                                        <select name="class_id" class="form-select" required>
                                            <option value="">-- Class --</option>
                                            @if(isset($assignedClasses) && $assignedClasses->count() > 0)
                                                @foreach($assignedClasses as $class)
                                                    <option value="{{ $class->id }}">
                                                        {{ $class->form }} {{ $class->stream }}
                                                        @if($class->class_teacher_id == auth()->id())
                                                            <span class="badge bg-primary">My Class</span>
                                                        @endif
                                                    </option>
                                                @endforeach
                                            @else
                                                <option value="">No classes assigned</option>
                                            @endif
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Select Term</label>
                                        <select name="term_id" class="form-select" required>
                                            <option value="">-- Term --</option>
                                            @foreach($terms as $term)
                                                <option value="{{ $term->id }}">{{ $term->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Academic Year</label>
                                        <select name="academic_year_id" class="form-select" required>
                                            <option value="">-- Year --</option>
                                            @foreach($academicYears as $year)
                                                <option value="{{ $year->id }}">{{ $year->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3 d-flex align-items-end">
                                        <button type="submit" class="btn btn-success w-100" {{ (isset($assignedClasses) && $assignedClasses->count() > 0) ? '' : 'disabled' }}>
                                            <i class="fas fa-file-excel me-2"></i>Export Excel
                                        </button>
                                    </div>
                                </form>
                                @if(isset($assignedClasses) && $assignedClasses->count() == 0)
                                    <div class="alert alert-warning mt-3 mb-0">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        You are not assigned to any class. Contact administrator.
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Your Assigned Subjects -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-info text-white">
                                <h6 class="card-title mb-0">
                                    <i class="fas fa-book me-2"></i>Your Assigned Subjects
                                </h6>
                            </div>
                            <div class="card-body">
                                @if(isset($assignedSubjects) && $assignedSubjects->count() > 0)
                                    <div class="row">
                                        @foreach($assignedSubjects as $subject)
                                            <div class="col-md-3 mb-2">
                                                <div class="card bg-light">
                                                    <div class="card-body py-2">
                                                        <i class="fas fa-book text-primary me-2"></i>
                                                        <strong>{{ $subject->name }}</strong>
                                                        <br>
                                                        <small class="text-muted">
                                                            Classes: 
                                                            @php
                                                                $classes = \App\Models\ClassModel::whereHas('teacherSubjects', function($query) use ($subject) {
                                                                    $query->where('subject_id', $subject->id)
                                                                          ->where('user_id', auth()->id())
                                                                          ->where('is_active', true);
                                                                })->get();
                                                            @endphp
                                                            @foreach($classes as $class)
                                                                <span class="badge bg-secondary">{{ $class->form }} {{ $class->stream }}</span>
                                                            @endforeach
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center text-muted py-3">
                                        <i class="fas fa-inbox me-2"></i>
                                        No subjects assigned to you yet.
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Your Assigned Classes -->
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-success text-white">
                                <h6 class="card-title mb-0">
                                    <i class="fas fa-school me-2"></i>Your Assigned Classes
                                </h6>
                            </div>
                            <div class="card-body">
                                @if(isset($assignedClasses) && $assignedClasses->count() > 0)
                                    <div class="row">
                                        @foreach($assignedClasses as $class)
                                            <div class="col-md-3 mb-2">
                                                <div class="card bg-light">
                                                    <div class="card-body py-2">
                                                        <i class="fas fa-school text-success me-2"></i>
                                                        <strong>{{ $class->form }} {{ $class->stream }}</strong>
                                                        <br>
                                                        <small class="text-muted">
                                                            @if($class->class_teacher_id == auth()->id())
                                                                <span class="badge bg-primary">Class Teacher</span>
                                                            @endif
                                                            @php
                                                                $subjectCount = \App\Models\Subject::whereHas('teacherSubjects', function($query) use ($class) {
                                                                    $query->where('class_id', $class->id)
                                                                          ->where('user_id', auth()->id())
                                                                          ->where('is_active', true);
                                                                })->count();
                                                            @endphp
                                                            <span class="badge bg-info">{{ $subjectCount }} Subjects</span>
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center text-muted py-3">
                                        <i class="fas fa-inbox me-2"></i>
                                        No classes assigned to you yet.
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .card {
        border: none;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        border-radius: 12px;
    }
    .card-header {
        border-radius: 12px 12px 0 0 !important;
        padding: 15px 20px;
    }
    .card-body {
        padding: 20px;
    }
    .bg-light {
        background: #f8f9fa !important;
    }
    .form-select {
        border-radius: 8px;
        border: 1px solid #e9ecef;
        padding: 10px 15px;
    }
    .form-select:focus {
        border-color: #3498db;
        box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
    }
    .btn {
        border-radius: 8px;
        padding: 10px 20px;
        font-weight: 500;
    }
    .badge {
        font-weight: 500;
        padding: 4px 8px;
        font-size: 0.7rem;
    }
    .alert {
        border-radius: 8px;
    }
    .h-100 {
        height: 100%;
    }
    ul {
        padding-left: 20px;
    }
</style>
@endpush
@endsection