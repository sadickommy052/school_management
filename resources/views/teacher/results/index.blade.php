@extends('layouts.teacher')

@section('title', 'Class Results')
@section('page-title', 'Class Results')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-bar me-2"></i>Class Results
                </h5>
            </div>
            <div class="card-body">
                <!-- Class Results Form -->
                <div class="row g-3">
                    <div class="col-12">
                        <h6 class="mb-3"><i class="fas fa-users me-2 text-primary"></i>View Class Results</h6>
                    </div>
                    <form action="{{ route('teacher.results.class') }}" method="GET" class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Select Class</label>
                            <select name="class_id" class="form-select" required>
                                <option value="">-- Select Class --</option>
                                @if(isset($classes) && $classes->count() > 0)
                                    @foreach($classes as $class)
                                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                            {{ $class->form ?? '' }} {{ $class->stream ?? '' }}
                                            @if(isset($classTeacherOf) && $classTeacherOf->contains('id', $class->id))
                                                <span class="badge bg-primary">Class Teacher</span>
                                            @endif
                                        </option>
                                    @endforeach
                                @else
                                    <option value="">No classes available</option>
                                @endif
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Select Term</label>
                            <select name="term_id" class="form-select" required>
                                <option value="">-- Select Term --</option>
                                @if(isset($terms) && $terms->count() > 0)
                                    @foreach($terms as $term)
                                        <option value="{{ $term->id }}" {{ request('term_id') == $term->id ? 'selected' : '' }}>
                                            {{ $term->name }}
                                        </option>
                                    @endforeach
                                @else
                                    <option value="">No terms available</option>
                                @endif
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Academic Year</label>
                            <select name="academic_year_id" class="form-select" required>
                                <option value="">-- Select Year --</option>
                                @if(isset($academicYears) && $academicYears->count() > 0)
                                    @foreach($academicYears as $year)
                                        <option value="{{ $year->id }}" {{ request('academic_year_id') == $year->id ? 'selected' : '' }}>
                                            {{ $year->name }}
                                            @if($year->is_current)
                                                <span class="badge bg-success">Current</span>
                                            @endif
                                        </option>
                                    @endforeach
                                @else
                                    <option value="">No academic years available</option>
                                @endif
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search me-1"></i> View Results
                            </button>
                        </div>
                    </form>
                </div>

                <hr>

                <!-- Student Results -->
                <div class="row mt-3">
                    <div class="col-12">
                        <h6 class="mb-3"><i class="fas fa-user-graduate me-2 text-info"></i>View Student Results</h6>
                    </div>
                    <form action="{{ route('teacher.results.student') }}" method="GET" class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Select Student</label>
                            <select name="student_id" class="form-select" required>
                                <option value="">-- Select Student --</option>
                                @if(isset($classes) && $classes->count() > 0)
                                    @foreach($classes as $class)
                                        @php
                                            $students = $class->students ?? collect();
                                        @endphp
                                        @if($students->count() > 0)
                                            <optgroup label="{{ $class->form ?? '' }} {{ $class->stream ?? '' }}">
                                                @foreach($students as $student)
                                                    <option value="{{ $student->id }}" {{ request('student_id') == $student->id ? 'selected' : '' }}>
                                                        {{ $student->full_name }} ({{ $student->admission_number }})
                                                    </option>
                                                @endforeach
                                            </optgroup>
                                        @endif
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Academic Year</label>
                            <select name="academic_year_id" class="form-select" required>
                                <option value="">-- Select Year --</option>
                                @if(isset($academicYears) && $academicYears->count() > 0)
                                    @foreach($academicYears as $year)
                                        <option value="{{ $year->id }}" {{ request('academic_year_id') == $year->id ? 'selected' : '' }}>
                                            {{ $year->name }}
                                            @if($year->is_current)
                                                <span class="badge bg-success">Current</span>
                                            @endif
                                        </option>
                                    @endforeach
                                @else
                                    <option value="">No academic years available</option>
                                @endif
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Select Term</label>
                            <select name="term_id" class="form-select">
                                <option value="">-- All Terms --</option>
                                @if(isset($terms) && $terms->count() > 0)
                                    @foreach($terms as $term)
                                        <option value="{{ $term->id }}" {{ request('term_id') == $term->id ? 'selected' : '' }}>
                                            {{ $term->name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-info w-100">
                                <i class="fas fa-eye me-1"></i> View Student
                            </button>
                        </div>
                    </form>
                </div>

                <hr>

                <!-- Print Results -->
                <div class="row mt-3">
                    <div class="col-12">
                        <h6 class="mb-3"><i class="fas fa-print me-2 text-success"></i>Print Results</h6>
                    </div>
                    <form action="{{ route('teacher.results.print') }}" method="GET" target="_blank" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Select Class</label>
                            <select name="class_id" class="form-select" required>
                                <option value="">-- Class --</option>
                                @if(isset($classes) && $classes->count() > 0)
                                    @foreach($classes as $class)
                                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                            {{ $class->form ?? '' }} {{ $class->stream ?? '' }}
                                            @if(isset($classTeacherOf) && $classTeacherOf->contains('id', $class->id))
                                                <span class="badge bg-primary">Class Teacher</span>
                                            @endif
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Select Term</label>
                            <select name="term_id" class="form-select" required>
                                <option value="">-- Term --</option>
                                @if(isset($terms) && $terms->count() > 0)
                                    @foreach($terms as $term)
                                        <option value="{{ $term->id }}" {{ request('term_id') == $term->id ? 'selected' : '' }}>
                                            {{ $term->name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Academic Year</label>
                            <select name="academic_year_id" class="form-select" required>
                                <option value="">-- Year --</option>
                                @if(isset($academicYears) && $academicYears->count() > 0)
                                    @foreach($academicYears as $year)
                                        <option value="{{ $year->id }}" {{ request('academic_year_id') == $year->id ? 'selected' : '' }}>
                                            {{ $year->name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-success w-100">
                                <i class="fas fa-print me-1"></i> Print Results
                            </button>
                        </div>
                    </form>
                </div>

                <!-- No Classes Message -->
                @if(!isset($classes) || $classes->count() == 0)
                <div class="alert alert-warning mt-4">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    You are not assigned to any class as a class teacher or subject teacher.
                </div>
                @endif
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
        background: #fff;
        border-bottom: 1px solid #f0f0f0;
        padding: 15px 20px;
        border-radius: 12px 12px 0 0 !important;
    }
    .form-label {
        font-weight: 600;
        font-size: 0.9rem;
        color: #2c3e50;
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
    optgroup {
        font-weight: 600;
        color: #2c3e50;
    }
    optgroup option {
        font-weight: normal;
        padding-left: 10px;
    }
    hr {
        margin: 20px 0;
        border-color: #e9ecef;
    }
    .alert-warning {
        background: #fff3cd;
        border-color: #ffc107;
        color: #856404;
        border-radius: 8px;
    }
    .btn {
        border-radius: 8px;
        padding: 10px 15px;
        font-weight: 500;
    }
    .btn-primary {
        background: #3498db;
        border: none;
    }
    .btn-primary:hover {
        background: #2980b9;
    }
    .btn-info {
        background: #17a2b8;
        border: none;
        color: #fff;
    }
    .btn-info:hover {
        background: #138496;
    }
    .btn-success {
        background: #28a745;
        border: none;
    }
    .btn-success:hover {
        background: #218838;
    }
    .badge {
        font-weight: 500;
        padding: 4px 8px;
        font-size: 0.7rem;
    }
</style>
@endpush
@endsection