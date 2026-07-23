@extends('layouts.teacher')

@section('title', 'Import Marks')
@section('page-title', 'Import Marks from CSV')

@section('content')
<div class="row">
    <div class="col-md-10 mx-auto">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-file-csv me-2"></i>Import Student Marks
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

                @if(session('warning'))
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        {!! session('warning') !!}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>How it works:</strong>
                    <ol class="mb-0 mt-2">
                        <li>Select <strong>Class</strong>, <strong>Term</strong> and <strong>Academic Year</strong></li>
                        <li>Click <strong>"Download Template"</strong> to get CSV with all students and subjects</li>
                        <li>Enter marks (0-100) for each subject in the CSV file</li>
                        <li>Upload the file back to save marks</li>
                    </ol>
                </div>

                @if($assignedClasses->count() == 0)
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        You are not assigned to any class. Please contact the administrator.
                    </div>
                @endif

                <form action="{{ route('teacher.import.upload') }}" method="POST" enctype="multipart/form-data" id="importForm">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="class_id" class="form-label">Class <span class="text-danger">*</span></label>
                            <select name="class_id" id="class_id" class="form-select @error('class_id') is-invalid @enderror" required>
                                <option value="">-- Select Class --</option>
                                @foreach($assignedClasses as $class)
                                    <option value="{{ $class->id }}" {{ old('class_id') == $class->id ? 'selected' : '' }}>
                                        Form {{ $class->form }} {{ $class->stream }}
                                        @if($class->class_teacher_id == auth()->id())
                                            <span class="badge bg-primary">My Class</span>
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('class_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label for="term_id" class="form-label">Term <span class="text-danger">*</span></label>
                            <select name="term_id" id="term_id" class="form-select @error('term_id') is-invalid @enderror" required>
                                <option value="">-- Select Term --</option>
                                @foreach($terms as $term)
                                    <option value="{{ $term->id }}" {{ old('term_id') == $term->id ? 'selected' : '' }}>
                                        {{ $term->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('term_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label for="academic_year_id" class="form-label">Academic Year <span class="text-danger">*</span></label>
                            <select name="academic_year_id" id="academic_year_id" class="form-select @error('academic_year_id') is-invalid @enderror" required>
                                <option value="">-- Select Year --</option>
                                @foreach($academicYears as $year)
                                    <option value="{{ $year->id }}" {{ old('academic_year_id') == $year->id ? 'selected' : '' }}>
                                        {{ $year->name }}
                                        @if($year->is_current)
                                            <span class="badge bg-success">Current</span>
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('academic_year_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="col-md-2 mb-3 d-flex align-items-end">
                            <button type="submit" formaction="{{ route('teacher.import.download') }}" class="btn btn-primary w-100" id="downloadBtn" {{ $assignedClasses->count() == 0 ? 'disabled' : '' }}>
                                <i class="fas fa-download me-1"></i>Template
                            </button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="file" class="form-label">Upload CSV File <span class="text-danger">*</span></label>
                        <input type="file" name="file" id="file" class="form-control @error('file') is-invalid @enderror" accept=".csv" required>
                        @error('file')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        <small class="text-muted">Supported: .csv (Max 10MB)</small>
                    </div>

                    <div id="fileInfo" class="mb-3" style="display: none;">
                        <div class="alert alert-secondary">
                            <i class="fas fa-file-csv me-2"></i>
                            <span id="fileName">No file selected</span>
                            <span class="badge bg-info" id="fileSize"></span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success w-100" id="uploadBtn" {{ $assignedClasses->count() == 0 ? 'disabled' : '' }}>
                        <i class="fas fa-upload me-2"></i>Upload & Save Marks
                    </button>
                </form>

                <div class="alert alert-warning mt-3">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Notes:</strong>
                    <ul class="mb-0 mt-1">
                        <li>Marks must be between <strong>0 and 100</strong></li>
                        <li>Leave blank for subjects with no marks</li>
                        <li>Admission numbers must exist in the system</li>
                        <li>You can only import for classes you are assigned to</li>
                        <li>Existing marks will be updated, new marks will be created</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fileInput = document.getElementById('file');
        const fileInfo = document.getElementById('fileInfo');
        const fileName = document.getElementById('fileName');
        const fileSize = document.getElementById('fileSize');

        fileInput.addEventListener('change', function() {
            if (this.files.length > 0) {
                const file = this.files[0];
                fileInfo.style.display = 'block';
                fileName.textContent = file.name;
                
                const sizeInKB = (file.size / 1024).toFixed(2);
                const sizeInMB = (file.size / (1024 * 1024)).toFixed(2);
                fileSize.textContent = sizeInMB > 1 ? sizeInMB + ' MB' : sizeInKB + ' KB';
            } else {
                fileInfo.style.display = 'none';
            }
        });

        document.getElementById('importForm').addEventListener('submit', function(e) {
            const classId = document.getElementById('class_id').value;
            const termId = document.getElementById('term_id').value;
            const academicYearId = document.getElementById('academic_year_id').value;
            const file = document.getElementById('file').files[0];

            if (!classId || !termId || !academicYearId) {
                e.preventDefault();
                alert('Please select class, term, and academic year.');
                return false;
            }

            if (!file) {
                e.preventDefault();
                alert('Please select a file to upload.');
                return false;
            }

            if (file.size > 10 * 1024 * 1024) {
                e.preventDefault();
                alert('File size exceeds 10MB limit.');
                return false;
            }

            const uploadBtn = document.getElementById('uploadBtn');
            uploadBtn.disabled = true;
            uploadBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Uploading...';
        });

        document.getElementById('downloadBtn').addEventListener('click', function(e) {
            const classId = document.getElementById('class_id').value;
            const termId = document.getElementById('term_id').value;
            const academicYearId = document.getElementById('academic_year_id').value;

            if (!classId || !termId || !academicYearId) {
                e.preventDefault();
                alert('Please select class, term, and academic year first.');
                return false;
            }

            const form = document.getElementById('importForm');
            form.action = '{{ route("teacher.import.download") }}';
            form.submit();
            form.action = '{{ route("teacher.import.upload") }}';
        });
    });
</script>
@endpush

@push('styles')
<style>
    .card {
        border: none;
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
        border-radius: 12px;
    }
    .card-header {
        border-radius: 12px 12px 0 0 !important;
    }
    .alert {
        border-radius: 10px;
    }
    .form-select, .form-control {
        border-radius: 8px;
        border: 1px solid #e0e0e0;
        padding: 10px 15px;
    }
    .form-select:focus, .form-control:focus {
        border-color: #4e8df5;
        box-shadow: 0 0 0 0.2rem rgba(78, 141, 245, 0.15);
    }
    .btn {
        border-radius: 8px;
        padding: 10px 20px;
        font-weight: 500;
    }
</style>
@endpush
@endsection