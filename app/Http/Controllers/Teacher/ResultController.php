<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Mark;
use App\Models\Term;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ResultController extends Controller
{
    public function index()
    {
        $teacher = Auth::user();
        
        // Get classes where teacher is the class teacher
        $classTeacherOf = ClassModel::where('class_teacher_id', $teacher->id)
            ->where('is_active', true)
            ->with('students')
            ->get();
        
        // Get classes where teacher teaches a subject
        $assignedClasses = ClassModel::whereHas('teacherSubjects', function($query) use ($teacher) {
            $query->where('user_id', $teacher->id)
                  ->where('is_active', true);
        })->where('is_active', true)
          ->with('students')
          ->get();
        
        // Merge both collections
        $classes = $classTeacherOf->merge($assignedClasses)->unique('id');
        
        $terms = Term::where('is_active', true)->get();
        $academicYears = AcademicYear::where('is_active', true)->get();
        
        return view('teacher.results.index', compact(
            'classes', 
            'classTeacherOf',
            'assignedClasses',
            'terms', 
            'academicYears'
        ));
    }

    public function viewClassResults(Request $request)
    {
        $teacher = Auth::user();
        
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'term_id' => 'required|exists:terms,id',
            'academic_year_id' => 'required|exists:academic_years,id'
        ]);
        
        $class = ClassModel::with(['students'])->findOrFail($request->class_id);
        $term = Term::findOrFail($request->term_id);
        $academicYear = AcademicYear::findOrFail($request->academic_year_id);
        
        $isClassTeacher = $class->class_teacher_id == $teacher->id;
        $teachesSubject = $class->teacherSubjects()
            ->where('user_id', $teacher->id)
            ->where('is_active', true)
            ->exists();
        
        if (!$isClassTeacher && !$teachesSubject) {
            abort(403, 'You do not have access to this class.');
        }
        
        // Get subjects for this class
        $subjects = Subject::whereHas('teacherSubjects', function($query) use ($request) {
            $query->where('class_id', $request->class_id)
                  ->where('is_active', true);
        })->orderBy('name')->get();
        
        // Get students in this class
        $students = Student::where('class_id', $request->class_id)
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->orderBy('full_name')
            ->get();
        
        // Get all marks for this class, term, and academic year - include unpublished
        $marks = Mark::where('class_id', $request->class_id)
            ->where('term_id', $request->term_id)
            ->where('academic_year_id', $request->academic_year_id)
            ->get()
            ->groupBy('student_id');
        
        // Calculate subject averages
        $subjectAverages = [];
        foreach ($subjects as $subject) {
            $subjectMarks = Mark::where('class_id', $request->class_id)
                ->where('subject_id', $subject->id)
                ->where('term_id', $request->term_id)
                ->where('academic_year_id', $request->academic_year_id)
                ->get();
            
            // Get total score - check for marks column or total_score
            $scores = $subjectMarks->map(function($mark) {
                return $mark->marks ?? $mark->total_score ?? $mark->subject_score ?? 0;
            })->filter();
            
            $subjectAverages[] = [
                'subject' => $subject,
                'average' => $scores->count() > 0 ? round($scores->avg(), 1) : 0,
                'highest' => $scores->count() > 0 ? round($scores->max(), 1) : 0,
                'lowest' => $scores->count() > 0 ? round($scores->min(), 1) : 0,
                'count' => $scores->count(),
            ];
        }
        
        return view('teacher.results.class_results', compact(
            'class', 
            'students', 
            'subjects', 
            'marks', 
            'term', 
            'academicYear',
            'isClassTeacher',
            'subjectAverages'
        ));
    }

    public function viewStudentResults(Request $request)
    {
        $teacher = Auth::user();
        
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'academic_year_id' => 'required|exists:academic_years,id'
        ]);
        
        $student = Student::with(['class'])->findOrFail($request->student_id);
        $class = $student->class;
        $academicYear = AcademicYear::findOrFail($request->academic_year_id);
        
        // Check if teacher has access to this student's class
        $isClassTeacher = $class->class_teacher_id == $teacher->id;
        $teachesSubject = $class->teacherSubjects()
            ->where('user_id', $teacher->id)
            ->where('is_active', true)
            ->exists();
        
        if (!$isClassTeacher && !$teachesSubject) {
            abort(403, 'You do not have access to this student.');
        }
        
        // Get terms
        $terms = Term::where('is_active', true)->get();
        
        // Get all marks for this student - include unpublished
        $allMarks = Mark::where('student_id', $student->id)
            ->where('academic_year_id', $request->academic_year_id)
            ->with(['subject', 'term'])
            ->get()
            ->groupBy('term_id');
        
        // Determine which term to show
        $term = null;
        $marksForTerm = collect();
        
        if ($request->has('term_id') && $request->term_id) {
            $term = Term::find($request->term_id);
            if ($term) {
                $marksForTerm = Mark::where('student_id', $student->id)
                    ->where('academic_year_id', $request->academic_year_id)
                    ->where('term_id', $request->term_id)
                    ->with(['subject', 'term'])
                    ->get();
            }
        } else {
            // Get marks for the first term that has marks
            $firstTermWithMarks = $allMarks->keys()->first();
            if ($firstTermWithMarks) {
                $term = Term::find($firstTermWithMarks);
                $marksForTerm = $allMarks[$firstTermWithMarks] ?? collect();
            } else {
                // If no marks, use the first active term
                $term = $terms->first();
                $marksForTerm = collect();
            }
        }
        
        // If term is null, use first active term
        if (!$term) {
            $term = $terms->first();
        }
        
        // If marksForTerm is empty but we have a term, try to fetch marks
        if ($marksForTerm->isEmpty() && $term) {
            $marksForTerm = Mark::where('student_id', $student->id)
                ->where('academic_year_id', $request->academic_year_id)
                ->where('term_id', $term->id)
                ->with(['subject', 'term'])
                ->get();
        }
        
        return view('teacher.results.student_results', compact(
            'student',
            'class',
            'marksForTerm',
            'allMarks',
            'terms',
            'term',
            'academicYear'
        ));
    }

    public function printResults(Request $request)
    {
        $teacher = Auth::user();
        
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'term_id' => 'required|exists:terms,id',
            'academic_year_id' => 'required|exists:academic_years,id'
        ]);
        
        $class = ClassModel::with(['students'])->findOrFail($request->class_id);
        
        // Only class teacher can print results
        if ($class->class_teacher_id != $teacher->id) {
            abort(403, 'Only the class teacher can print results.');
        }
        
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
            ->whereNull('deleted_at')
            ->orderBy('full_name')
            ->get();
        
        // Get all marks - include unpublished
        $marks = Mark::where('class_id', $request->class_id)
            ->where('term_id', $request->term_id)
            ->where('academic_year_id', $request->academic_year_id)
            ->get()
            ->groupBy('student_id');
        
        return view('teacher.results.print', compact(
            'class', 
            'students', 
            'subjects', 
            'marks', 
            'term', 
            'academicYear'
        ));
    }

    public function show($id)
    {
        $teacher = Auth::user();
        
        $student = Student::with(['class'])->findOrFail($id);
        $class = $student->class;
        
        // Check if teacher has access to this student's class
        $isClassTeacher = $class->class_teacher_id == $teacher->id;
        $teachesSubject = $class->teacherSubjects()
            ->where('user_id', $teacher->id)
            ->where('is_active', true)
            ->exists();
        
        if (!$isClassTeacher && !$teachesSubject) {
            abort(403, 'You do not have access to this student.');
        }
        
        // Get active term and academic year
        $term = Term::where('is_active', true)->first();
        if (!$term) {
            $term = Term::first();
        }
        
        $academicYear = AcademicYear::where('is_active', true)->first();
        if (!$academicYear) {
            $academicYear = AcademicYear::first();
        }
        
        // Get marks for this student - don't filter by is_published
        $marks = Mark::where('student_id', $student->id)
            ->where('term_id', $term->id ?? 0)
            ->where('academic_year_id', $academicYear->id ?? 0)
            ->with(['subject', 'term'])
            ->get();
        
        // If no marks found with term and academic year, try without term
        if ($marks->isEmpty()) {
            $marks = Mark::where('student_id', $student->id)
                ->where('academic_year_id', $academicYear->id ?? 0)
                ->with(['subject', 'term'])
                ->get();
        }
        
        // If still no marks, try without academic year
        if ($marks->isEmpty()) {
            $marks = Mark::where('student_id', $student->id)
                ->with(['subject', 'term'])
                ->get();
        }
        
        // Get all terms for the dropdown
        $terms = Term::where('is_active', true)->get();
        if ($terms->isEmpty()) {
            $terms = Term::all();
        }
        
        // If no term set, get the first term with marks or first term
        if (!$term && $marks->isNotEmpty()) {
            $term = $marks->first()->term ?? $terms->first();
        }
        
        // Get all marks grouped by term for the dropdown
        $allMarks = Mark::where('student_id', $student->id)
            ->with(['subject', 'term'])
            ->get()
            ->groupBy('term_id');
        
        // If no marks in $allMarks, use the $marks collection
        if ($allMarks->isEmpty() && $marks->isNotEmpty()) {
            $allMarks = $marks->groupBy('term_id');
        }
        
        // For the view
        $marksForTerm = $marks;
        
        return view('teacher.results.student_results', compact(
            'student',
            'class',
            'marksForTerm',
            'allMarks',
            'terms',
            'term',
            'academicYear'
        ));
    }

    public function generateForm()
    {
        $teacher = Auth::user();
        
        // Get classes where teacher is assigned
        $classes = ClassModel::whereHas('teacherSubjects', function($query) use ($teacher) {
            $query->where('user_id', $teacher->id)
                  ->where('is_active', true);
        })->orWhere('class_teacher_id', $teacher->id)
          ->where('is_active', true)
          ->get();
        
        $terms = Term::where('is_active', true)->get();
        $academicYears = AcademicYear::where('is_active', true)->get();
        
        return view('teacher.results.generate', compact('classes', 'terms', 'academicYears'));
    }

    public function generate(Request $request)
    {
        $teacher = Auth::user();
        
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'term_id' => 'required|exists:terms,id',
            'academic_year_id' => 'required|exists:academic_years,id'
        ]);
        
        $class = ClassModel::findOrFail($request->class_id);
        $term = Term::findOrFail($request->term_id);
        $academicYear = AcademicYear::findOrFail($request->academic_year_id);
        
        // Check if teacher has access
        $hasAccess = $class->class_teacher_id == $teacher->id || 
            $class->teacherSubjects()->where('user_id', $teacher->id)->exists();
        
        if (!$hasAccess) {
            abort(403, 'You do not have access to this class.');
        }
        
        // Get students and marks
        $students = Student::where('class_id', $request->class_id)
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->orderBy('full_name')
            ->get();
        
        $subjects = Subject::whereHas('teacherSubjects', function($query) use ($request) {
            $query->where('class_id', $request->class_id)
                  ->where('is_active', true);
        })->orderBy('name')->get();
        
        $marks = Mark::where('class_id', $request->class_id)
            ->where('term_id', $request->term_id)
            ->where('academic_year_id', $request->academic_year_id)
            ->get()
            ->groupBy('student_id');
        
        return view('teacher.results.print', compact(
            'class', 'students', 'subjects', 'marks', 'term', 'academicYear'
        ));
    }
}