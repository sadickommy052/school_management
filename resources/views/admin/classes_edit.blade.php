@extends('layouts.dashboard')

@section('title', 'Edit Class')
@section('page-title', 'Edit Class')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-edit me-2"></i>Edit Class: {{ $class->form }} {{ $class->stream }}
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.classes.update', $class) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="form" class="form-label">Form <span class="text-danger">*</span></label>
                            <select class="form-control @error('form') is-invalid @enderror" 
                                    id="form" 
                                    name="form" 
                                    required>
                                <option value="">Select Form</option>
                                <option value="Form 1" {{ old('form', $class->form) == 'Form 1' ? 'selected' : '' }}>Form 1</option>
                                <option value="Form 2" {{ old('form', $class->form) == 'Form 2' ? 'selected' : '' }}>Form 2</option>
                                <option value="Form 3" {{ old('form', $class->form) == 'Form 3' ? 'selected' : '' }}>Form 3</option>
                                <option value="Form 4" {{ old('form', $class->form) == 'Form 4' ? 'selected' : '' }}>Form 4</option>
                            </select>
                            @error('form')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="stream" class="form-label">Stream <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('stream') is-invalid @enderror" 
                                   id="stream" 
                                   name="stream" 
                                   value="{{ old('stream', $class->stream) }}"
                                   placeholder="e.g., East, West, Science"
                                   required>
                            @error('stream')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="class_teacher_id" class="form-label">Class Teacher</label>
                            <select class="form-control @error('class_teacher_id') is-invalid @enderror" 
                                    id="class_teacher_id" 
                                    name="class_teacher_id">
                                <option value="">Select Class Teacher</option>
                                @foreach($teachers ?? [] as $teacher)
                                    <option value="{{ $teacher->id }}" {{ old('class_teacher_id', $class->class_teacher_id) == $teacher->id ? 'selected' : '' }}>
                                        {{ $teacher->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('class_teacher_id')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="academic_year_id" class="form-label">Academic Year</label>
                            <select class="form-control @error('academic_year_id') is-invalid @enderror" 
                                    id="academic_year_id" 
                                    name="academic_year_id">
                                <option value="">Select Academic Year</option>
                                @foreach($academicYears ?? [] as $year)
                                    <option value="{{ $year->id }}" {{ old('academic_year_id', $class->academic_year_id) == $year->id ? 'selected' : '' }}>
                                        {{ $year->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('academic_year_id')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" 
                                   {{ old('is_active', $class->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Active</label>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.classes.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Back
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Update Class
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
