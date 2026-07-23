@extends('layouts.teacher')

@section('title', 'Import Marks')
@section('page-title', 'Import Marks - ' . $class->form . ' ' . $class->stream)

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-file-import me-2"></i>Import Marks
                </h5>
            </div>
            <div class="card-body">
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Instructions:</strong>
                    <ol class="mb-0 mt-2">
                        <li>Select Class, Term and Academic Year</li>
                        <li>Download the template</li>
                        <li>Fill in marks (0-100) for each subject</li>
                        <li>Upload the completed file</li>
                    </ol>
                </div>

                <form action="{{ route('teacher.marks.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="class_id" value="{{ $class->id }}">
                    <input type="hidden" name="term_id" value="{{ $term->id }}">
                    <input type="hidden" name="academic_year_id" value="{{ $academicYear->id }}">
                    
                    <div class="mb-3">
                        <label for="file" class="form-label">Excel File <span class="text-danger">*</span></label>
                        <input type="file" name="file" id="file" class="form-control" accept=".xlsx,.xls,.csv" required>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-upload me-2"></i>Upload
                        </button>
                        <a href="{{ route('teacher.marks.export') }}?class_id={{ $class->id }}&term_id={{ $term->id }}&academic_year_id={{ $academicYear->id }}" 
                           class="btn btn-primary">
                            <i class="fas fa-download me-2"></i>Download Template
                        </a>
                        <a href="{{ route('teacher.marks.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
