@extends('layouts.teacher')

@section('title', 'Class Report')
@section('page-title', 'Class Report - ' . $class->form . ' ' . $class->stream)

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-file-alt me-2"></i>
                    {{ $class->form }} {{ $class->stream }} - {{ $termName }}
                    <small class="text-muted">{{ $academicYear->name ?? '' }}</small>
                </h5>
                <div>
                    <button onclick="window.print()" class="btn btn-primary btn-sm">
                        <i class="fas fa-print me-1"></i>Print
                    </button>
                    <a href="{{ route('teacher.reports.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th rowspan="2">#</th>
                                <th rowspan="2">Student Name</th>
                                <th rowspan="2">Admission No.</th>
                                @foreach($subjects as $subject)
                                    <th colspan="2" class="text-center">{{ $subject->name }}</th>
                                @endforeach
                                <th rowspan="2">Total</th>
                                <th rowspan="2">Average</th>
                                <th rowspan="2">Grade</th>
                            </tr>
                            <tr>
                                @foreach($subjects as $subject)
                                    <th class="text-center">Score</th>
                                    <th class="text-center">Grade</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $student)
                                @php
                                    $studentMarks = $marks[$student->id] ?? collect();
                                    $totalScore = 0;
                                    $subjectCount = 0;
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $student->full_name }}</td>
                                    <td>{{ $student->admission_number }}</td>
                                    @foreach($subjects as $subject)
                                        @php
                                            $mark = $studentMarks->where('subject_id', $subject->id)->first();
                                            $score = $mark->total_score ?? '-';
                                            $grade = $mark->grade ?? '-';
                                            if (is_numeric($score)) {
                                                $totalScore += $score;
                                                $subjectCount++;
                                            }
                                        @endphp
                                        <td class="text-center">{{ $score }}</td>
                                        <td class="text-center">
                                            @if($grade != '-')
                                                <span class="badge grade-{{ $grade }}">{{ $grade }}</span>
                                            @else
                                                -
                                            @endif
                                        </td>
                                    @endforeach
                                    <td class="text-center"><strong>{{ $totalScore }}</strong></td>
                                    <td class="text-center">{{ $subjectCount > 0 ? number_format($totalScore / $subjectCount, 1) : '-' }}</td>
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
                            @endforeach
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
                            <strong>Term:</strong> {{ $termName }}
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
    @media print {
        .btn, .no-print {
            display: none !important;
        }
        .card {
            box-shadow: none !important;
        }
        .card-header {
            background: #f8f9fa !important;
        }
    }
</style>
@endpush
@endsection
