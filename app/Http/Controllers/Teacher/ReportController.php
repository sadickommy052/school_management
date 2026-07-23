<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Mark;
use App\Models\Term;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        try {
            $user = Auth::user();
            
            // Get student record using user_id
            $student = Student::with('class')->where('user_id', $user->id)->first();
            
            // If no student found, try to find by email or create
            if (!$student) {
                $student = Student::where('guardian_email', $user->email)
                    ->orWhere('full_name', $user->name)
                    ->first();
                
                if ($student) {
                    $student->update(['user_id' => $user->id]);
                }
            }
            
            if (!$student) {
                return redirect()->route('student.dashboard')
                    ->with('error', 'Student record not found. Please contact administrator.');
            }
            
            // Get academic year
            $academicYear = AcademicYear::where('is_current', true)->first();
            if (!$academicYear) {
                $academicYear = AcademicYear::where('is_active', true)->first();
            }
            
            // Get terms
            $terms = Term::where('is_active', true)->get();
            
            // Get selected term or default to first
            $termId = $request->get('term_id');
            $term = null;
            
            if ($termId) {
                $term = Term::find($termId);
            }
            
            if (!$term && $terms->isNotEmpty()) {
                $term = $terms->first();
            }
            
            // Default values
            $marks = collect();
            $totalSubjects = 0;
            $totalMarks = 0;
            $averageScore = 0;
            $rank = 'N/A';
            $division = 'N/A';
            
            if ($term) {
                $marks = Mark::with('subject')
                    ->where('student_id', $student->id)
                    ->where('term_id', $term->id)
                    ->where('is_published', 1)
                    ->get();
                
                $totalSubjects = $marks->unique('subject_id')->count();
                $totalMarks = $marks->count();
                $averageScore = $marks->avg('total_score') ?? 0;
                
                // Calculate division
                $totalGradePoints = 0;
                foreach ($marks as $mark) {
                    $gradeInfo = $this->getGradeInfo($mark->total_score ?? 0);
                    $totalGradePoints += $gradeInfo['point'];
                }
                $division = $this->getDivisionFromPoints($totalGradePoints);
                
                // Get rank
                $rank = $this->getStudentRank($student, $term->id);
            }
            
            return view('student.reports.index', compact(
                'student',
                'marks',
                'terms',
                'term',
                'academicYear',
                'totalSubjects',
                'totalMarks',
                'averageScore',
                'rank',
                'division'
            ));
            
        } catch (\Exception $e) {
            \Log::error('Student Report Error: ' . $e->getMessage());
            
            return redirect()->route('student.dashboard')
                ->with('error', 'Unable to load report: ' . $e->getMessage());
        }
    }

    public function download(Request $request)
    {
        try {
            $user = Auth::user();
            $student = Student::with('class')->where('user_id', $user->id)->first();
            
            if (!$student) {
                return redirect()->route('student.reports.index')
                    ->with('error', 'Student record not found.');
            }
            
            // Get academic year
            $academicYear = AcademicYear::where('is_current', true)->first();
            if (!$academicYear) {
                $academicYear = AcademicYear::where('is_active', true)->first();
            }
            
            // Get terms
            $terms = Term::where('is_active', true)->get();
            
            // Get selected term or default to first
            $termId = $request->get('term_id');
            $term = null;
            
            if ($termId) {
                $term = Term::find($termId);
            }
            
            if (!$term && $terms->isNotEmpty()) {
                $term = $terms->first();
            }
            
            // Get marks
            $marks = collect();
            if ($term) {
                $marks = Mark::with('subject')
                    ->where('student_id', $student->id)
                    ->where('term_id', $term->id)
                    ->where('is_published', 1)
                    ->get();
            }
            
            // Generate PDF
            $pdf = Pdf::loadView('student.reports.pdf', compact(
                'student',
                'marks',
                'term',
                'academicYear'
            ));
            
            // Download PDF
            return $pdf->download('student_report_' . $student->admission_number . '_' . date('Y-m-d') . '.pdf');
            
        } catch (\Exception $e) {
            \Log::error('PDF Download Error: ' . $e->getMessage());
            return redirect()->route('student.reports.index')
                ->with('error', 'Failed to download report: ' . $e->getMessage());
        }
    }

    private function getGradeInfo($score)
    {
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

    private function getDivisionFromPoints($points)
    {
        if ($points >= 7 && $points <= 17) return 'I';
        if ($points >= 18 && $points <= 21) return 'II';
        if ($points >= 22 && $points <= 25) return 'III';
        if ($points >= 26 && $points <= 33) return 'IV';
        if ($points >= 34 && $points <= 35) return '0';
        return 'N/A';
    }

    private function getStudentRank($student, $termId)
    {
        try {
            $classStudents = Student::where('class_id', $student->class_id)->get();
            
            if ($classStudents->isEmpty()) {
                return 'N/A';
            }
            
            $averages = [];
            foreach ($classStudents as $s) {
                $avg = Mark::where('student_id', $s->id)
                    ->where('term_id', $termId)
                    ->where('is_published', 1)
                    ->avg('total_score') ?? 0;
                $averages[$s->id] = $avg;
            }
            
            arsort($averages);
            
            $rank = 1;
            foreach ($averages as $id => $avg) {
                if ($id == $student->id) {
                    return $rank;
                }
                $rank++;
            }
            
            return 'N/A';
            
        } catch (\Exception $e) {
            return 'N/A';
        }
    }
}