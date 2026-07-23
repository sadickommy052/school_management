@extends('layouts.dashboard')

@section('title', 'Teacher Details')
@section('page-title', 'Teacher Details')

@section('content')
<div class="row">
    <!-- Teacher Profile Card -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="profile-avatar mx-auto bg-primary text-white">
                    {{ substr($teacher->name, 0, 1) }}
                </div>
                <h4 class="mt-3 mb-1">{{ $teacher->name }}</h4>
                <p class="text-muted">{{ $teacher->email }}</p>
                <span class="badge bg-{{ $teacher->is_active ? 'success' : 'danger' }}">
                    {{ $teacher->is_active ? 'Active' : 'Inactive' }}
                </span>
                <hr>
                <div class="row">
                    <div class="col-6">
                        <small class="text-muted">Role</small>
                        <div class="fw-bold">{{ ucfirst($teacher->role) }}</div>
                    </div>
                    <div class="col-6">
                        <small class="text-muted">Phone</small>
                        <div class="fw-bold">{{ $teacher->phone ?? 'N/A' }}</div>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-12">
                        <small class="text-muted">Address</small>
                        <div class="fw-bold">{{ $teacher->address ?? 'N/A' }}</div>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-6">
                        <small class="text-muted">Total Subjects</small>
                        <div class="fw-bold text-primary">{{ $teacher->teacherSubjects->count() }}</div>
                    </div>
                    <div class="col-6">
                        <small class="text-muted">Member Since</small>
                        <div class="fw-bold">{{ $teacher->created_at->format('d M Y') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="fas fa-arrow-left me-2"></i>Actions
                </h6>
            </div>
            <div class="card-body">
                <a href="{{ route('admin.assignments.index') }}" class="btn btn-secondary w-100 mb-2">
                    <i class="fas fa-arrow-left me-1"></i>Back to Assignments
                </a>
                <a href="{{ route('admin.teachers.edit', $teacher) }}" class="btn btn-warning w-100">
                    <i class="fas fa-edit me-1"></i>Edit Teacher
                </a>
            </div>
        </div>
    </div>

    <!-- Teacher's Assigned Subjects and Classes -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="fas fa-book me-2"></i>Assigned Subjects & Classes
                    <span class="badge bg-primary ms-2">{{ $teacher->teacherSubjects->count() }}</span>
                </h6>
            </div>
            <div class="card-body">
                @if($teacher->teacherSubjects->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Subject</th>
                                    <th>Class</th>
                                    <th>Academic Year</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($teacher->teacherSubjects as $index => $assignment)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ $assignment->subject->name ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $assignment->class->form ?? '' }} {{ $assignment->class->stream ?? '' }}</span>
                                    </td>
                                    <td>{{ $assignment->academicYear->name ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge bg-{{ $assignment->is_active ? 'success' : 'danger' }}">
                                            {{ $assignment->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.assignments.show', $assignment) }}" class="btn btn-sm btn-info" title="View Assignment">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.assignments.edit', $assignment) }}" class="btn btn-sm btn-warning" title="Edit Assignment">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.assignments.destroy', $assignment) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to remove this assignment?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Remove Assignment">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                        No subjects assigned to this teacher yet.
                    </div>
                @endif
            </div>
        </div>

        <!-- Summary Statistics -->
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card bg-primary text-white">
                    <div class="card-body text-center">
                        <h3>{{ $teacher->teacherSubjects->count() }}</h3>
                        <p class="mb-0">Total Assignments</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white">
                    <div class="card-body text-center">
                        <h3>{{ $teacher->teacherSubjects->where('is_active', true)->count() }}</h3>
                        <p class="mb-0">Active Assignments</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-info text-white">
                    <div class="card-body text-center">
                        <h3>{{ $teacher->teacherSubjects->pluck('subject_id')->unique()->count() }}</h3>
                        <p class="mb-0">Unique Subjects</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .profile-avatar {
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
