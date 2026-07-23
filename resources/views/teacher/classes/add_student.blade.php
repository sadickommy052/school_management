@extends('layouts.teacher')

@section('title', 'Add Student to Class')
@section('page-title', 'Add Student to ' . $class->form . ' ' . $class->stream)

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-user-plus me-2"></i>Add Student to {{ $class->form }} {{ $class->stream }}
                </h5>
            </div>
            <div class="card-body">
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Admission Number:</strong> Will be auto-generated as <code>STU/001</code>, <code>STU/002</code>, etc.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>

                <form action="{{ route('teacher.classes.add-student', $class) }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="full_name" class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('full_name') is-invalid @enderror" 
                                   id="full_name" 
                                   name="full_name" 
                                   value="{{ old('full_name') }}"
                                   placeholder="Enter student's full name"
                                   required>
                            @error('full_name')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="gender" class="form-label">Gender <span class="text-danger">*</span></label>
                            <select class="form-control @error('gender') is-invalid @enderror" 
                                    id="gender" 
                                    name="gender" 
                                    required>
                                <option value="">Select Gender</option>
                                <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                            </select>
                            @error('gender')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="date_of_birth" class="form-label">Date of Birth <span class="text-danger">*</span></label>
                            <input type="date" 
                                   class="form-control @error('date_of_birth') is-invalid @enderror" 
                                   id="date_of_birth" 
                                   name="date_of_birth" 
                                   value="{{ old('date_of_birth') }}"
                                   required>
                            @error('date_of_birth')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="academic_year_id" class="form-label">Academic Year <span class="text-danger">*</span></label>
                            <select class="form-control @error('academic_year_id') is-invalid @enderror" 
                                    id="academic_year_id" 
                                    name="academic_year_id" 
                                    required>
                                <option value="">Select Academic Year</option>
                                @foreach($academicYears as $year)
                                    <option value="{{ $year->id }}" 
                                            {{ old('academic_year_id') == $year->id ? 'selected' : '' }}
                                            data-start="{{ $year->start_date }}"
                                            data-end="{{ $year->end_date }}">
                                        {{ $year->name }}
                                        @if($year->is_current)
                                            <span class="badge bg-success">Current</span>
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('academic_year_id')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="enrollment_date" class="form-label">Enrollment Date <span class="text-danger">*</span></label>
                            <input type="date" 
                                   class="form-control @error('enrollment_date') is-invalid @enderror" 
                                   id="enrollment_date" 
                                   name="enrollment_date" 
                                   value="{{ old('enrollment_date', date('Y-m-d')) }}"
                                   required>
                            @error('enrollment_date')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="guardian_name" class="form-label">Guardian Name <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('guardian_name') is-invalid @enderror" 
                                   id="guardian_name" 
                                   name="guardian_name" 
                                   value="{{ old('guardian_name') }}"
                                   placeholder="Guardian's full name"
                                   required>
                            @error('guardian_name')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="guardian_phone" class="form-label">Guardian Phone <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('guardian_phone') is-invalid @enderror" 
                                   id="guardian_phone" 
                                   name="guardian_phone" 
                                   value="{{ old('guardian_phone') }}"
                                   placeholder="e.g., 0712345678"
                                   required>
                            @error('guardian_phone')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="guardian_email" class="form-label">Guardian Email</label>
                            <input type="email" 
                                   class="form-control @error('guardian_email') is-invalid @enderror" 
                                   id="guardian_email" 
                                   name="guardian_email" 
                                   value="{{ old('guardian_email') }}"
                                   placeholder="Guardian's email">
                            @error('guardian_email')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea class="form-control @error('address') is-invalid @enderror" 
                                  id="address" 
                                  name="address" 
                                  rows="2"
                                  placeholder="Enter student's address">{{ old('address') }}</textarea>
                        @error('address')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('teacher.classes.show', $class) }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Back to Class
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Add Student
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-fill enrollment date when academic year is selected
        const academicYearSelect = document.getElementById('academic_year_id');
        const enrollmentDateInput = document.getElementById('enrollment_date');
        
        if (academicYearSelect) {
            academicYearSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                if (selectedOption && selectedOption.dataset.start) {
                    // Set enrollment date to the start of academic year
                    enrollmentDateInput.value = selectedOption.dataset.start;
                }
            });
        }
    });
</script>
@endpush
@endsection
