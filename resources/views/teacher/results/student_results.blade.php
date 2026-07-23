@extends('layouts.teacher')

@section('title', 'Student Results')
@section('page-title', 'Student Results - ' . ($student->full_name ?? 'N/A'))

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-user-graduate me-2"></i>
                    {{ $student->full_name ?? 'N/A' }} - {{ $student->admission_number ?? 'N/A' }}
                    <small class="text-muted">{{ isset($term) ? $term->name : 'N/A' }} - {{ $academicYear->name ?? 'N/A' }}</small>
                </h5>
                <div>
                    <a href="{{ route('teacher.results.print') }}?student_id={{ $student->id ?? 0 }}&term_id={{ isset($term) ? $term->id : '' }}&academic_year_id={{ $academicYear->id ?? '' }}" 
                       class="btn btn-primary btn-sm" target="_blank">
                        <i class="fas fa-print me-1"></i>Print
                    </a>
                    <a href="{{ route('teacher.results.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Student Info -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="info-box">
                            <label class="text-muted">Student Name</label>
                            <p class="fw-bold">{{ $student->full_name ?? 'N/A' }}</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-box">
                            <label class="text-muted">Admission Number</label>
                            <p class="fw-bold">{{ $student->admission_number ?? 'N/A' }}</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-box">
                            <label class="text-muted">Class</label>
                            <p class="fw-bold">{{ $student->class->form ?? '' }} {{ $student->class->stream ?? '' }}</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-box">
                            <label class="text-muted">Term</label>
                            <p class="fw-bold">{{ isset($term) ? $term->name : 'N/A' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Results Table -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Subject</th>
                                <th>Score</th>
                                <th>Grade</th>
                                <th>Points</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $totalScore = 0;
                                $subjectCount = 0;
                                $totalGradePoints = 0;
                                
                                // Tanzania O-Level Grade Points
                                $gradePoints = [
                                    'A' => 1,
                                    'B' => 2,
                                    'C' => 3,
                                    'D' => 4,
                                    'F' => 5
                                ];
                                
                                // Tanzania O-Level Grade Remarks
                                $gradeRemarks = [
                                    'A' => 'Excellent',
                                    'B' => 'Very Good',
                                    'C' => 'Good',
                                    'D' => 'Satisfactory',
                                    'F' => 'Fail'
                                ];
                                
                                // Helper function to calculate grade from score (Tanzania O-Level)
                                function calculateGrade($score) {
                                    if ($score >= 75) return 'A';
                                    if ($score >= 65) return 'B';
                                    if ($score >= 45) return 'C';
                                    if ($score >= 30) return 'D';
                                    return 'F';
                                }
                                
                                // Helper function to get division (Tanzania O-Level)
                                function getDivision($totalGradePoints, $subjectCount) {
                                    if ($subjectCount == 0) return 'N/A';
                                    $avgPoints = $totalGradePoints / $subjectCount;
                                    if ($avgPoints <= 1.5) return 'I';
                                    if ($avgPoints <= 2.5) return 'II';
                                    if ($avgPoints <= 3.5) return 'III';
                                    if ($avgPoints <= 4.5) return 'IV';
                                    return '0';
                                }
                                
                                // Get marks data
                                $marksList = isset($marks) ? $marks : (isset($marksForTerm) ? $marksForTerm : collect());
                                
                                if (is_array($marksList)) {
                                    $marksList = collect($marksList);
                                }
                                
                                // Filter out marks where subject is deleted
                                $marksList = $marksList->filter(function($mark) {
                                    if (isset($mark->subject)) {
                                        return $mark->subject !== null && !$mark->subject->trashed();
                                    }
                                    return true;
                                });
                                
                                // Sort marks by subject name
                                $marksList = $marksList->sortBy(function($mark) {
                                    if (isset($mark->subject) && $mark->subject !== null) {
                                        return $mark->subject->name ?? '';
                                    }
                                    return '';
                                });
                            @endphp
                            
                            @forelse($marksList as $index => $mark)
                                @php
                                    // Get subject name
                                    $subjectName = 'N/A';
                                    if (isset($mark->subject) && $mark->subject !== null) {
                                        $subjectName = $mark->subject->name ?? 'N/A';
                                    } elseif (isset($mark->subject_name)) {
                                        $subjectName = $mark->subject_name;
                                    }
                                    
                                    // Get score from subject_score
                                    $score = 0;
                                    if (isset($mark->subject_score) && !empty($mark->subject_score) && $mark->subject_score > 0) {
                                        $score = $mark->subject_score;
                                    } elseif (isset($mark->total_score) && !empty($mark->total_score) && $mark->total_score > 0) {
                                        $score = $mark->total_score;
                                    } elseif (isset($mark->marks) && !empty($mark->marks) && $mark->marks > 0) {
                                        $score = $mark->marks;
                                    }
                                    
                                    // Get grade from database or calculate
                                    $grade = null;
                                    if (isset($mark->grade) && !empty($mark->grade)) {
                                        $grade = $mark->grade;
                                    } elseif ($score > 0) {
                                        $grade = calculateGrade($score);
                                    }
                                    
                                    // Get grade points
                                    $gradePoint = 0;
                                    if ($grade && isset($gradePoints[$grade])) {
                                        $gradePoint = $gradePoints[$grade];
                                    } elseif ($score > 0) {
                                        $calculatedGrade = calculateGrade($score);
                                        $gradePoint = $gradePoints[$calculatedGrade] ?? 0;
                                    }
                                    
                                    // Get remarks
                                    $remarks = '';
                                    if (isset($mark->remarks) && !empty($mark->remarks)) {
                                        $remarks = $mark->remarks;
                                    } elseif ($grade && isset($gradeRemarks[$grade])) {
                                        $remarks = $gradeRemarks[$grade];
                                    } elseif ($score > 0) {
                                        $calculatedGrade = calculateGrade($score);
                                        $remarks = $gradeRemarks[$calculatedGrade] ?? '';
                                    }
                                    
                                    // Only add to totals if there's a valid score
                                    if ($score > 0) {
                                        $totalScore += $score;
                                        $subjectCount++;
                                        $totalGradePoints += $gradePoint;
                                    }
                                    
                                    // Determine badge color
                                    $badgeColor = 'danger';
                                    if ($score >= 75) $badgeColor = 'success';
                                    elseif ($score >= 65) $badgeColor = 'warning';
                                    elseif ($score >= 45) $badgeColor = 'info';
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ ucfirst($subjectName) }}</td>
                                    <td>
                                        @if($score > 0)
                                            <span class="badge bg-{{ $badgeColor }}">
                                                {{ $score }}
                                            </span>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($grade)
                                            <span class="grade-{{ $grade }}">
                                                {{ $grade }}
                                            </span>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>{{ $gradePoint > 0 ? $gradePoint : '-' }}</td>
                                    <td>{{ $remarks ?: '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <i class="fas fa-inbox fa-2x text-muted d-block mb-2"></i>
                                        <p class="text-muted">No marks found for this student in this term.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if($marksList->count() > 0 && $subjectCount > 0)
                        <tfoot>
                            <tr class="table-info">
                                <td colspan="2"><strong>Total</strong></td>
                                <td><strong>{{ number_format($totalScore, 1) }}</strong></td>
                                <td colspan="3"></td>
                            </tr>
                            <tr class="table-info">
                                <td colspan="2"><strong>Average</strong></td>
                                <td>
                                    @php
                                        $average = $subjectCount > 0 ? $totalScore / $subjectCount : 0;
                                    @endphp
                                    <strong>{{ number_format($average, 1) }}%</strong>
                                </td>
                                <td>
                                    @php
                                        $avgGrade = calculateGrade($average);
                                    @endphp
                                    <span class="grade-{{ $avgGrade }}">{{ $avgGrade }}</span>
                                </td>
                                <td>
                                    @php
                                        $avgPoints = $gradePoints[$avgGrade] ?? 0;
                                    @endphp
                                    {{ $avgPoints }}
                                </td>
                                <td>
                                    @php
                                        $avgRemark = $gradeRemarks[$avgGrade] ?? '';
                                    @endphp
                                    {{ $avgRemark }}
                                </td>
                            </tr>
                            <tr class="table-success">
                                <td colspan="2"><strong>Total Grade Points</strong></td>
                                <td><strong>{{ $totalGradePoints }}</strong></td>
                                <td colspan="3">
                                    @php
                                        $division = getDivision($totalGradePoints, $subjectCount);
                                    @endphp
                                    <span class="division-{{ $division }}">Division {{ $division }}</span>
                                    @if($division != 'N/A' && $division != '0')
                                        <span class="ms-2 text-muted">
                                            @if($division == 'I')
                                                Excellent
                                            @elseif($division == 'II')
                                                Very Good
                                            @elseif($division == 'III')
                                                Good
                                            @elseif($division == 'IV')
                                                Satisfactory
                                            @endif
                                        </span>
                                    @endif
                                </td>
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