@extends('layouts.teacher')

@section('title', 'Upload Results')
@section('page-title', 'Upload Results - ' . $class->form . ' ' . $class->stream)

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Summary Card -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-check-circle me-2"></i>Import Summary
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="alert alert-success mb-0">
                            <strong>Created:</strong> {{ $created ?? 0 }}
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="alert alert-info mb-0">
                            <strong>Updated:</strong> {{ $updated ?? 0 }}
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="alert alert-warning mb-0">
                            <strong>Skipped:</strong> {{ $skipped ?? 0 }}
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="alert alert-primary mb-0">
                            <strong>Total Students:</strong> {{ $students->count() }}
                        </div>
                    </div>
                </div>
                @if(!empty($errors))
                    <div class="alert alert-danger mt-3">
                        <strong>Errors:</strong>
                        <ul class="mb-0">
                            @foreach(array_slice($errors, 0, 5) as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                            @if(count($errors) > 5)
                                <li>... and {{ count($errors) - 5 }} more errors</li>
                            @endif
                        </ul>
                    </div>
                @endif
                <div class="mt-3">
                    <a href="{{ route('teacher.marks.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Back
                    </a>
                </div>
            </div>
        </div>

        <!-- Results Table -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-table me-2"></i>
                    Uploaded Results - {{ $class->form }} {{ $class->stream }}
                    <small class="text-muted">{{ $termName ?? 'Term 1' }} | {{ $academicYear->name ?? '' }}</small>
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Admission No.</th>
                                <th>Student Name</th>
                                @foreach($subjects as $subject)
                                    <th class="text-center">{{ $subject->name }}</th>
                                @endforeach
                                <th class="text-center">Average</th>
                                <th class="text-center">Grade</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($students as $student)
                                @php
                                    $studentMarks = $marks[$student->id] ?? collect();
                                    $totalScore = 0;
                                    $subjectCount = 0;
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $student->admission_number }}</td>
                                    <td>{{ $student->full_name }}</td>
                                    @foreach($subjects as $subject)
                                        @php
                                            $mark = $studentMarks->where('subject_id', $subject->id)->first();
                                            $score = $mark->subject_score ?? '-';
                                            if (is_numeric($score)) {
                                                $totalScore += $score;
                                                $subjectCount++;
                                            }
                                        @endphp
                                        <td class="text-center">{{ $score }}</td>
                                    @endforeach
                                    <td class="text-center">
                                        <strong>
                                            {{ $subjectCount > 0 ? number_format($totalScore / $subjectCount, 1) : '-' }}
                                        </strong>
                                    </td>
                                    <td class="text-center">
                                        @php
                                            $avg = $subjectCount > 0 ? $totalScore / $subjectCount : 0;
                                            $avgGrade = $avg >= 80 ? 'A' : ($avg >= 70 ? 'B' : ($avg >= 60 ? 'C' : ($avg >= 50 ? 'D' : ($avg >= 40 ? 'E' : 'F'))));
                                        @endphp
                                        @if($subjectCount > 0)
                                            <span class="badge grade-{{ $avgGrade }}">{{ $avgGrade }}</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ count($subjects) + 4 }}" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                        No students found in this class.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-3">
                        <div class="alert alert-info">
                            <strong>Total Students:</strong> {{ $students->count() }}
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="alert alert-success">
                            <strong>Subjects:</strong> {{ $subjects->count() }}
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="alert alert-warning">
                            <strong>Term:</strong> {{ $termName ?? 'Term 1' }}
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="alert alert-primary">
                            <strong>Academic Year:</strong> {{ $academicYear->name ?? 'N/A' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .grade-A { background: #28a745; color: #fff; }
    .grade-B { background: #5bc0de; color: #fff; }
    .grade-C { background: #ffc107; color: #000; }
    .grade-D { background: #fd7e14; color: #fff; }
    .grade-E { background: #6c757d; color: #fff; }
    .grade-F { background: #dc3545; color: #fff; }
    
    .table th {
        text-align: center;
        vertical-align: middle !important;
    }
    .table td {
        vertical-align: middle !important;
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
