<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Mark;
use App\Models\Student;
use App\Models\TeacherSubject;
use App\Models\ClassModel;
use App\Models\Subject;
use App\Models\Term;
use App\Models\AcademicYear;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    /**
     * Display the teacher dashboard.
     */
    public function index()
    {
        try {
            $teacher = Auth::user();

            // Check if teacher is a class teacher
            $isClassTeacher = false;
            $classTeacherOf = null;
            
            $classTeacherOf = ClassModel::where('class_teacher_id', $teacher->id)
                ->where('is_active', true)
                ->first();
            
            if ($classTeacherOf) {
                $isClassTeacher = true;
            }

            // Get assigned classes and subjects for subject teaching
            $assignments = TeacherSubject::with(['class', 'subject'])
                ->where('user_id', $teacher->id)
                ->where('is_active', true)
                ->get();

            // Get all classes the teacher is involved with
            $assignedClasses = collect();
            if ($isClassTeacher && $classTeacherOf) {
                $assignedClasses->push($classTeacherOf);
            }
            
            foreach ($assignments as $assignment) {
                if ($assignment->class && !$assignedClasses->contains('id', $assignment->class->id)) {
                    $assignedClasses->push($assignment->class);
                }
            }

            // Get all subjects the teacher teaches
            $subjectIds = $assignments->pluck('subject_id')->unique()->toArray();
            $subjects = Subject::whereIn('id', $subjectIds)
                ->where('is_active', true)
                ->get();

            // Count students across all assigned classes
            $totalStudents = Student::whereIn('class_id', $assignedClasses->pluck('id'))
                ->where('is_active', true)
                ->count();
            
            $totalSubjects = $subjects->count();
            $totalClasses = $assignedClasses->count();
            
            // Marks statistics
            $totalMarks = Mark::where('teacher_id', $teacher->id)->count();
            $publishedMarks = Mark::where('teacher_id', $teacher->id)
                ->where('is_published', 1)
                ->count();
            
            // Average marks
            $averageMarks = Mark::where('teacher_id', $teacher->id)
                ->where('is_published', 1)
                ->avg('total_score') ?? 0;

            // Get recent marks entered
            $recentMarks = Mark::with(['student', 'subject', 'class'])
                ->where('teacher_id', $teacher->id)
                ->latest()
                ->take(10)
                ->get();

            // Get students for class teacher
            $classStudents = [];
            if ($isClassTeacher && $classTeacherOf) {
                $classStudents = Student::where('class_id', $classTeacherOf->id)
                    ->where('is_active', true)
                    ->orderBy('full_name')
                    ->get();
            }

            // Get class performance statistics
            $classPerformance = [];
            foreach ($assignedClasses as $class) {
                $classMarks = Mark::where('teacher_id', $teacher->id)
                    ->where('class_id', $class->id)
                    ->where('is_published', 1)
                    ->get();
                
                $classPerformance[] = [
                    'class' => $class,
                    'total_students' => Student::where('class_id', $class->id)
                        ->where('is_active', true)
                        ->count(),
                    'total_marks' => $classMarks->count(),
                    'average_score' => $classMarks->avg('total_score') ?? 0,
                    'pass_rate' => $classMarks->count() > 0 
                        ? round(($classMarks->where('total_score', '>=', 50)->count() / $classMarks->count()) * 100, 1) 
                        : 0,
                ];
            }

            // Get grade distribution for teacher's subjects
            $gradeDistribution = Mark::select('grade', DB::raw('count(*) as count'))
                ->where('teacher_id', $teacher->id)
                ->where('is_published', 1)
                ->whereNotNull('grade')
                ->groupBy('grade')
                ->get()
                ->pluck('count', 'grade')
                ->toArray();

            $grades = ['A', 'B', 'C', 'D', 'F'];
            $gradeData = [];
            foreach ($grades as $grade) {
                $gradeData[] = $gradeDistribution[$grade] ?? 0;
            }

            // Monthly performance data for last 6 months
            $months = [];
            $performanceData = [];
            for ($i = 5; $i >= 0; $i--) {
                $date = now()->subMonths($i);
                $months[] = $date->format('M Y');
                
                $avg = Mark::where('teacher_id', $teacher->id)
                    ->whereMonth('created_at', $date->month)
                    ->whereYear('created_at', $date->year)
                    ->where('is_published', 1)
                    ->avg('total_score') ?? 0;
                $performanceData[] = round($avg, 1);
            }

            // Get subjects with marks count
            $subjectMarksCount = Mark::select('subject_id', DB::raw('count(*) as count'))
                ->where('teacher_id', $teacher->id)
                ->where('is_published', 1)
                ->groupBy('subject_id')
                ->with(['subject'])
                ->get();

            // Get recent activities
            $recentActivities = collect();

            $recentMarksActivity = Mark::with(['student', 'subject'])
                ->where('teacher_id', $teacher->id)
                ->latest()
                ->take(5)
                ->get()
                ->map(function($mark) {
                    return (object) [
                        'description' => 'Recorded marks for <strong>' . 
                                        ($mark->student->full_name ?? 'Student') . 
                                        '</strong> in <strong>' . 
                                        ($mark->subject->name ?? 'Subject') . 
                                        '</strong> (Score: ' . $mark->total_score . '%)',
                        'created_at' => $mark->created_at,
                        'color' => 'success',
                        'icon' => 'edit',
                        'type' => 'mark'
                    ];
                });

            $recentActivities = $recentMarksActivity;

            // Get active terms and academic years
            $terms = Term::where('is_active', true)->get();
            $academicYears = AcademicYear::where('is_active', true)->get();

            return view('teacher.dashboard', compact(
                'teacher',
                'isClassTeacher',
                'classTeacherOf',
                'assignments',
                'assignedClasses',
                'subjects',
                'totalStudents',
                'totalSubjects',
                'totalClasses',
                'totalMarks',
                'publishedMarks',
                'averageMarks',
                'recentMarks',
                'classStudents',
                'classPerformance',
                'gradeData',
                'grades',
                'months',
                'performanceData',
                'subjectMarksCount',
                'recentActivities',
                'terms',
                'academicYears'
            ));

        } catch (\Exception $e) {
            \Log::error('Teacher Dashboard error: ' . $e->getMessage() . ' on line ' . $e->getLine());
            
            return view('teacher.dashboard', [
                'teacher' => Auth::user(),
                'isClassTeacher' => false,
                'classTeacherOf' => null,
                'assignments' => collect([]),
                'assignedClasses' => collect([]),
                'subjects' => collect([]),
                'totalStudents' => 0,
                'totalSubjects' => 0,
                'totalClasses' => 0,
                'totalMarks' => 0,
                'publishedMarks' => 0,
                'averageMarks' => 0,
                'recentMarks' => collect([]),
                'classStudents' => [],
                'classPerformance' => [],
                'gradeData' => [0, 0, 0, 0, 0],
                'grades' => ['A', 'B', 'C', 'D', 'F'],
                'months' => [],
                'performanceData' => [],
                'subjectMarksCount' => collect([]),
                'recentActivities' => collect([]),
                'terms' => collect([]),
                'academicYears' => collect([]),
                'error' => 'Unable to load dashboard data'
            ]);
        }
    }

    /**
     * Show the teacher profile page.
     */
    public function profile()
    {
        $user = Auth::user();
        $student = null;
        $teacherInfo = User::where('id', $user->id)->with(['subjects'])->first();
        
        return view('profile', compact('user', 'student', 'teacherInfo'));
    }

    /**
     * Update teacher profile.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'password' => 'nullable|min:8|confirmed',
        ]);

        try {
            DB::beginTransaction();
            
            $user->name = $request->name;
            $user->email = $request->email;
            $user->phone = $request->phone ?? $user->phone;
            $user->address = $request->address ?? $user->address;
            
            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }
            $user->save();
            
            DB::commit();

            return redirect()->route('teacher.profile')
                ->with('success', 'Profile updated successfully!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Profile update error: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Failed to update profile: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Get class performance data.
     */
    public function getClassPerformance($classId)
    {
        $teacher = Auth::user();
        
        $class = ClassModel::with(['students'])
            ->where('id', $classId)
            ->where(function($query) use ($teacher) {
                $query->where('class_teacher_id', $teacher->id)
                    ->orWhereHas('teacherSubjects', function($q) use ($teacher) {
                        $q->where('user_id', $teacher->id)
                            ->where('is_active', true);
                    });
            })
            ->firstOrFail();

        $students = Student::where('class_id', $classId)
            ->where('is_active', true)
            ->orderBy('full_name')
            ->get();

        $marks = Mark::where('teacher_id', $teacher->id)
            ->where('class_id', $classId)
            ->where('is_published', 1)
            ->with(['subject', 'student'])
            ->get();

        $subjects = Subject::whereHas('teacherSubjects', function($query) use ($classId, $teacher) {
            $query->where('class_id', $classId)
                ->where('user_id', $teacher->id)
                ->where('is_active', true);
        })->get();

        return view('teacher.class_performance', compact(
            'class',
            'students',
            'marks',
            'subjects'
        ));
    }

    /**
     * Export class performance data.
     */
    public function exportClassPerformance(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
        ]);

        $teacher = Auth::user();
        $class = ClassModel::findOrFail($request->class_id);
        
        $students = Student::where('class_id', $request->class_id)
            ->where('is_active', true)
            ->orderBy('full_name')
            ->get();

        $marks = Mark::where('teacher_id', $teacher->id)
            ->where('class_id', $request->class_id)
            ->where('is_published', 1)
            ->with(['subject', 'student'])
            ->get();

        $fileName = 'class_performance_' . $class->name . '_' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];

        $callback = function() use ($students, $marks) {
            $file = fopen('php://output', 'w');
            
            // Headers
            fputcsv($file, ['Student Name', 'Student ID', 'Subject', 'Score', 'Grade', 'Division', 'Date']);
            
            // Data rows
            foreach ($students as $student) {
                $studentMarks = $marks->where('student_id', $student->id);
                if ($studentMarks->isEmpty()) {
                    fputcsv($file, [
                        $student->full_name,
                        $student->admission_number,
                        'N/A',
                        '0',
                        'N/A',
                        'N/A',
                        'N/A'
                    ]);
                } else {
                    foreach ($studentMarks as $mark) {
                        fputcsv($file, [
                            $student->full_name,
                            $student->admission_number,
                            $mark->subject->name ?? 'N/A',
                            $mark->total_score ?? 0,
                            $mark->grade ?? 'N/A',
                            $mark->division ?? 'N/A',
                            $mark->created_at->format('d M Y')
                        ]);
                    }
                }
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}