@extends('layouts.teacher')

@section('title', 'Class Results')
@section('page-title', 'Class Results - ' . ($class->form ?? '') . ' ' . ($class->stream ?? ''))

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-bar me-2"></i>
                    Class Results - {{ $class->form ?? '' }} {{ $class->stream ?? '' }}
                    <small class="text-muted">{{ $term->name ?? 'N/A' }} - {{ $academicYear->name ?? '' }}</small>
                </h5>
                <div>
                    <a href="{{ route('teacher.results.print') }}?class_id={{ $class->id ?? 0 }}&term_id={{ $term->id ?? 0 }}&academic_year_id={{ $academicYear->id ?? 0 }}" 
                       class="btn btn-primary btn-sm" target="_blank">
                        <i class="fas fa-print me-1"></i>Print
                    </a>
                    <a href="{{ route('teacher.results.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Class Info -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="info-box">
                            <label class="text-muted">Class</label>
                            <p class="fw-bold">{{ $class->form ?? '' }} {{ $class->stream ?? '' }}</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-box">
                            <label class="text-muted">Term</label>
                            <p class="fw-bold">{{ $term->name ?? 'N/A' }}</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-box">
                            <label class="text-muted">Academic Year</label>
                            <p class="fw-bold">{{ $academicYear->name ?? 'N/A' }}</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-box">
                            <label class="text-muted">Total Students</label>
                            <p class="fw-bold">{{ $students->count() ?? 0 }}</p>
                        </div>
                    </div>
                </div>

                <!-- Results Table - Horizontal Format (One Row Per Student) -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Student Name</th>
                                <th>Admission No</th>
                                @foreach($subjects as $subject)
                                    <th>{{ $subject->name }}</th>
                                @endforeach
                                <th>Total</th>
                                <th>Average</th>
                                <th>Grade</th>
                                <th>Points</th>
                                <th>Division</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $gradePoints = [
                                    'A' => 1,
                                    'B' => 2,
                                    'C' => 3,
                                    'D' => 4,
                                    'F' => 5
                                ];
                                
                                function calculateGrade($score) {
                                    if ($score >= 75) return 'A';
                                    if ($score >= 65) return 'B';
                                    if ($score >= 45) return 'C';
                                    if ($score >= 30) return 'D';
                                    return 'F';
                                }
                                
                                function getDivision($points, $subjectCount) {
                                    if ($subjectCount == 0) return 'N/A';
                                    $avgPoints = $points / $subjectCount;
                                    if ($avgPoints <= 1.5) return 'I';
                                    if ($avgPoints <= 2.5) return 'II';
                                    if ($avgPoints <= 3.5) return 'III';
                                    if ($avgPoints <= 4.5) return 'IV';
                                    return '0';
                                }
                                
                                // Convert marks to collection if it's an array
                                $marksCollection = is_array($marks) ? collect($marks) : $marks;
                            @endphp
                            
                            @forelse($students as $index => $student)
                                @php
                                    $totalScore = 0;
                                    $subjectCount = 0;
                                    $totalPoints = 0;
                                    $studentScores = [];
                                    
                                    // Get student marks
                                    $studentMarks = collect();
                                    if ($marksCollection && $marksCollection->has($student->id)) {
                                        $studentMarks = $marksCollection->get($student->id);
                                        if (is_array($studentMarks)) {
                                            $studentMarks = collect($studentMarks);
                                        }
                                    }
                                    
                                    // Calculate totals and get scores for each subject
                                    foreach ($subjects as $subject) {
                                        $score = 0;
                                        $mark = null;
                                        
                                        foreach ($studentMarks as $m) {
                                            if (isset($m->subject_id) && $m->subject_id == $subject->id) {
                                                $mark = $m;
                                                break;
                                            } elseif (is_array($m) && isset($m['subject_id']) && $m['subject_id'] == $subject->id) {
                                                $mark = (object) $m;
                                                break;
                                            }
                                        }
                                        
                                        if ($mark) {
                                            if (isset($mark->subject_score) && $mark->subject_score > 0) {
                                                $score = $mark->subject_score;
                                            } elseif (isset($mark->total_score) && $mark->total_score > 0) {
                                                $score = $mark->total_score;
                                            } elseif (isset($mark->marks) && $mark->marks > 0) {
                                                $score = $mark->marks;
                                            }
                                        }
                                        
                                        $studentScores[$subject->id] = $score;
                                        
                                        if ($score > 0) {
                                            $totalScore += $score;
                                            $subjectCount++;
                                            $grade = calculateGrade($score);
                                            $totalPoints += $gradePoints[$grade] ?? 0;
                                        }
                                    }
                                    
                                    $average = $subjectCount > 0 ? $totalScore / $subjectCount : 0;
                                    $avgGrade = calculateGrade($average);
                                    $avgPoints = $gradePoints[$avgGrade] ?? 0;
                                    $division = getDivision($totalPoints, $subjectCount);
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $student->full_name }}</td>
                                    <td>{{ $student->admission_number }}</td>
                                    
                                    @foreach($subjects as $subject)
                                        @php
                                            $score = $studentScores[$subject->id] ?? 0;
                                            $badgeColor = 'danger';
                                            if ($score >= 75) $badgeColor = 'success';
                                            elseif ($score >= 65) $badgeColor = 'warning';
                                            elseif ($score >= 45) $badgeColor = 'info';
                                        @endphp
                                        <td>
                                            @if($score > 0)
                                                <span class="badge bg-{{ $badgeColor }}">
                                                    {{ $score }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    @endforeach
                                    
                                    <td><strong>{{ number_format($totalScore, 1) }}</strong></td>
                                    <td><strong>{{ number_format($average, 1) }}%</strong></td>
                                    <td><span class="grade-{{ $avgGrade }}">{{ $avgGrade }}</span></td>
                                    <td>{{ $avgPoints }}</td>
                                    <td><span class="division-{{ $division }}">Div {{ $division }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ 5 + $subjects->count() }}" class="text-center py-4">
                                        <i class="fas fa-inbox fa-2x text-muted d-block mb-2"></i>
                                        <p class="text-muted">No students found in this class.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if($students->count() > 0)
                        <tfoot>
                            <tr class="table-info">
                                <td colspan="3"><strong>Subject Averages</strong></td>
                                @foreach($subjects as $subject)
                                    @php
                                        $subjectAvg = 0;
                                        if (isset($subjectAverages) && is_array($subjectAverages)) {
                                            foreach ($subjectAverages as $sa) {
                                                if (isset($sa['subject']) && $sa['subject']->id == $subject->id) {
                                                    $subjectAvg = $sa['average'] ?? 0;
                                                    break;
                                                }
                                            }
                                        }
                                    @endphp
                                    <td><strong>{{ number_format($subjectAvg, 1) }}</strong></td>
                                @endforeach
                                <td colspan="5"></td>
                            </tr>
                        </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .info-box {
        background: #f8f9fa;
        padding: 10px 15px;
        border-radius: 8px;
        border-left: 3px solid #3498db;
    }
    .info-box label {
        font-size: 0.8rem;
        margin-bottom: 2px;
        display: block;
        color: #6c757d;
    }
    .info-box p {
        margin: 0;
        font-size: 1rem;
    }
    
    .grade-A {
        background: #28a745;
        color: white;
        padding: 4px 10px;
        border-radius: 4px;
        font-weight: bold;
        display: inline-block;
        min-width: 30px;
        text-align: center;
    }
    .grade-B {
        background: #17a2b8;
        color: white;
        padding: 4px 10px;
        border-radius: 4px;
        font-weight: bold;
        display: inline-block;
        min-width: 30px;
        text-align: center;
    }
    .grade-C {
        background: #ffc107;
        color: #212529;
        padding: 4px 10px;
        border-radius: 4px;
        font-weight: bold;
        display: inline-block;
        min-width: 30px;
        text-align: center;
    }
    .grade-D {
        background: #fd7e14;
        color: white;
        padding: 4px 10px;
        border-radius: 4px;
        font-weight: bold;
        display: inline-block;
        min-width: 30px;
        text-align: center;
    }
    .grade-F {
        background: #dc3545;
        color: white;
        padding: 4px 10px;
        border-radius: 4px;
        font-weight: bold;
        display: inline-block;
        min-width: 30px;
        text-align: center;
    }
    
    .division-I {
        background: #28a745;
        color: white;
        padding: 4px 12px;
        border-radius: 4px;
        font-weight: bold;
        display: inline-block;
    }
    .division-II {
        background: #17a2b8;
        color: white;
        padding: 4px 12px;
        border-radius: 4px;
        font-weight: bold;
        display: inline-block;
    }
    .division-III {
        background: #ffc107;
        color: #212529;
        padding: 4px 12px;
        border-radius: 4px;
        font-weight: bold;
        display: inline-block;
    }
    .division-IV {
        background: #fd7e14;
        color: white;
        padding: 4px 12px;
        border-radius: 4px;
        font-weight: bold;
        display: inline-block;
    }
    .division-0 {
        background: #dc3545;
        color: white;
        padding: 4px 12px;
        border-radius: 4px;
        font-weight: bold;
        display: inline-block;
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
    .table th {
        text-align: center;
        vertical-align: middle !important;
    }
    .table td {
        text-align: center;
        vertical-align: middle !important;
    }
    .badge {
        font-size: 0.85rem;
        padding: 5px 10px;
    }
</style>
@endpush
@endsection