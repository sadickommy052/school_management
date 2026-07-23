@extends('layouts.dashboard')

@section('title', 'Class Details')
@section('page-title', 'Class Details')

@section('content')
<div class="row">
    <div class="col-md-12">
        <!-- Class Header Card -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <div class="class-icon me-3 bg-primary text-white">
                                <i class="fas fa-school"></i>
                            </div>
                            <div>
                                <h4 class="mb-0">{{ $class->form }} {{ $class->stream }}</h4>
                                <p class="text-muted mb-0">
                                    <i class="fas fa-user-tie me-1"></i>
                                    Class Teacher: {{ $class->classTeacher->name ?? 'Not Assigned' }}
                                </p>
                                <p class="text-muted mb-0">
                                    <i class="fas fa-users me-1"></i>
                                    Total Students: {{ $class->students->count() }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <span class="badge bg-{{ $class->is_active ? 'success' : 'danger' }} p-2">
                            {{ $class->is_active ? 'Active' : 'Inactive' }}
                        </span>
                        <div class="mt-2">
                            <a href="{{ route('admin.classes.edit', $class) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit me-1"></i>Edit
                            </a>
                            <form action="{{ route('admin.classes.destroy', $class) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this class?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash me-1"></i>Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Students List Card -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-users me-2"></i>Students in this Class
                    <span class="badge bg-primary ms-2">{{ $class->students->count() }}</span>
                </h5>
                <a href="{{ route('admin.students.create') }}?class_id={{ $class->id }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-user-plus me-1"></i>Add New Student
                </a>
            </div>
            <div class="card-body">
                @if($class->students->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Admission No.</th>
                                    <th>Student Name</th>
                                    <th>Gender</th>
                                    <th>Guardian</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($class->students as $student)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <span class="fw-bold">{{ $student->admission_number }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="student-avatar me-2 bg-info text-white">
                                                {{ substr($student->full_name, 0, 1) }}
                                            </div>
                                            {{ $student->full_name }}
                                        </div>
                                    </td>
                                    <td>{{ $student->gender }}</td>
                                    <td>{{ $student->guardian_name }}</td>
                                    <td>
                                        <span class="badge bg-{{ $student->is_active ? 'success' : 'danger' }}">
                                            {{ $student->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.students.show', $student) }}" class="btn btn-sm btn-info" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.students.destroy', $student) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this student?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Delete">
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
                    <div class="mt-3">
                        {{ $class->students->links() ?? '' }}
                    </div>
                @else
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-inbox fa-4x mb-3 d-block text-muted"></i>
                        <p class="mb-2">No students enrolled in this class yet.</p>
                        <a href="{{ route('admin.students.create') }}?class_id={{ $class->id }}" class="btn btn-primary">
                            <i class="fas fa-user-plus me-1"></i>Add First Student
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Back Button -->
        <div class="mt-3">
            <a href="{{ route('admin.classes.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i>Back to Classes
            </a>
        </div>
    </div>
</div>

@push('styles')
<style>
    .class-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        flex-shrink: 0;
    }
    
    .student-avatar {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 0.9rem;
        flex-shrink: 0;
    }
    
    .btn-group .btn {
        padding: 0.2rem 0.5rem;
    }
</style>
@endpush
@endsection
