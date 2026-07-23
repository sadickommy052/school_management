@extends('layouts.teacher')

@section('title', 'My Classes')
@section('page-title', 'My Classes')

@section('content')
<div class="row">
    @if($classTeacherOf)
        <div class="col-md-6 mb-4">
            <div class="card border-primary">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user-tie me-2"></i>My Class (Class Teacher)
                    </h5>
                </div>
                <div class="card-body">
                    <div class="text-center py-3">
                        <h3>{{ $classTeacherOf->form }} {{ $classTeacherOf->stream }}</h3>
                        <p class="text-muted">
                            <i class="fas fa-users me-1"></i>
                            {{ $classTeacherOf->students->count() }} Students
                        </p>
                        <div class="btn-group">
                            <a href="{{ route('teacher.classes.show', $classTeacherOf) }}" class="btn btn-primary">
                                <i class="fas fa-eye me-1"></i>View Class
                            </a>
                            <a href="{{ route('teacher.classes.add-student-form', $classTeacherOf) }}" class="btn btn-success">
                                <i class="fas fa-user-plus me-1"></i>Add Student
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if($assignedClasses->count() > 0)
        <div class="col-md-6 mb-4">
            <div class="card border-success">
                <div class="card-header bg-success text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-book-open me-2"></i>Subject Classes
                    </h5>
                </div>
                <div class="card-body">
                    @foreach($assignedClasses as $class)
                        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                            <div>
                                <i class="fas fa-school text-success me-2"></i>
                                <strong>{{ $class->form }} {{ $class->stream }}</strong>
                                <br>
                                <small class="text-muted">
                                    {{ $class->students->count() }} Students
                                </small>
                            </div>
                            <a href="{{ route('teacher.classes.show', $class) }}" class="btn btn-sm btn-outline-success">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    @if(!$classTeacherOf && $assignedClasses->count() == 0)
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-inbox fa-4x mb-3 text-muted"></i>
                    <h4>No Classes Assigned</h4>
                    <p class="text-muted">You have not been assigned to any classes yet.</p>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
