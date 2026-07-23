@extends('layouts.student')

@section('title', 'My Academic Report')
@section('page-title', 'My Report')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4><i class="fas fa-file-alt me-2 text-primary"></i>My Academic Report</h4>
                    <p class="text-muted mb-0">View your academic performance report</p>
                </div>
                <div>
                    <form action="{{ route('student.reports.download') }}" method="GET" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm">
                            <i class="fas fa-file-pdf me-1"></i>Download Report
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Student Information -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="info-box">
            <label class="text-muted">Student Name</label>
            <p class="fw-bold">{{ $student->full_name ?? auth()->user()->name }}</p>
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
            <label class="text-muted">Academic Year</label>
            <p class="fw-bold">{{ $academicYear->name ?? 'N/A' }}</p>
        </div>
    </div>
</div>

<!-- Grading Scale Reference -->
<div class="row mb-4">
    <div class="col-12">
        <div class="alert alert-info">
            <div class="row">
                <div class="col-md-6">
                    <h6 class="mb-2"><i class="fas fa-graduation-cap me-2"></i>Grading Scale</h6>
                    <table class="table table-sm table-bordered mb-0" style="width: auto;">
                        <thead>
                            <tr>
                                <th>Grade</th>
                                <th>Score Range</th>
                                <th>Point</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td><span class="grade-A">A</span></td><td>75-100%</td><td>1</td><td>Excellent</td></tr>
                            <tr><td><span class="grade-B">B</span></td><td>65-74%</td><td>2</td><td>Very Good</td></tr>
                            <tr><td><span class="grade-C">C</span></td><td>45-64%</td><td>3</td><td>Good</td></tr>
                            <tr><td><span class="grade-D">D</span></td><td>30-44%</td><td>4</td><td>Satisfactory</td></tr>
                            <tr><td><span class="grade-F">F</span></td><td>0-29%</td><td>5</td><td>Fail</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="col-md-6">
                    <h6 class="mb-2"><i class="fas fa-calculator me-2"></i>Division Calculation</h6>
                    <table class="table table-sm table-bordered mb-0" style="width: auto;">
                        <thead>
                            <tr><th>Division</th><th>Grade Points</th></tr>
                        </thead>
                        <tbody>
                            <tr><td><span class="division-I">I</span></td><td>7-17</td></tr>
                            <tr><td><span class="division-II">II</span></td><td>18-21</td></tr>
                            <tr><td><span class="division-III">III</span></td><td>22-25</td></tr>
                            <tr><td><span class="division-IV">IV</span></td><td>26-33</td></tr>
                            <tr><td><span class="division-0">0</span></td><td>34-35</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Grade Summary -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-pie me-2 text-primary"></i>Grade Summary
                </h5>
                @if(isset($division) && $division != 'N/A')
                    <span class="badge division-{{ $division }}">Division {{ $division }}</span>
                @endif
            </div>
            <div class="card-body">
                @if(isset($marks) && $marks->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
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
                                    
                                    function getGradeInfo($score) {
                                        if ($score >= 75) {
                                            return ['grade' => 'A', 'point' => 1, 'remark' => 'Excellent'];
                                        } elseif ($score >= 65) {
                                            return ['grade' => 'B', 'point' => 2, 'remark' => 'Very Good'];
                                        } elseif ($score >= 45) {
                                            return ['grade' => 'C', 'point' => 3, 'remark' => 'Good'];
                                        } elseif ($score >= 30) {
                                            return ['grade' => 'D', 'point' => 4, 'remark' => 'Satisfactory'];
                                        } else {
                                            return ['grade' => 'F', 'point' => 5, 'remark' => 'Fail'];
                                        }
                                    }
                                    
                                    function getDivisionFromPoints($points) {
                                        if ($points >= 7 && $points <= 17) return 'I';
                                        if ($points >= 18 && $points <= 21) return 'II';
                                        if ($points >= 22 && $points <= 25) return 'III';
                                        if ($points >= 26 && $points <= 33) return 'IV';
                                        if ($points >= 34 && $points <= 35) return '0';
                                        return 'N/A';
                                    }
                                @endphp
                                
                                @foreach($marks as $index => $mark)
                                    @php
                                        $score = $mark->total_score ?? $mark->subject_score ?? 0;
                                        $gradeInfo = getGradeInfo($score);
                                        $totalScore += $score;
                                        $subjectCount++;
                                        $totalGradePoints += $gradeInfo['point'];
                                    @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $mark->subject->name ?? 'N/A' }}</td>
                                        <td>{{ number_format($score, 1) }}%</td>
                                        <td>
                                            <span class="grade-{{ $gradeInfo['grade'] }}">{{ $gradeInfo['grade'] }}</span>
                                        </td>
                                        <td>{{ $gradeInfo['point'] }}</td>
                                        <td>{{ $gradeInfo['remark'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="table-info">
                                    <td colspan="2"><strong>Total</strong></td>
                                    <td><strong>{{ $totalScore }}</strong></td>
                                    <td colspan="3"></td>
                                </tr>
                                <tr class="table-info">
                                    <td colspan="2"><strong>Average</strong></td>
                                    <td>
                                        @php
                                            $avgScore = $subjectCount > 0 ? $totalScore / $subjectCount : 0;
                                            $avgGradeInfo = getGradeInfo($avgScore);
                                        @endphp
                                        <strong>{{ number_format($avgScore, 1) }}%</strong>
                                    </td>
                                    <td>
                                        <span class="grade-{{ $avgGradeInfo['grade'] }}">{{ $avgGradeInfo['grade'] }}</span>
                                    </td>
                                    <td>{{ $avgGradeInfo['point'] }}</td>
                                    <td>{{ $avgGradeInfo['remark'] }}</td>
                                </tr>
                                <tr class="table-success">
                                    <td colspan="2"><strong>Total Grade Points</strong></td>
                                    <td><strong>{{ $totalGradePoints }}</strong></td>
                                    <td colspan="3">
                                        @php
                                            $division = getDivisionFromPoints($totalGradePoints);
                                            $divisionDescriptions = [
                                                'I' => 'Excellent',
                                                'II' => 'Very Good',
                                                'III' => 'Good',
                                                'IV' => 'Satisfactory',
                                                '0' => 'Incomplete'
                                            ];
                                        @endphp
                                        <span class="division-{{ $division }}">Division {{ $division }}</span>
                                        @if($division != 'N/A')
                                            <span class="ms-2 text-muted">({{ $divisionDescriptions[$division] ?? 'N/A' }})</span>
                                        @endif
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                        <p class="text-muted">No marks have been published yet.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Term Selection (if multiple terms) -->
@if(isset($terms) && $terms->count() > 1)
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-calendar-alt me-2 text-primary"></i>Select Term
                </h5>
            </div>
            <div class="card-body">
                <div class="btn-group" role="group">
                    @foreach($terms as $t)
                        <a href="{{ route('student.reports.index', ['term_id' => $t->id]) }}" 
                           class="btn btn-outline-primary {{ isset($term) && $term->id == $t->id ? 'active' : '' }}">
                            {{ $t->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endif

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
    
    .alert-info {
        background: #e7f3ff;
        border-color: #b6d4fe;
        color: #0c5460;
    }
    
    .page-header {
        background: white;
        padding: 20px 25px;
        border-radius: 10px;
        margin-bottom: 25px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    .page-header h4 {
        margin: 0;
        color: #2c3e50;
    }
    .page-header p {
        margin: 0;
    }
    .card {
        border: none;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        border-radius: 12px;
    }
    .card-header {
        background: #fff;
        border-bottom: 1px solid #f0f0f0;
        padding: 15px 20px;
        border-radius: 12px 12px 0 0 !important;
    }
    .table th {
        background: #f8f9fa;
        font-weight: 600;
    }
    .table td {
        vertical-align: middle;
    }
    .btn-group .btn.active {
        background: #3498db;
        color: white;
    }
</style>
@endpush
@endsection