@extends('layouts.teacher')

@section('title', 'Subject Report')
@section('page-title', 'Subject Report - ' . $subject->name)

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-file-alt me-2"></i>
                    {{ $subject->name }} - {{ $class->form }} {{ $class->stream }}
                    <small class="text-muted">{{ $termName }} | {{ $academicYear->name ?? '' }}</small>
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
                <!-- Statistics -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body text-center">
                                <h3>{{ $totalStudents }}</h3>
                                <p class="mb-0">Total Students</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body text-center">
                                <h3>{{ $gradedStudents }}</h3>
                                <p class="mb-0">Graded Students</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body text-center">
                                <h3>{{ number_format($average, 1) }}%</h3>
                                <p class="mb-0">Average Score</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body text-center">
                                <h3>{{ number_format($passRate, 1) }}%</h3>
                                <p class="mb-0">Pass Rate</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Student Results Table -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Admission No.</th>
                                <th>Student Name</th>
                                <th>Mid Term</th>
                                <th>End Term</th>
                                <th>Total</th>
                                <th>Grade</th>
                                <th>Division</th>
                                <th>Position</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $student)
                                @php
                                    $mark = $marks[$student->id] ?? null;
                                    $midTerm = $mark->mid_term_exam ?? '-';
                                    $endTerm = $mark->end_term_exam ?? '-';
                                    $total = $mark->total_score ?? '-';
                                    $grade = $mark->grade ?? '-';
                                    $division = $mark->division ?? '-';
                                    $position = $mark->position ?? '-';
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $student->admission_number }}</td>
                                    <td>{{ $student->full_name }}</td>
                                    <td class="text-center">{{ $midTerm }}</td>
                                    <td class="text-center">{{ $endTerm }}</td>
                                    <td class="text-center"><strong>{{ $total }}</strong></td>
                                    <td class="text-center">
                                        @if($grade != '-')
                                            <span class="badge grade-{{ $grade }}">{{ $grade }}</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="text-center">{{ $division }}</td>
                                    <td class="text-center">
                                        @if($position != '-')
                                            <span class="badge bg-secondary">{{ $position }}</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Score Distribution -->
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="card-title mb-0">Score Distribution</h6>
                            </div>
                            <div class="card-body">
                                @php
                                    $scores = $marks->pluck('total_score')->filter();
                                    $ranges = [
                                        '80-100' => 0,
                                        '70-79' => 0,
                                        '60-69' => 0,
                                        '50-59' => 0,
                                        '40-49' => 0,
                                        '0-39' => 0
                                    ];
                                    foreach ($scores as $score) {
                                        if ($score >= 80) $ranges['80-100']++;
                                        elseif ($score >= 70) $ranges['70-79']++;
                                        elseif ($score >= 60) $ranges['60-69']++;
                                        elseif ($score >= 50) $ranges['50-59']++;
                                        elseif ($score >= 40) $ranges['40-49']++;
                                        else $ranges['0-39']++;
                                    }
                                @endphp
                                @foreach($ranges as $range => $count)
                                    <div class="mb-2">
                                        <div class="d-flex justify-content-between">
                                            <span>{{ $range }}%</span>
                                            <span>{{ $count }} students</span>
                                        </div>
                                        <div class="progress">
                                            <div class="progress-bar bg-{{ 
                                                $range == '80-100' ? 'success' : 
                                                ($range == '70-79' ? 'info' : 
                                                ($range == '60-69' ? 'primary' : 
                                                ($range == '50-59' ? 'warning' : 
                                                ($range == '40-49' ? 'orange' : 'danger'))) 
                                            }}" 
                                                style="width: {{ $totalStudents > 0 ? ($count / $totalStudents) * 100 : 0 }}%">
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="card-title mb-0">Summary</h6>
                            </div>
                            <div class="card-body">
                                <table class="table table-sm">
                                    <tr>
                                        <td><strong>Highest Score:</strong></td>
                                        <td>{{ number_format($highest, 1) }}%</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Lowest Score:</strong></td>
                                        <td>{{ number_format($lowest, 1) }}%</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Average Score:</strong></td>
                                        <td>{{ number_format($average, 1) }}%</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Pass Rate:</strong></td>
                                        <td>{{ number_format($passRate, 1) }}%</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Total Students:</strong></td>
                                        <td>{{ $totalStudents }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Graded Students:</strong></td>
                                        <td>{{ $gradedStudents }}</td>
                                    </tr>
                                </table>
                            </div>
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
    .bg-orange { background: #fd7e14; color: #fff; }
    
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
    .progress {
        height: 20px;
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
