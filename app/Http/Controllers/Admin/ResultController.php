<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Mark;
use App\Models\Term;
use App\Models\AcademicYear;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResultController extends Controller
{
    /**
     * Display the results management page with student results from marks table.
     */
    public function index()
    {
        // Get all classes with their students
        $classes = ClassModel::where('is_active', true)->with('students')->get();
        
        // Get all teachers (users with role teacher)
        $teachers = User::where('role', 'teacher')->where('is_active', true)->get();
        
        // Get all active terms and academic years
        $terms = Term::where('is_active', true)->get();
        $academicYears = AcademicYear::where('is_active', true)->get();
        
        // Get all published marks with relationships
        $marks = Mark::with(['student', 'subject', 'class', 'term', 'academicYear', 'teacher'])
            ->where('is_published', 1)
            ->latest()
            ->paginate(20);
        
        // Statistics
        $totalStudents = Student::count();
        $totalMarks = Mark::count();
        $publishedMarks = Mark::where('is_published', 1)->count();
        
        return view('admin.results.index', compact(
            'classes',
            'teachers',
            'terms',
            'academicYears',
            'marks',
            'totalStudents',
            'totalMarks',
            'publishedMarks'
        ));
    }

    /**
     * Show the form for generating results.
     */
    public function generateForm()
    {
        $classes = ClassModel::where('is_active', true)->get();
        $terms = Term::where('is_active', true)->get();
        $academicYears = AcademicYear::where('is_active', true)->get();
        
        return view('admin.results.generate', compact('classes', 'terms', 'academicYears'));
    }

    /**
     * Generate results summary for a class.
     */
    public function generate(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'term_id' => 'required|exists:terms,id',
            'academic_year_id' => 'required|exists:academic_years,id'
        ]);

        $class = ClassModel::findOrFail($request->class_id);
        $term = Term::findOrFail($request->term_id);
        $academicYear = AcademicYear::findOrFail($request->academic_year_id);
        
        // Get subjects for this class
        $subjects = Subject::whereHas('teacherSubjects', function($query) use ($request) {
            $query->where('class_id', $request->class_id)
                  ->where('is_active', true);
        })->orderBy('name')->get();
        
        // Get students in this class
        $students = Student::where('class_id', $request->class_id)
            ->where('is_active', true)
            ->orderBy('full_name')
            ->get();
        
        // Get all marks for this class, term, and academic year
        $marks = Mark::where('class_id', $request->class_id)
            ->where('term_id', $request->term_id)
            ->where('academic_year_id', $request->academic_year_id)
            ->where('is_published', 1)
            ->get()
            ->groupBy('student_id');
        
        $generatedCount = 0;
        $results = [];
        
        foreach ($students as $student) {
            $studentMarks = $marks[$student->id] ?? collect();
            $total = $studentMarks->sum('total_score');
            $count = $studentMarks->count();
            $average = $count > 0 ? round($total / $count, 1) : 0;
            
            // Get grade info
            $gradeInfo = Mark::getGradeInfo($average);
            
            $results[] = [
                'student' => $student,
                'total' => $total,
                'average' => $average,
                'grade' => $gradeInfo['grade'],
                'division' => $gradeInfo['division'],
                'remarks' => $gradeInfo['remarks'],
                'subject_count' => $count,
                'marks' => $studentMarks
            ];
            $generatedCount++;
        }
        
        return view('admin.results.generated', compact(
            'class', 
            'term', 
            'academicYear',
            'results',
            'subjects',
            'generatedCount'
        ));
    }

    /**
     * View results for a specific class (POST method).
     */
    public function viewClassResults(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'term_id' => 'required|exists:terms,id',
            'academic_year_id' => 'required|exists:academic_years,id'
        ]);
        
        $class = ClassModel::with(['students', 'classTeacher'])->findOrFail($request->class_id);
        $term = Term::findOrFail($request->term_id);
        $academicYear = AcademicYear::findOrFail($request->academic_year_id);
        
        // Get subjects for this class
        $subjects = Subject::whereHas('teacherSubjects', function($query) use ($request) {
            $query->where('class_id', $request->class_id)
                  ->where('is_active', true);
        })->orderBy('name')->get();
        
        // Get students in this class
        $students = Student::where('class_id', $request->class_id)
            ->where('is_active', true)
            ->orderBy('full_name')
            ->get();
        
        // Get all marks for this class, term, and academic year
        $marks = Mark::where('class_id', $request->class_id)
            ->where('term_id', $request->term_id)
            ->where('academic_year_id', $request->academic_year_id)
            ->where('is_published', 1)
            ->with(['subject'])
            ->get()
            ->groupBy('student_id');
        
        // Calculate subject averages
        $subjectAverages = [];
        foreach ($subjects as $subject) {
            $subjectMarks = Mark::where('class_id', $request->class_id)
                ->where('subject_id', $subject->id)
                ->where('term_id', $request->term_id)
                ->where('academic_year_id', $request->academic_year_id)
                ->where('is_published', 1)
                ->get();
            
            $scores = $subjectMarks->pluck('total_score')->filter();
            $subjectAverages[] = [
                'subject' => $subject,
                'average' => $scores->count() > 0 ? round($scores->avg(), 1) : 0,
                'highest' => $scores->count() > 0 ? round($scores->max(), 1) : 0,
                'lowest' => $scores->count() > 0 ? round($scores->min(), 1) : 0,
                'count' => $scores->count(),
            ];
        }
        
        return view('admin.results.class_results', compact(
            'class', 
            'students', 
            'subjects', 
            'marks', 
            'term', 
            'academicYear',
            'subjectAverages'
        ));
    }

    /**
     * View results for a specific student (POST method).
     */
    public function viewStudentResults(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'academic_year_id' => 'required|exists:academic_years,id'
        ]);
        
        $student = Student::with(['class'])->findOrFail($request->student_id);
        $class = $student->class;
        $academicYear = AcademicYear::findOrFail($request->academic_year_id);
        
        // Get terms
        $terms = Term::where('is_active', true)->get();
        
        // Get marks for this student
        $marks = Mark::where('student_id', $student->id)
            ->where('academic_year_id', $request->academic_year_id)
            ->where('is_published', 1)
            ->with(['subject', 'term'])
            ->get()
            ->groupBy('term_id');
        
        // Get marks for the selected term
        $term = $terms->first();
        if ($request->has('term_id') && $request->term_id) {
            $term = Term::find($request->term_id);
            $marksForTerm = Mark::where('student_id', $student->id)
                ->where('academic_year_id', $request->academic_year_id)
                ->where('term_id', $request->term_id)
                ->where('is_published', 1)
                ->with(['subject', 'term'])
                ->get();
        } else {
            $firstTermWithMarks = $marks->keys()->first();
            if ($firstTermWithMarks) {
                $term = Term::find($firstTermWithMarks);
                $marksForTerm = $marks[$firstTermWithMarks] ?? collect();
            } else {
                $marksForTerm = collect();
            }
        }
        
        // Calculate summary
        $total = $marksForTerm->sum('total_score');
        $count = $marksForTerm->count();
        $average = $count > 0 ? round($total / $count, 1) : 0;
        $gradeInfo = Mark::getGradeInfo($average);
        
        $summary = [
            'total' => $total,
            'average' => $average,
            'grade' => $gradeInfo['grade'],
            'grade_point' => $gradeInfo['grade_point'],
            'division' => $gradeInfo['division'],
            'remarks' => $gradeInfo['remarks'],
            'subject_count' => $count,
        ];
        
        return view('admin.results.student_results', compact(
            'student',
            'class',
            'marksForTerm',
            'marks',
            'terms',
            'term',
            'academicYear',
            'summary'
        ));
    }

    /**
     * Show a single mark record.
     */
    public function show(Mark $mark)
    {
        $mark->load(['student', 'subject', 'class', 'term', 'academicYear', 'teacher']);
        return view('admin.results.show', compact('mark'));
    }

    /**
     * Print a student's marks.
     */
    public function print(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'term_id' => 'required|exists:terms,id',
            'academic_year_id' => 'required|exists:academic_years,id'
        ]);
        
        $student = Student::with(['class'])->findOrFail($request->student_id);
        $term = Term::findOrFail($request->term_id);
        $academicYear = AcademicYear::findOrFail($request->academic_year_id);
        
        $marks = Mark::where('student_id', $student->id)
            ->where('term_id', $request->term_id)
            ->where('academic_year_id', $request->academic_year_id)
            ->where('is_published', 1)
            ->with(['subject'])
            ->get();
        
        $total = $marks->sum('total_score');
        $count = $marks->count();
        $average = $count > 0 ? round($total / $count, 1) : 0;
        $gradeInfo = Mark::getGradeInfo($average);
        
        return view('admin.results.print', compact(
            'student',
            'marks',
            'term',
            'academicYear',
            'total',
            'average',
            'gradeInfo'
        ));
    }

    /**
     * Delete a mark.
     */
    public function destroy(Mark $mark)
    {
        $mark->delete();
        
        return redirect()->route('admin.results.index')
            ->with('success', 'Mark deleted successfully!');
    }

    /**
     * Publish marks for a class.
     */
    public function publishResults(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'term_id' => 'required|exists:terms,id',
            'academic_year_id' => 'required|exists:academic_years,id'
        ]);
        
        $updated = Mark::where('class_id', $request->class_id)
            ->where('term_id', $request->term_id)
            ->where('academic_year_id', $request->academic_year_id)
            ->update(['is_published' => 1]);
        
        return redirect()->back()->with('success', $updated . ' marks published successfully!');
    }

    /**
     * Unpublish marks for a class.
     */
    public function unpublishResults(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'term_id' => 'required|exists:terms,id',
            'academic_year_id' => 'required|exists:academic_years,id'
        ]);
        
        $updated = Mark::where('class_id', $request->class_id)
            ->where('term_id', $request->term_id)
            ->where('academic_year_id', $request->academic_year_id)
            ->update(['is_published' => 0]);
        
        return redirect()->back()->with('success', $updated . ' marks unpublished successfully!');
    }

    /**
     * Print marks for a class.
     */
    public function printResults(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'term_id' => 'required|exists:terms,id',
            'academic_year_id' => 'required|exists:academic_years,id'
        ]);
        
        $class = ClassModel::with(['students', 'classTeacher'])->findOrFail($request->class_id);
        $term = Term::findOrFail($request->term_id);
        $academicYear = AcademicYear::findOrFail($request->academic_year_id);
        
        $subjects = Subject::whereHas('teacherSubjects', function($query) use ($request) {
            $query->where('class_id', $request->class_id)
                  ->where('is_active', true);
        })->orderBy('name')->get();
        
        $students = Student::where('class_id', $request->class_id)
            ->where('is_active', true)
            ->orderBy('full_name')
            ->get();
        
        $marks = Mark::where('class_id', $request->class_id)
            ->where('term_id', $request->term_id)
            ->where('academic_year_id', $request->academic_year_id)
            ->where('is_published', 1)
            ->get()
            ->groupBy('student_id');
        
        return view('admin.results.print_class', compact(
            'class', 
            'students', 
            'subjects', 
            'marks', 
            'term', 
            'academicYear'
        ));
    }

    /**
     * Bulk generate results for multiple classes.
     */
    public function bulkGenerate(Request $request)
    {
        $request->validate([
            'class_ids' => 'required|array',
            'class_ids.*' => 'exists:classes,id',
            'term_id' => 'required|exists:terms,id',
            'academic_year_id' => 'required|exists:academic_years,id'
        ]);

        $classes = ClassModel::whereIn('id', $request->class_ids)->get();
        $term = Term::find($request->term_id);
        $academicYear = AcademicYear::find($request->academic_year_id);
        
        $totalGenerated = 0;
        $classResults = [];
        
        foreach ($classes as $class) {
            $subjects = Subject::whereHas('teacherSubjects', function($query) use ($class) {
                $query->where('class_id', $class->id)
                      ->where('is_active', true);
            })->get();
            
            $students = Student::where('class_id', $class->id)
                ->where('is_active', true)
                ->get();
            
            $marks = Mark::where('class_id', $class->id)
                ->where('term_id', $request->term_id)
                ->where('academic_year_id', $request->academic_year_id)
                ->where('is_published', 1)
                ->get()
                ->groupBy('student_id');
            
            $classCount = 0;
            foreach ($students as $student) {
                $studentMarks = $marks[$student->id] ?? collect();
                $total = $studentMarks->sum('total_score');
                $count = $studentMarks->count();
                $average = $count > 0 ? round($total / $count, 1) : 0;
                $gradeInfo = Mark::getGradeInfo($average);
                
                // Store in session or return as view
                $classCount++;
                $totalGenerated++;
            }
            
            $classResults[] = [
                'class' => $class,
                'count' => $classCount
            ];
        }
        
        return redirect()->route('admin.results.index')
            ->with('success', 'Results generated for ' . $totalGenerated . ' students across ' . $classes->count() . ' classes!');
    }

    /**
     * Export marks as CSV.
     */
    public function exportResults(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'term_id' => 'required|exists:terms,id',
            'academic_year_id' => 'required|exists:academic_years,id'
        ]);
        
        $class = ClassModel::findOrFail($request->class_id);
        $term = Term::findOrFail($request->term_id);
        $academicYear = AcademicYear::findOrFail($request->academic_year_id);
        
        $subjects = Subject::whereHas('teacherSubjects', function($query) use ($request) {
            $query->where('class_id', $request->class_id)
                  ->where('is_active', true);
        })->orderBy('name')->get();
        
        $students = Student::where('class_id', $request->class_id)
            ->where('is_active', true)
            ->orderBy('full_name')
            ->get();
        
        $marks = Mark::where('class_id', $request->class_id)
            ->where('term_id', $request->term_id)
            ->where('academic_year_id', $request->academic_year_id)
            ->where('is_published', 1)
            ->get()
            ->groupBy('student_id');
        
        $fileName = 'results_' . $class->name . '_' . $term->name . '_' . $academicYear->name . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];
        
        $callback = function() use ($students, $subjects, $marks) {
            $file = fopen('php://output', 'w');
            
            $headers = ['Student Name', 'Student ID'];
            foreach ($subjects as $subject) {
                $headers[] = $subject->name;
            }
            $headers[] = 'Total';
            $headers[] = 'Average';
            $headers[] = 'Grade';
            $headers[] = 'Division';
            fputcsv($file, $headers);
            
            foreach ($students as $student) {
                $row = [$student->full_name, $student->admission_number];
                $total = 0;
                $count = 0;
                
                foreach ($subjects as $subject) {
                    $mark = isset($marks[$student->id]) ? $marks[$student->id]->where('subject_id', $subject->id)->first() : null;
                    $score = $mark ? $mark->total_score : 0;
                    $row[] = $score;
                    if ($score > 0) {
                        $total += $score;
                        $count++;
                    }
                }
                
                $average = $count > 0 ? round($total / $count, 1) : 0;
                $gradeInfo = Mark::getGradeInfo($average);
                $row[] = $total;
                $row[] = $average;
                $row[] = $gradeInfo['grade'];
                $row[] = $gradeInfo['division'];
                
                fputcsv($file, $row);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export marks as CSV (GET method).
     */
    public function export(Request $request)
    {
        if ($request->has('class_id') && $request->has('term_id') && $request->has('academic_year_id')) {
            return $this->exportResults($request);
        }
        
        $classes = ClassModel::where('is_active', true)->get();
        $terms = Term::where('is_active', true)->get();
        $academicYears = AcademicYear::where('is_active', true)->get();
        
        return view('admin.results.export', compact('classes', 'terms', 'academicYears'));
    }

    /**
     * Export marks as PDF.
     */
    public function exportPdf(Request $request)
    {
        return redirect()->route('admin.results.export', $request->all());
    }

    /**
     * Get marks for a specific student (GET method).
     */
    public function studentResults($studentId)
    {
        $student = Student::with(['class'])->findOrFail($studentId);
        
        $marks = Mark::where('student_id', $studentId)
            ->where('is_published', 1)
            ->with(['subject', 'term', 'academicYear', 'class'])
            ->orderBy('academic_year_id', 'desc')
            ->orderBy('term_id', 'desc')
            ->get()
            ->groupBy('term_id');
        
        $terms = Term::where('is_active', true)->get();
        $academicYears = AcademicYear::where('is_active', true)->get();
        
        return view('admin.results.student_results_all', compact(
            'student',
            'marks',
            'terms',
            'academicYears'
        ));
    }

    /**
     * Get marks for a specific class (GET method).
     */
    public function classResults($classId)
    {
        $class = ClassModel::with(['classTeacher'])->findOrFail($classId);
        
        $marks = Mark::where('class_id', $classId)
            ->where('is_published', 1)
            ->with(['student', 'subject', 'term', 'academicYear'])
            ->get()
            ->groupBy('term_id');
        
        $students = Student::where('class_id', $classId)
            ->where('is_active', true)
            ->orderBy('full_name')
            ->get();
        
        $terms = Term::where('is_active', true)->get();
        $academicYears = AcademicYear::where('is_active', true)->get();
        
        return view('admin.results.class_results_all', compact(
            'class',
            'marks',
            'students',
            'terms',
            'academicYears'
        ));
    }

    /**
     * Get marks for a specific term (GET method).
     */
    public function termResults($termId)
    {
        $term = Term::findOrFail($termId);
        
        $marks = Mark::where('term_id', $termId)
            ->where('is_published', 1)
            ->with(['student', 'class', 'academicYear', 'subject'])
            ->paginate(20);
        
        $classes = ClassModel::where('is_active', true)->get();
        $academicYears = AcademicYear::where('is_active', true)->get();
        
        return view('admin.results.term_results', compact(
            'term',
            'marks',
            'classes',
            'academicYears'
        ));
    }
}