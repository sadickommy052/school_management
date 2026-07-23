@extends('layouts.teacher')

@section('title', 'Import Class Marks')
@section('page-title', 'Import Marks - ' . $class->form . ' ' . $class->stream)

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-file-upload me-2"></i>
                    Import Class Marks - {{ $class->form }} {{ $class->stream }}
                </h5>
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

                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Instructions:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Download the Excel file with all students and subjects</li>
                        <li>Fill in the marks for each subject (CA, Mid, End)</li>
                        <li>Upload the completed file back</li>
                        <li>All subjects for the class will be included</li>
                    </ul>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <i class="fas fa-download fa-2x text-primary mb-2"></i>
                                <h6>Download Class Excel</h6>
                                <p class="text-muted small">
                                    Contains all students and subjects for {{ $class->form }} {{ $class->stream }}
                                </p>
                                <a href="{{ route('teacher.marks.export-class') }}?class_id={{ $request->class_id }}&term_id={{ $request->term_id }}&academic_year_id={{ $request->academic_year_id }}" 
                                   class="btn btn-primary">
                                    <i class="fas fa-download me-1"></i>Download Excel
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <i class="fas fa-upload fa-2x text-success mb-2"></i>
                                <h6>Upload Completed Excel</h6>
                                <p class="text-muted small">Upload the file after filling marks</p>
                                <form action="{{ route('teacher.marks.import-class') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="class_id" value="{{ $request->class_id }}">
                                    <input type="hidden" name="term_id" value="{{ $request->term_id }}">
                                    <input type="hidden" name="academic_year_id" value="{{ $request->academic_year_id }}">
                                    <div class="mb-2">
                                        <input type="file" name="file" class="form-control form-control-sm" accept=".xlsx,.xls,.csv" required>
                                    </div>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-upload me-1"></i>Upload
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Important Notes:</strong>
                    <ul class="mb-0 mt-1">
                        <li><strong>Column Headers:</strong> Use the format from the downloaded file</li>
                        <li><strong>admission_number:</strong> Must match existing students</li>
                        <li><strong>student_name:</strong> Must match existing students</li>
                        <li><strong>CA (Continuous Assessment):</strong> 0 - 30 marks</li>
                        <li><strong>Mid (Mid Term):</strong> 0 - 30 marks</li>
                        <li><strong>End (End Term):</strong> 0 - 40 marks</li>
                        <li><strong>Leave blank for no marks</strong></li>
                        <li><strong>DO NOT:</strong> Change column headers or delete columns</li>
                    </ul>
                </div>

                <div class="mt-3">
                    <a href="{{ route('teacher.marks.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Back
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
