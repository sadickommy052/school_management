@extends('layouts.' . auth()->user()->role)

@section('title', 'My Profile')
@section('page-title', 'My Profile')
@section('page-subtitle', 'Update your account information')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page">Profile</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <!-- Profile Card -->
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="fas fa-user-circle me-2 text-primary"></i>Profile Information
                </h6>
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

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        Please fix the following errors:
                        <ul class="mb-0 mt-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form action="{{ route(auth()->user()->role . '.profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <!-- User Information -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                   id="phone" name="phone" value="{{ old('phone', $user->phone ?? $student->phone ?? '') }}">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="role" class="form-label">Role</label>
                            <input type="text" class="form-control" value="{{ ucfirst($user->role) }}" disabled>
                            <small class="text-muted">Role cannot be changed</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea class="form-control @error('address') is-invalid @enderror" 
                                  id="address" name="address" rows="2">{{ old('address', $user->address ?? $student->address ?? '') }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Student Specific Fields -->
                    @if(auth()->user()->role == 'student' && isset($student))
                        <hr>
                        <h6 class="mb-3">Guardian Information</h6>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="guardian_name" class="form-label">Guardian Name</label>
                                <input type="text" class="form-control @error('guardian_name') is-invalid @enderror" 
                                       id="guardian_name" name="guardian_name" value="{{ old('guardian_name', $student->guardian_name ?? '') }}">
                                @error('guardian_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="guardian_phone" class="form-label">Guardian Phone</label>
                                <input type="text" class="form-control @error('guardian_phone') is-invalid @enderror" 
                                       id="guardian_phone" name="guardian_phone" value="{{ old('guardian_phone', $student->guardian_phone ?? '') }}">
                                @error('guardian_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="guardian_email" class="form-label">Guardian Email</label>
                            <input type="email" class="form-control @error('guardian_email') is-invalid @enderror" 
                                   id="guardian_email" name="guardian_email" value="{{ old('guardian_email', $student->guardian_email ?? '') }}">
                            @error('guardian_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif

                    <!-- Change Password -->
                    <hr>
                    <h6 class="mb-3">Change Password (Optional)</h6>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">New Password</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                               id="password" name="password" placeholder="Leave blank to keep current password">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Confirm New Password</label>
                        <input type="password" class="form-control" 
                               id="password_confirmation" name="password_confirmation" placeholder="Confirm new password">
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route(auth()->user()->role . '.dashboard') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Update Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Additional Information Card -->
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="fas fa-info-circle me-2 text-info"></i>Account Information
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <small class="text-muted d-block">Account Created</small>
                        <span class="fw-bold">{{ $user->created_at->format('d M Y, h:i A') }}</span>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted d-block">Last Updated</small>
                        <span class="fw-bold">{{ $user->updated_at->format('d M Y, h:i A') }}</span>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted d-block">Account Status</small>
                        <span class="badge bg-success">Active</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Student Specific Additional Info -->
        @if(auth()->user()->role == 'student' && isset($student))
            <div class="card mt-4">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-graduation-cap me-2 text-primary"></i>Student Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <small class="text-muted d-block">Admission Number</small>
                            <span class="fw-bold">{{ $student->admission_number ?? 'N/A' }}</span>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">Class</small>
                            <span class="fw-bold">{{ $student->class->name ?? $student->class->form . ' ' . $student->class->stream ?? 'N/A' }}</span>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">Status</small>
                            <span class="badge bg-{{ $student->is_active ? 'success' : 'danger' }}">
                                {{ $student->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Teacher Specific Additional Info -->
        @if(auth()->user()->role == 'teacher' && isset($teacherInfo))
            <div class="card mt-4">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-chalkboard-teacher me-2 text-success"></i>Teacher Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <small class="text-muted d-block">Subjects Taught</small>
                            <span class="fw-bold">{{ $teacherInfo->subjects->count() ?? 0 }}</span>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted d-block">Status</small>
                            <span class="badge bg-{{ $teacherInfo->is_active ? 'success' : 'danger' }}">
                                {{ $teacherInfo->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
    .card {
        border: none;
        box-shadow: 0 0 20px rgba(0,0,0,0.05);
        border-radius: 12px;
    }
    
    .card-header {
        background: #fff;
        border-bottom: 1px solid #e9ecef;
        padding: 1rem 1.5rem;
        border-radius: 12px 12px 0 0 !important;
    }
    
    .card-body {
        padding: 1.5rem;
    }
    
    .form-label {
        font-weight: 500;
        font-size: 0.9rem;
        color: #4a5568;
    }
    
    .form-control {
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        padding: 0.6rem 1rem;
    }
    
    .form-control:focus {
        border-color: #4e8df5;
        box-shadow: 0 0 0 3px rgba(78, 141, 245, 0.1);
    }
    
    .form-control:disabled {
        background: #f8f9fa;
        cursor: not-allowed;
    }
    
    .btn {
        padding: 0.6rem 1.5rem;
        font-weight: 500;
        border-radius: 8px;
    }
    
    .btn-primary {
        background: #4e8df5;
        border: none;
        transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
        background: #3a7bd5;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(78, 141, 245, 0.3);
    }
    
    .btn-secondary {
        background: #e9ecef;
        border: none;
        color: #4a5568;
        transition: all 0.3s ease;
    }
    
    .btn-secondary:hover {
        background: #dee2e6;
        color: #2d3748;
    }
    
    .badge {
        padding: 5px 12px;
        font-weight: 500;
    }
    
    .text-danger {
        color: #dc3545 !important;
    }
    
    hr {
        margin: 1.5rem 0;
        opacity: 0.1;
    }
    
    .text-muted {
        font-size: 0.8rem;
    }
</style>
@endpush
