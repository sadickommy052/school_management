@extends('layouts.dashboard')

@section('title', 'Teacher Assignments')
@section('page-title', 'Teacher Assignments')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-user-tag me-2"></i>Assigned Teachers
                </h5>
                <a href="{{ route('admin.assignments.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus me-1"></i>Assign Subject
                </a>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        {!! session('success') !!}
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

                <div class="row">
                    @forelse($teachers as $teacher)
                        <div class="col-md-4 col-lg-3 mb-4">
                            <a href="{{ route('admin.assignments.show', $teacher->id) }}" 
                               class="text-decoration-none">
                                <div class="card teacher-card h-100">
                                    <div class="card-body text-center">
                                        <div class="teacher-avatar bg-primary text-white mx-auto">
                                            {{ substr($teacher->name, 0, 1) }}
                                        </div>
                                        <h6 class="mt-3 mb-1 text-dark">{{ $teacher->name }}</h6>
                                        <small class="text-muted">{{ $teacher->email }}</small>
                                        <div class="mt-2">
                                            <span class="badge bg-info">
                                                {{ $teacher->teacherSubjects->count() }} Assignments
                                            </span>
                                        </div>
                                        <div class="mt-2">
                                            @php
                                                $subjects = $teacher->teacherSubjects->pluck('subject')->unique();
                                            @endphp
                                            @foreach($subjects->take(3) as $subject)
                                                <span class="badge bg-secondary me-1">{{ $subject->name }}</span>
                                            @endforeach
                                            @if($subjects->count() > 3)
                                                <span class="badge bg-secondary">+{{ $subjects->count() - 3 }}</span>
                                            @endif
                                        </div>
                                        <div class="mt-2">
                                            <small class="text-muted">
                                                Classes: {{ $teacher->teacherSubjects->pluck('class')->unique()->count() }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="text-center text-muted py-5">
                                <i class="fas fa-inbox fa-4x mb-3 d-block"></i>
                                <h4>No Teachers Assigned</h4>
                                <p class="mb-0">No teachers have been assigned to any subjects yet.</p>
                                <a href="{{ route('admin.assignments.create') }}" class="btn btn-primary mt-3">
                                    <i class="fas fa-plus me-1"></i>Assign First Subject
                                </a>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .teacher-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .teacher-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    }
    
    .teacher-avatar {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        font-weight: 700;
        margin: 0 auto;
    }
    
    .badge {
        font-weight: 500;
    }
</style>
@endpush
@endsection