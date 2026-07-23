@extends('layouts.dashboard')

@section('title', 'Teacher Details')
@section('page-title', 'Teacher Details')

@section('content')
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="profile-avatar mx-auto">
                    <i class="fas fa-user-circle"></i>
                </div>
                <h5 class="mt-3 mb-1">{{ $teacher->name }}</h5>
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
                        <small class="text-muted">Member Since</small>
                        <div class="fw-bold">{{ $teacher->created_at->format('d M Y') }}</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="fas fa-info-circle me-2"></i>Contact Information
                </h6>
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <small class="text-muted d-block">Phone</small>
                    <div>{{ $teacher->phone ?? 'N/A' }}</div>
                </div>
                <div>
                    <small class="text-muted d-block">Address</small>
                    <div>{{ $teacher->address ?? 'N/A' }}</div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="fas fa-book me-2"></i>Assigned Subjects & Classes
                </h6>
            </div>
            <div class="card-body">
                @if($teacher->teacherSubjects->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Subject</th>
                                    <th>Class</th>
                                    <th>Academic Year</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($teacher->teacherSubjects as $assignment)
                                <tr>
                                    <td>{{ $assignment->subject->name ?? 'N/A' }}</td>
                                    <td>{{ $assignment->class->form ?? '' }} {{ $assignment->class->stream ?? '' }}</td>
                                    <td>{{ $assignment->academicYear->name ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge bg-{{ $assignment->is_active ? 'success' : 'danger' }}">
                                            {{ $assignment->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                        No subjects or classes assigned yet.
                    </div>
                @endif
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="fas fa-edit me-2"></i>Recent Marks Entered
                </h6>
            </div>
            <div class="card-body">
                @if($teacher->marks->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Subject</th>
                                    <th>Score</th>
                                    <th>Grade</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($teacher->marks->take(5) as $mark)
                                <tr>
                                    <td>{{ $mark->student->full_name ?? 'N/A' }}</td>
                                    <td>{{ $mark->subject->name ?? 'N/A' }}</td>
                                    <td>{{ $mark->total_score ?? 0 }}%</td>
                                    <td>
                                        <span class="badge grade-{{ $mark->grade }}">
                                            {{ $mark->grade ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td>{{ $mark->created_at->format('d M Y') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                        No marks entered yet.
                    </div>
                @endif
            </div>
        </div>
        
        <div class="mt-3 d-flex justify-content-between">
            <a href="{{ route('admin.teachers.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i>Back to List
            </a>
            <div>
                <a href="{{ route('admin.teachers.edit', $teacher) }}" class="btn btn-warning">
                    <i class="fas fa-edit me-1"></i>Edit
                </a>
                <form action="{{ route('admin.teachers.destroy', $teacher) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this teacher?')">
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

@push('styles')
<style>
    .profile-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 4rem;
        color: #fff;
    }
    
    .grade-A { background: #28a745; color: #fff; }
    .grade-B { background: #5bc0de; color: #fff; }
    .grade-C { background: #ffc107; color: #000; }
    .grade-D { background: #fd7e14; color: #fff; }
    .grade-E { background: #6c757d; color: #fff; }
    .grade-F { background: #dc3545; color: #fff; }
</style>
@endpush
@endsection
