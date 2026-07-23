<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Student;
use App\Models\ClassModel;
use App\Models\Subject;
use App\Models\Mark;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    public function index()
    {
        // ============================================
        // STATISTICS
        // ============================================
        $totalStudents = Student::count();
        $totalTeachers = User::where('role', 'teacher')->count();
        $totalClasses = ClassModel::count();
        $totalSubjects = Subject::count();
        $totalMarks = Mark::count();
        $publishedMarks = Mark::where('is_published', 1)->count();

        // ============================================
        // GROWTH CALCULATIONS
        // ============================================
        // Student Growth
        $lastMonthStudents = Student::where('created_at', '<', now()->subMonth())->count();
        $studentsGrowth = $lastMonthStudents > 0 
            ? round((($totalStudents - $lastMonthStudents) / $lastMonthStudents) * 100, 1) 
            : 0;

        // Teacher Growth
        $lastMonthTeachers = User::where('role', 'teacher')
            ->where('created_at', '<', now()->subMonth())
            ->count();
        $teachersGrowth = $lastMonthTeachers > 0 
            ? round((($totalTeachers - $lastMonthTeachers) / $lastMonthTeachers) * 100, 1) 
            : 0;

        // Class Growth
        $lastMonthClasses = ClassModel::where('created_at', '<', now()->subMonth())->count();
        $classesGrowth = $lastMonthClasses > 0 
            ? round((($totalClasses - $lastMonthClasses) / $lastMonthClasses) * 100, 1) 
            : 0;

        // Subject Growth
        $lastMonthSubjects = Subject::where('created_at', '<', now()->subMonth())->count();
        $subjectsGrowth = $lastMonthSubjects > 0 
            ? round((($totalSubjects - $lastMonthSubjects) / $lastMonthSubjects) * 100, 1) 
            : 0;

        // ============================================
        // GRADE DISTRIBUTION
        // ============================================
        $gradeDistribution = Mark::select('grade', DB::raw('count(*) as count'))
            ->whereNotNull('grade')
            ->where('is_published', 1)
            ->groupBy('grade')
            ->get()
            ->pluck('count', 'grade')
            ->toArray();

        $grades = ['A', 'B', 'C', 'D', 'F'];
        $gradeData = [];
        $gradeColors = ['#28a745', '#17a2b8', '#ffc107', '#fd7e14', '#dc3545'];
        $gradeLabels = ['A (Excellent)', 'B (Very Good)', 'C (Good)', 'D (Satisfactory)', 'F (Fail)'];
        
        foreach ($grades as $grade) {
            $gradeData[] = $gradeDistribution[$grade] ?? 0;
        }

        // ============================================
        // MONTHLY PERFORMANCE DATA (Last 6 Months)
        // ============================================
        $months = [];
        $performanceData = [];
        $passRateData = [];
        $studentCountData = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months[] = $date->format('M Y');
            
            // Average performance
            $avg = Mark::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->where('is_published', 1)
                ->avg('total_score') ?? 0;
            $performanceData[] = round($avg, 1);

            // Pass rate
            $total = Mark::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->where('is_published', 1)
                ->count();
            
            if ($total > 0) {
                $passed = Mark::whereMonth('created_at', $date->month)
                    ->whereYear('created_at', $date->year)
                    ->where('is_published', 1)
                    ->where('total_score', '>=', 50)
                    ->count();
                $passRateData[] = round(($passed / $total) * 100, 1);
            } else {
                $passRateData[] = 0;
            }

            // New students per month
            $studentCount = Student::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();
            $studentCountData[] = $studentCount;
        }

        // ============================================
        // RECENT ACTIVITIES
        // ============================================
        $recentActivities = collect();

        // Recent Students
        $students = Student::with('user')
            ->latest()
            ->take(5)
            ->get()
            ->map(function($student) {
                return (object) [
                    'description' => '<strong>' . $student->full_name . '</strong> registered as a new student',
                    'created_at' => $student->created_at,
                    'color' => 'primary',
                    'icon' => 'user-plus',
                    'type' => 'student'
                ];
            });

        // Recent Marks
        $marks = Mark::with(['student', 'subject'])
            ->where('is_published', 1)
            ->latest()
            ->take(5)
            ->get()
            ->map(function($mark) {
                return (object) [
                    'description' => '<strong>' . ($mark->student->full_name ?? 'Student') . '</strong> scored ' . 
                                    $mark->total_score . '% in <strong>' . ($mark->subject->name ?? 'Subject') . '</strong>',
                    'created_at' => $mark->created_at,
                    'color' => 'success',
                    'icon' => 'edit',
                    'type' => 'mark'
                ];
            });

        // Recent Teachers
        $teachers = User::where('role', 'teacher')
            ->latest()
            ->take(3)
            ->get()
            ->map(function($teacher) {
                return (object) [
                    'description' => '<strong>' . $teacher->name . '</strong> joined as a new teacher',
                    'created_at' => $teacher->created_at,
                    'color' => 'info',
                    'icon' => 'chalkboard-teacher',
                    'type' => 'teacher'
                ];
            });

        // Merge all activities and sort by date
        $recentActivities = $students->merge($marks)->merge($teachers)
            ->sortByDesc('created_at')
            ->take(10);

        // ============================================
        // TOP PERFORMING STUDENTS
        // ============================================
        $topStudents = Mark::select(
                'student_id',
                DB::raw('AVG(total_score) as avg_score'),
                DB::raw('COUNT(*) as subject_count')
            )
            ->where('is_published', 1)
            ->groupBy('student_id')
            ->having('subject_count', '>=', 3)
            ->orderBy('avg_score', 'desc')
            ->limit(5)
            ->with(['student'])
            ->get();

        // ============================================
        // SUBJECT PERFORMANCE
        // ============================================
        $subjectPerformance = Mark::select(
                'subject_id',
                DB::raw('AVG(total_score) as avg_score'),
                DB::raw('COUNT(*) as student_count'),
                DB::raw('SUM(CASE WHEN total_score >= 50 THEN 1 ELSE 0 END) as passed_count')
            )
            ->where('is_published', 1)
            ->groupBy('subject_id')
            ->with(['subject'])
            ->get();

        // ============================================
        // RECENT RESULTS (Last 5 Results)
        // ============================================
        $recentResults = Mark::with(['student', 'subject', 'class'])
            ->where('is_published', 1)
            ->latest()
            ->take(5)
            ->get();

        // ============================================
        // RETURN VIEW WITH ALL DATA
        // ============================================
        return view('admin.dashboard', compact(
            'totalStudents',
            'totalTeachers',
            'totalClasses',
            'totalSubjects',
            'totalMarks',
            'publishedMarks',
            'studentsGrowth',
            'teachersGrowth',
            'classesGrowth',
            'subjectsGrowth',
            'gradeData',
            'gradeLabels',
            'gradeColors',
            'months',
            'performanceData',
            'passRateData',
            'studentCountData',
            'recentActivities',
            'topStudents',
            'subjectPerformance',
            'recentResults'
        ));
    }

    /**
     * Show the profile page.
     */
    public function profile()
    {
        $user = Auth::user();
        $student = null;
        $teacherInfo = null;
        
        return view('profile', compact('user', 'student', 'teacherInfo'));
    }

    /**
     * Update user profile.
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

            return redirect()->route('admin.profile')
                ->with('success', 'Profile updated successfully!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Profile update error: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Failed to update profile: ' . $e->getMessage())
                ->withInput();
        }
    }
}