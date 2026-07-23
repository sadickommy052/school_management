<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Results - {{ $class->form }} {{ $class->stream }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background: #fff;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }
        table th {
            background: #f0f0f0;
            border: 1px solid #000;
            padding: 6px 4px;
            text-align: center;
            font-weight: bold;
        }
        table td {
            border: 1px solid #000;
            padding: 5px 4px;
            text-align: center;
        }
        .grade-A { background: #28a745; color: #fff; padding: 2px 6px; border-radius: 3px; display: inline-block; }
        .grade-B { background: #5bc0de; color: #fff; padding: 2px 6px; border-radius: 3px; display: inline-block; }
        .grade-C { background: #ffc107; color: #000; padding: 2px 6px; border-radius: 3px; display: inline-block; }
        .grade-D { background: #fd7e14; color: #fff; padding: 2px 6px; border-radius: 3px; display: inline-block; }
        .grade-F { background: #dc3545; color: #fff; padding: 2px 6px; border-radius: 3px; display: inline-block; }
        
        .division-I { background: #28a745; color: #fff; padding: 2px 8px; border-radius: 3px; display: inline-block; }
        .division-II { background: #5bc0de; color: #fff; padding: 2px 8px; border-radius: 3px; display: inline-block; }
        .division-III { background: #ffc107; color: #000; padding: 2px 8px; border-radius: 3px; display: inline-block; }
        .division-IV { background: #fd7e14; color: #fff; padding: 2px 8px; border-radius: 3px; display: inline-block; }
        .division-0 { background: #dc3545; color: #fff; padding: 2px 8px; border-radius: 3px; display: inline-block; }
        
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #666;
        }
        .summary-box {
            margin-top: 15px;
            padding: 10px;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
        }
        .summary-box table {
            width: auto;
            margin: 0 auto;
            border: none;
        }
        .summary-box td {
            border: none;
            padding: 5px 15px;
        }
        @media print {
            .no-print { display: none; }
            body { padding: 10px; }
            table { font-size: 10px; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $class->form }} {{ $class->stream }} - Results</h1>
        <p>{{ $term->name ?? 'N/A' }} | {{ $academicYear->name ?? 'N/A' }}</p>
        <p>Generated: {{ now()->format('d M Y H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Position</th>
                <th>Admission No.</th>
                <th>Student Name</th>
                @foreach($subjects as $subject)
                    <th>{{ $subject->name }}</th>
                @endforeach
                <th>Total</th>
                <th>Avg</th>
                <th>Grade</th>
                <th>Points</th>
                <th>Division</th>
            </tr>
        </thead>
        <tbody>
            @php
                // Calculate averages for all students
                $studentAverages = [];
                foreach ($students as $student) {
                    $studentMarks = $marks[$student->id] ?? collect();
                    $totalScore = 0;
                    $subjectCount = 0;
                    $totalGradePoints = 0;
                    
                    foreach ($subjects as $subject) {
                        $mark = $studentMarks->where('subject_id', $subject->id)->first();
                        $score = $mark->subject_score ?? null;
                        if (is_numeric($score)) {
                            $totalScore += $score;
                            $subjectCount++;
                            $gradeInfo = getGradeInfo($score);
                            $totalGradePoints += $gradeInfo['point'];
                        }
                    }
                    
                    $avg = $subjectCount > 0 ? $totalScore / $subjectCount : 0;
                    $studentAverages[] = [
                        'student' => $student,
                        'marks' => $studentMarks,
                        'total' => $totalScore,
                        'average' => $avg,
                        'count' => $subjectCount,
                        'grade_points' => $totalGradePoints,
                    ];
                }
                
                // Sort by average descending
                usort($studentAverages, function($a, $b) {
                    return $b['average'] <=> $a['average'];
                });
                
                // Helper functions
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
                
                $position = 1;
            @endphp
            
            @foreach($studentAverages as $data)
                @php
                    $student = $data['student'];
                    $studentMarks = $data['marks'];
                    $totalScore = $data['total'];
                    $avg = $data['average'];
                    $subjectCount = $data['count'];
                    $totalGradePoints = $data['grade_points'];
                    
                    $gradeInfo = getGradeInfo($avg);
                    $division = getDivisionFromPoints($totalGradePoints);
                @endphp
                <tr>
                    <td><strong>{{ $position++ }}</strong></td>
                    <td>{{ $student->admission_number }}</td>
                    <td style="text-align: left; padding-left: 8px;">{{ $student->full_name }}</td>
                    @foreach($subjects as $subject)
                        @php
                            $mark = $studentMarks->where('subject_id', $subject->id)->first();
                            $score = $mark->subject_score ?? '-';
                        @endphp
                        <td>{{ $score }}</td>
                    @endforeach
                    <td><strong>{{ $totalScore }}</strong></td>
                    <td><strong>{{ $subjectCount > 0 ? number_format($avg, 1) : '-' }}</strong></td>
                    <td>
                        @if($subjectCount > 0)
                            <span class="grade-{{ $gradeInfo['grade'] }}">{{ $gradeInfo['grade'] }}</span>
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $subjectCount > 0 ? $gradeInfo['point'] : '-' }}</td>
                    <td>
                        @if($subjectCount > 0 && $division != 'N/A')
                            <span class="division-{{ $division }}">Div {{ $division }}</span>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Summary Box -->
    <div class="summary-box">
        <table>
            <tr>
                <td><strong>Total Students:</strong> {{ $students->count() }}</td>
                <td><strong>Subjects:</strong> {{ $subjects->count() }}</td>
                <td><strong>Term:</strong> {{ $term->name ?? 'N/A' }}</td>
                <td><strong>Academic Year:</strong> {{ $academicYear->name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td><strong>Generated By:</strong> {{ auth()->user()->name }}</td>
                <td><strong>Date:</strong> {{ now()->format('d M Y') }}</td>
                <td colspan="2"><strong>Status:</strong> Official Results</td>
            </tr>
        </table>
    </div>

    <!-- Grading Scale -->
    <div style="margin-top: 15px; font-size: 11px;">
        <table style="width: auto; margin: 0 auto; border: none;">
            <tr>
                <td style="border: none; padding: 2px 10px;"><strong>Grading Scale:</strong></td>
                <td style="border: none; padding: 2px 5px;"><span class="grade-A">A</span> 75-100%</td>
                <td style="border: none; padding: 2px 5px;"><span class="grade-B">B</span> 65-74%</td>
                <td style="border: none; padding: 2px 5px;"><span class="grade-C">C</span> 45-64%</td>
                <td style="border: none; padding: 2px 5px;"><span class="grade-D">D</span> 30-44%</td>
                <td style="border: none; padding: 2px 5px;"><span class="grade-F">F</span> 0-29%</td>
            </tr>
            <tr>
                <td style="border: none; padding: 2px 10px;"><strong>Division:</strong></td>
                <td style="border: none; padding: 2px 5px;"><span class="division-I">I</span> 7-17 pts</td>
                <td style="border: none; padding: 2px 5px;"><span class="division-II">II</span> 18-21 pts</td>
                <td style="border: none; padding: 2px 5px;"><span class="division-III">III</span> 22-25 pts</td>
                <td style="border: none; padding: 2px 5px;"><span class="division-IV">IV</span> 26-33 pts</td>
                <td style="border: none; padding: 2px 5px;"><span class="division-0">0</span> 34-35 pts</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p>This is a computer generated report. No signature required.</p>
    </div>

    <div class="no-print" style="text-align: center; margin-top: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; font-size: 16px; background: #28a745; color: #fff; border: none; border-radius: 5px; cursor: pointer; margin-right: 10px;">
            <i class="fas fa-print me-2"></i>Print
        </button>
        <button onclick="window.close()" style="padding: 10px 20px; font-size: 16px; background: #dc3545; color: #fff; border: none; border-radius: 5px; cursor: pointer;">
            <i class="fas fa-times me-2"></i>Close
        </button>
    </div>

    <script>
        // Auto print when loaded (optional - comment out if you don't want auto print)
        // window.onload = function() {
        //     setTimeout(function() {
        //         window.print();
        //     }, 1500);
        // };
    </script>
</body>
</html>