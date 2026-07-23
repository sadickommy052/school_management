@extends('layouts.teacher')

@section('title', 'Reports')
@section('page-title', 'Reports')

@section('content')
<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-users me-2"></i>Class Report
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('teacher.reports.class') }}" method="GET">
                    <div class="mb-3">
                        <label for="class_id" class="form-label">Select Class <span class="text-danger">*</span></label>
                        <select name="class_id" id="class_id" class="form-select" required>
                            <option value="">Select Class</option>
                            @foreach($classes ?? [] as $class)
                                <option value="{{ $class->id }}">{{ $class->form }} {{ $class->stream }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="term_id" class="form-label">Term <span class="text-danger">*</span></label>
                        <select name="term_id" id="term_id" class="form-select" required>
                            <option value="">Select Term</option>
                            <option value="1">Term 1</option>
                            <option value="2">Term 2</option>
                            <option value="3">Term 3</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="academic_year_id" class="form-label">Academic Year <span class="text-danger">*</span></label>
                        <select name="academic_year_id" id="academic_year_id" class="form-select" required>
                            <option value="">Select Year</option>
                            @foreach($academicYears ?? [] as $year)
                                <option value="{{ $year->id }}">{{ $year->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-file-alt me-2"></i>Generate Class Report
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-book me-2"></i>Subject Report
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('teacher.reports.subject') }}" method="GET">
                    <div class="mb-3">
                        <label for="subject_id" class="form-label">Select Subject <span class="text-danger">*</span></label>
                        <select name="subject_id" id="subject_id" class="form-select" required>
                            <option value="">Select Subject</option>
                            @foreach($subjects ?? [] as $subject)
                                <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="class_id" class="form-label">Select Class <span class="text-danger">*</span></label>
                        <select name="class_id" id="class_id" class="form-select" required>
                            <option value="">Select Class</option>
                            @foreach($classes ?? [] as $class)
                                <option value="{{ $class->id }}">{{ $class->form }} {{ $class->stream }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="term_id" class="form-label">Term <span class="text-danger">*</span></label>
                        <select name="term_id" id="term_id" class="form-select" required>
                            <option value="">Select Term</option>
                            <option value="1">Term 1</option>
                            <option value="2">Term 2</option>
                            <option value="3">Term 3</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="academic_year_id" class="form-label">Academic Year <span class="text-danger">*</span></label>
                        <select name="academic_year_id" id="academic_year_id" class="form-select" required>
                            <option value="">Select Year</option>
                            @foreach($academicYears ?? [] as $year)
                                <option value="{{ $year->id }}">{{ $year->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-file-alt me-2"></i>Generate Subject Report
                    </button>
                </form>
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
    .card-title {
        font-weight: 600;
        color: #2c3e50;
    }
</style>
@endpush
@endsection
