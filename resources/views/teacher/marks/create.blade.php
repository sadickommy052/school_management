@extends('layouts.teacher')

@section('title', 'Enter Marks')
@section('page-title', 'Enter Marks - ' . $subject->name)

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-edit me-2"></i>
                    Enter Marks - {{ $class->form }} {{ $class->stream }}
                    <small class="text-muted">{{ $subject->name }} - {{ $termName ?? 'Term 1' }}</small>
                    @if($isClassTeacher ?? false)
                        <span class="badge bg-primary ms-2">Class Teacher</span>
                    @endif
                </h5>
            </div>
            <div class="card-body">
                <!-- Tanzania O-Level Grading Guide -->
                <div class="alert alert-info mb-3">
                    <h6><i class="fas fa-graduation-cap me-2"></i>Tanzania O-Level Grading System</h6>
                    <div class="row mt-2">
                        <div class="col-md-6">
                            <table class="table table-sm table-bordered">
                                <thead>
                                    <tr>
                                        <th>Grade</th>
                                        <th>Score Range</th>
                                        <th>Grade Point</th>
                                        <th>Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><span class="grade-badge grade-A">A</span></td>
                                        <td>75-100%</td>
                                        <td>1</td>
                                        <td>Excellent</td>
                                    </tr>
                                    <tr>
                                        <td><span class="grade-badge grade-B">B</span></td>
                                        <td>65-74%</td>
                                        <td>2</td>
                                        <td>Very Good</td>
                                    </tr>
                                    <tr>
                                        <td><span class="grade-badge grade-C">C</span></td>
                                        <td>45-64%</td>
                                        <td>3</td>
                                        <td>Good</td>
                                    </tr>
                                    <tr>
                                        <td><span class="grade-badge grade-D">D</span></td>
                                        <td>30-44%</td>
                                        <td>4</td>
                                        <td>Satisfactory</td>
                                    </tr>
                                    <tr>
                                        <td><span class="grade-badge grade-F">F</span></td>
                                        <td>0-29%</td>
                                        <td>5</td>
                                        <td>Fail</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6>Division Calculation</h6>
                            <p><strong>Division I:</strong> 7-17 Grade Points</p>
                            <p><strong>Division II:</strong> 18-21 Grade Points</p>
                            <p><strong>Division III:</strong> 22-25 Grade Points</p>
                            <p><strong>Division IV:</strong> 26-33 Grade Points</p>
                            <p><strong>Division 0:</strong> 34-35 Grade Points</p>
                        </div>
                    </div>
                </div>

                <form action="{{ route('teacher.marks.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="class_id" value="{{ $class->id }}">
                    <input type="hidden" name="subject_id" value="{{ $subject->id }}">
                    <input type="hidden" name="term_id" value="{{ $termId ?? 1 }}">
                    <input type="hidden" name="academic_year_id" value="{{ $academicYear->id ?? 1 }}">
                    
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Admission No.</th>
                                    <th>Student Name</th>
                                    <th>Mid Term Exam</th>
                                    <th>End Term Exam</th>
                                    <th>Total</th>
                                    <th>Grade</th>
                                    <th>Grade Point</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($students as $index => $student)
                                    @php
                                        $existing = $existingMarks[$student->id] ?? null;
                                        $midTerm = $existing ? $existing->mid_term_exam : '';
                                        $endTerm = $existing ? $existing->end_term_exam : '';
                                        $total = $existing ? $existing->total_score : 0;
                                        $grade = $existing ? $existing->grade : '';
                                        $gradePoint = $existing ? $existing->grade_point : '';
                                        $remarks = $existing ? $existing->remarks : '';
                                    @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $student->admission_number }}</td>
                                        <td>{{ $student->full_name }}</td>
                                        <td>
                                            <input type="hidden" name="marks[{{ $index }}][student_id]" value="{{ $student->id }}">
                                            <input type="number" 
                                                   name="marks[{{ $index }}][mid_term_exam]" 
                                                   class="form-control mark-input mid-term" 
                                                   min="0" max="100" step="0.5"
                                                   value="{{ $midTerm }}"
                                                   onchange="calculateRow(this)">
                                        </td>
                                        <td>
                                            <input type="number" 
                                                   name="marks[{{ $index }}][end_term_exam]" 
                                                   class="form-control mark-input end-term" 
                                                   min="0" max="100" step="0.5"
                                                   value="{{ $endTerm }}"
                                                   onchange="calculateRow(this)">
                                        </td>
                                        <td>
                                            <span class="total-display">{{ $total > 0 ? number_format($total, 1) : '-' }}</span>
                                        </td>
                                        <td>
                                            <span class="grade-display grade-badge {{ $grade ? 'grade-' . $grade : '' }}">{{ $grade ?: '-' }}</span>
                                        </td>
                                        <td>
                                            <span class="grade-point-display">{{ $gradePoint ?: '-' }}</span>
                                        </td>
                                        <td>
                                            <span class="remarks-display">{{ $remarks ?: '-' }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-4">
                                            <i class="fas fa-inbox fa-2x text-muted d-block mb-2"></i>
                                            <p class="text-muted">No students found in this class.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary" {{ $students->count() == 0 ? 'disabled' : '' }}>
                            <i class="fas fa-save me-2"></i>Save Marks
                        </button>
                        <a href="{{ route('teacher.marks.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i>Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function calculateRow(element) {
        var row = element.closest('tr');
        var midTerm = parseFloat(row.querySelector('.mid-term').value) || 0;
        var endTerm = parseFloat(row.querySelector('.end-term').value) || 0;
        var total = midTerm + endTerm;
        
        var totalDisplay = row.querySelector('.total-display');
        totalDisplay.textContent = total.toFixed(1);
        
        // Tanzania O-Level Grading System
        var grade = 'F';
        var gradePoint = 5;
        var remarks = 'Fail';
        
        if (total >= 75) {
            grade = 'A';
            gradePoint = 1;
            remarks = 'Excellent';
        } else if (total >= 65) {
            grade = 'B';
            gradePoint = 2;
            remarks = 'Very Good';
        } else if (total >= 45) {
            grade = 'C';
            gradePoint = 3;
            remarks = 'Good';
        } else if (total >= 30) {
            grade = 'D';
            gradePoint = 4;
            remarks = 'Satisfactory';
        } else {
            grade = 'F';
            gradePoint = 5;
            remarks = 'Fail';
        }
        
        var gradeDisplay = row.querySelector('.grade-display');
        var gradePointDisplay = row.querySelector('.grade-point-display');
        var remarksDisplay = row.querySelector('.remarks-display');
        
        gradeDisplay.textContent = grade;
        gradePointDisplay.textContent = gradePoint;
        remarksDisplay.textContent = remarks;
        
        // Update grade badge class
        var gradeClasses = ['grade-A', 'grade-B', 'grade-C', 'grade-D', 'grade-F'];
        gradeDisplay.className = 'grade-display grade-badge';
        if (grade !== 'F') {
            gradeDisplay.classList.add('grade-' + grade);
        } else {
            gradeDisplay.classList.add('grade-F');
        }
    }
    
    // Calculate all rows on page load
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.mid-term, .end-term').forEach(function(input) {
            calculateRow(input);
        });
    });
</script>
@endpush

@push('styles')
<style>
    .mark-input {
        width: 80px !important;
        display: inline-block;
    }
    
    .mark-input:focus {
        border-color: #3498db;
        box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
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
    
    /* Tanzania O-Level Grade Colors */
    .grade-badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-weight: 600;
        display: inline-block;
        min-width: 35px;
        text-align: center;
    }
    
    .grade-A { 
        background: #28a745; 
        color: #fff; 
    }
    .grade-B { 
        background: #5bc0de; 
        color: #fff; 
    }
    .grade-C { 
        background: #ffc107; 
        color: #000; 
    }
    .grade-D { 
        background: #fd7e14; 
        color: #fff; 
    }
    .grade-F { 
        background: #dc3545; 
        color: #fff; 
    }
    
    .table th {
        text-align: center;
        vertical-align: middle !important;
    }
    .table td {
        text-align: center;
        vertical-align: middle !important;
    }
    
    .alert-info {
        background: #d1ecf1;
        border-color: #bee5eb;
        color: #0c5460;
        border-radius: 8px;
    }
    
    .btn-primary {
        background: #3498db;
        border: none;
    }
    .btn-primary:hover {
        background: #2980b9;
    }
    .btn-secondary {
        background: #6c757d;
        border: none;
    }
    .btn-secondary:hover {
        background: #5a6268;
    }
</style>
@endpush
@endsection