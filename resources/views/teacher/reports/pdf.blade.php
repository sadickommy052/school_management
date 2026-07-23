<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Student Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            padding: 0;
            color: #333;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h1 {
            color: #2c3e50;
            margin: 0;
        }
        .header p {
            color: #7f8c8d;
            margin: 5px 0;
        }
        .info-box {
            margin-bottom: 20px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
        }
        .info-box table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-box td {
            padding: 5px 10px;
            border-bottom: 1px solid #e9ecef;
        }
        .info-box .label {
            font-weight: bold;
            color: #7f8c8d;
            width: 30%;
        }
        .grade-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .grade-table th {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 8px;
            text-align: center;
            font-weight: bold;
        }
        .grade-table td {
            border: 1px solid #dee2e6;
            padding: 8px;
            text-align: center;
        }
        .grade-A { background: #28a745; color: white; padding: 2px 8px; border-radius: 3px; }
        .grade-B { background: #17a2b8; color: white; padding: 2px 8px; border-radius: 3px; }
        .grade-C { background: #ffc107; color: #212529; padding: 2px 8px; border-radius: 3px; }
        .grade-D { background: #fd7e14; color: white; padding: 2px 8px; border-radius: 3px; }
        .grade-F { background: #dc3545; color: white; padding: 2px 8px; border-radius: 3px; }
        
        .division-I { background: #28a745; color: white; padding: 2px 10px; border-radius: 3px; }
        .division-II { background: #17a2b8; color: white; padding: 2px 10px; border-radius: 3px; }
        .division-III { background: #ffc107; color: #212529; padding: 2px 10px; border-radius: 3px; }
        .division-IV { background: #fd7e14; color: white; padding: 2px 10px; border-radius: 3px; }
        .division-0 { background: #dc3545; color: white; padding: 2px 10px; border-radius: 3px; }
        
        .summary {
            margin-top: 20px;
            padding: 10px;
            background: #e7f3ff;
            border-radius: 5px;
            border-left: 4px solid #3498db;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #dee2e6;
            font-size: 12px;
            color: #7f8c8d;
        }
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Academic Report</h1>
        <p>{{ $term->name ?? 'N/A' }} - {{ $academicYear->name ?? 'N/A' }}</p>
    </div>
    
    <div class="info-box">
        <table>
            <tr>
                <td class="label">Student Name</td>
                <td>{{ $student->full_name }}</td>
                <td class="label">Admission Number</td>
                <td>{{ $student->admission_number }}</td>
            </tr>
            <tr>
                <td class="label">Class</td>
                <td>{{ $student->class->form ?? '' }} {{ $student->class->stream ?? '' }}</td>
                <td class="label">Academic Year</td>
                <td>{{ $academicYear->name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">Term</td>
                <td>{{ $term->name ?? 'N/A' }}</td>
                <td class="label">Date Generated</td>
                <td>{{ date('F d, Y') }}</td>
            </tr>
        </table>
    </div>
    
    <h3>Grade Summary</h3>
    <table class="grade-table">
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
                    <td><span class="grade-{{ $gradeInfo['grade'] }}">{{ $gradeInfo['grade'] }}</span></td>
                    <td>{{ $gradeInfo['point'] }}</td>
                    <td>{{ $gradeInfo['remark'] }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background: #e8f4fd; font-weight: bold;">
                <td colspan="2">Total</td>
                <td>{{ $totalScore }}</td>
                <td colspan="3"></td>
            </tr>
            <tr style="background: #e8f4fd; font-weight: bold;">
                <td colspan="2">Average</td>
                <td>
                    @php
                        $avgScore = $subjectCount > 0 ? $totalScore / $subjectCount : 0;
                        $avgGradeInfo = getGradeInfo($avgScore);
                    @endphp
                    {{ number_format($avgScore, 1) }}%
                </td>
                <td><span class="grade-{{ $avgGradeInfo['grade'] }}">{{ $avgGradeInfo['grade'] }}</span></td>
                <td>{{ $avgGradeInfo['point'] }}</td>
                <td>{{ $avgGradeInfo['remark'] }}</td>
            </tr>
            <tr style="background: #d4edda; font-weight: bold;">
                <td colspan="2">Total Grade Points</td>
                <td>{{ $totalGradePoints }}</td>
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
                    <span style="margin-left: 10px; color: #6c757d;">({{ $divisionDescriptions[$division] ?? 'N/A' }})</span>
                </td>
            </tr>
        </tfoot>
    </table>
    
    <div class="summary">
        <h4 style="margin-top: 0;">Summary</h4>
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="padding: 5px;"><strong>Total Subjects:</strong> {{ $marks->count() }}</td>
                <td style="padding: 5px;"><strong>Average Score:</strong> {{ number_format($avgScore ?? 0, 1) }}%</td>
                <td style="padding: 5px;"><strong>Total Grade Points:</strong> {{ $totalGradePoints }}</td>
            </tr>
            <tr>
                <td style="padding: 5px;"><strong>Division:</strong> <span class="division-{{ $division }}">{{ $division }}</span></td>
                <td style="padding: 5px;"><strong>Status:</strong> {{ $division != '0' && $division != 'N/A' ? 'Passed' : 'Incomplete' }}</td>
                <td style="padding: 5px;"><strong>Generated:</strong> {{ date('F d, Y H:i:s') }}</td>
            </tr>
        </table>
    </div>
    
    <div class="footer">
        <p>&copy; {{ date('Y') }} Student Result and Ranking Management System</p>
        <p>This is a computer-generated report. No signature required.</p>
    </div>
</body>
</html>