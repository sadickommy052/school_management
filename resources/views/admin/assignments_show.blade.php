@extends('layouts.dashboard')

@section('title', 'Teacher Assignment Details')
@section('page-title', 'Teacher Assignment Details')

@section('content')
<div class="row">
    <!-- Teacher Profile -->
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="teacher-avatar-lg bg-primary text-white mx-auto">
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
                        <small class="text-muted">Phone</small>
                        <div class="fw-bold">{{ $teacher->phone ?? 'N/A' }}</div>
                    </div>
                    <div class="col-6">
                        <small class="text-muted">Total Subjects</small>
                        <div class="fw-bold text-primary">{{ $teacher->teacherSubjects->pluck('subject_id')->unique()->count() }}</div>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-12">
                        <small class="text-muted">Total Assignments</small>
                        <div class="fw-bold">{{ $teacher->teacherSubjects->count() }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="fas fa-arrow-left me-2"></i>Actions
                </h6>
            </div>
            <div class="card-body">
                <a href="{{ route('admin.assignments.index') }}" class="btn btn-secondary w-100">
                    <i class="fas fa-arrow-left me-1"></i>Back to Teachers
                </a>
            </div>
        </div>
    </div>

    <!-- Assignments List -->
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
                    <!-- Summary by Subject -->
                    <div class="mb-4">
                        <h6><i class="fas fa-chart-pie me-2"></i>Summary by Subject</h6>
                        <div class="row">
                            @foreach($groupedAssignments as $subjectId => $assignments)
                                @php
                                    $subject = $assignments->first()->subject;
                                    $classes = $assignments->pluck('class');
                                @endphp
                                <div class="col-md-6 mb-2">
                                    <div class="card bg-light">
                                        <div class="card-body py-2">
                                            <strong><i class="fas fa-book text-primary me-1"></i> {{ $subject->name }}</strong>
                                            <br>
                                            <small class="text-muted">
                                                Classes: 
                                                @foreach($classes as $class)
                                                    <span class="badge bg-secondary">Form {{ $class->form }} {{ $class->stream }}</span>
                                                @endforeach
                                            </small>
                                            <br>
                                            <small class="text-muted">
                                                <i class="fas fa-calendar me-1"></i>
                                                {{ $assignments->first()->academicYear->name ?? 'N/A' }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Detailed Table -->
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
                                @foreach($teacher->teacherSubjects as $assignment)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ $assignment->subject->name ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">Form {{ $assignment->class->form ?? '' }} {{ $assignment->class->stream ?? '' }}</span>
                                    </td>
                                    <td>{{ $assignment->academicYear->name ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge bg-{{ $assignment->is_active ? 'success' : 'danger' }}">
                                            {{ $assignment->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.assignments.edit', $assignment->id) }}" class="btn btn-sm btn-warning" title="Edit Assignment">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.assignments.destroy', $assignment->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to remove this assignment?')">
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
                        No subjects assigned to this teacher.
                    </div>
                @endif
            </div>
        </div>

        <!-- Statistics -->
        <div class="row mt-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body text-center">
                        <h3>{{ $teacher->teacherSubjects->count() }}</h3>
                        <p class="mb-0">Total Assignments</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body text-center">
                        <h3>{{ $teacher->teacherSubjects->where('is_active', true)->count() }}</h3>
                        <p class="mb-0">Active Assignments</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body text-center">
                        <h3>{{ $teacher->teacherSubjects->pluck('subject_id')->unique()->count() }}</h3>
                        <p class="mb-0">Unique Subjects</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body text-center">
                        <h3>{{ $teacher->teacherSubjects->pluck('class_id')->unique()->count() }}</h3>
                        <p class="mb-0">Unique Classes</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .teacher-avatar-lg {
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
</style>
@endpush
@endsection