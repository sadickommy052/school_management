@extends('layouts.teacher')

@section('title', 'Class Details')
@section('page-title', $class->form . ' ' . $class->stream)

@section('content')
<div class="row">
    <div class="col-md-12">
        <!-- Class Header Card -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <div class="class-icon me-3 bg-{{ $isClassTeacher ? 'primary' : 'success' }} text-white">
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
                                    Total Students: {{ $students->count() }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <span class="badge bg-{{ $class->is_active ? 'success' : 'danger' }} p-2">
                            {{ $class->is_active ? 'Active' : 'Inactive' }}
                        </span>
                        <div class="mt-2">
                            @if($isClassTeacher)
                                <a href="{{ route('teacher.classes.add-student-form', $class) }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-user-plus me-1"></i>Add Student
                                </a>
                            @endif
                            <a href="{{ route('teacher.classes.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left me-1"></i>Back
                            </a>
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
                    <span class="badge bg-primary ms-2">{{ $students->count() }}</span>
                </h5>
                @if($isClassTeacher)
                    <a href="{{ route('teacher.classes.add-student-form', $class) }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-user-plus me-1"></i>Add New Student
                    </a>
                @endif
            </div>
            <div class="card-body">
                @if($students->count() > 0)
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
                                    @if($isClassTeacher)
                                        <th>Actions</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($students as $student)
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
                                    @if($isClassTeacher)
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.students.show', $student) }}" class="btn btn-sm btn-info" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-sm btn-warning" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('teacher.classes.remove-student', [$class, $student]) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to remove this student from the class?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Remove from class">
                                                        <i class="fas fa-user-minus"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-inbox fa-4x mb-3 d-block text-muted"></i>
                        <p class="mb-2">No students enrolled in this class yet.</p>
                        @if($isClassTeacher)
                            <a href="{{ route('teacher.classes.add-student-form', $class) }}" class="btn btn-primary">
                                <i class="fas fa-user-plus me-1"></i>Add First Student
                            </a>
                        @endif
                    </div>
                @endif
            </div>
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
