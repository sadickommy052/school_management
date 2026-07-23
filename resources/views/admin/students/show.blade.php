@extends('layouts.dashboard')

@section('title', 'Student Details')
@section('page-title', 'Student Details')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="student-avatar bg-primary text-white mx-auto">
                    {{ substr($student->full_name, 0, 1) }}
                </div>
                <h4 class="mt-3 mb-1">{{ $student->full_name }}</h4>
                <p class="text-muted">{{ $student->admission_number }}</p>
                <span class="badge bg-{{ $student->is_active ? 'success' : 'danger' }}">
                    {{ $student->is_active ? 'Active' : 'Inactive' }}
                </span>
                <hr>
                <div class="row">
                    <div class="col-6">
                        <small class="text-muted">Gender</small>
                        <div class="fw-bold">{{ $student->gender }}</div>
                    </div>
                    <div class="col-6">
                        <small class="text-muted">Age</small>
                        <div class="fw-bold">{{ $student->date_of_birth->age }} years</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="fas fa-info-circle me-2"></i>Student Information
                </h6>
            </div>
            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-md-4"><strong>Admission Number:</strong></div>
                    <div class="col-md-8">{{ $student->admission_number }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-4"><strong>Full Name:</strong></div>
                    <div class="col-md-8">{{ $student->full_name }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-4"><strong>Gender:</strong></div>
                    <div class="col-md-8">{{ $student->gender }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-4"><strong>Date of Birth:</strong></div>
                    <div class="col-md-8">{{ $student->date_of_birth->format('d M Y') }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-4"><strong>Class:</strong></div>
                    <div class="col-md-8">{{ $student->class->form ?? '' }} {{ $student->class->stream ?? '' }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-4"><strong>Guardian:</strong></div>
                    <div class="col-md-8">{{ $student->guardian_name }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-4"><strong>Guardian Phone:</strong></div>
                    <div class="col-md-8">{{ $student->guardian_phone }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-4"><strong>Guardian Email:</strong></div>
                    <div class="col-md-8">{{ $student->guardian_email ?? 'N/A' }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-4"><strong>Address:</strong></div>
                    <div class="col-md-8">{{ $student->address ?? 'N/A' }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-4"><strong>Enrollment Date:</strong></div>
                    <div class="col-md-8">{{ $student->enrollment_date->format('d M Y') }}</div>
                </div>
                
                <hr>
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.students.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Back
                    </a>
                    <div>
                        <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-1"></i>Edit
                        </a>
                        <form action="{{ route('admin.students.destroy', $student) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this student?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash me-1"></i>Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .student-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        font-weight: 700;
        margin: 0 auto;
    }
</style>
@endpush
@endsection
