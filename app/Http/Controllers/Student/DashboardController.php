<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Mark;
use App\Models\Subject;
use App\Models\ClassModel;
use App\Models\Term;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    /**
     * Display the student dashboard.
     */
    public function index()
    {
        try {
            $user = Auth::user();
            
            // Get student record using the user_id relationship
            $student = Student::where('user_id', $user->id)->first();
            
            // Default empty data
            $data = [
                'student' => $student,
                'totalSubjects' => 0,
                'averageScore' => 0,
                'totalMarks' => 0,
                'rank' => 'N/A',
                'division' => 'N/A',
                'grade' => 'N/A',
                'subjects' => collect([]),
                'recentMarks' => collect([]),
                'gradeDistribution' => ['A' => 0, 'B' => 0, 'C' => 0, 'D' => 0, 'F' => 0],
                'class' => null,
                'terms' => collect([]),
                'academicYears' => collect([]),
                'marksByTerm' => collect([]),
                'performanceData' => [],
                'subjectLabels' => [],
                'upcomingExams' => 0,
                'attendance' => 0,
            ];
            
            if ($student) {
                // Get the student's class
                $class = $student->class;
                $data['class'] = $class;
                
                // Get active terms and academic years
                $data['terms'] = Term::where('is_active', true)->get();
                $data['academicYears'] = AcademicYear::where('is_active', true)->get();
                
                // Get published marks for this student
                $marks = Mark::with(['subject', 'term', 'academicYear'])
                    ->where('student_id', $student->id)
                    ->where('is_published', 1)
                    ->get();
                
                if ($marks->isNotEmpty()) {
                    // Calculate statistics
                    $data['totalSubjects'] = $marks->unique('subject_id')->count();
                    $data['totalMarks'] = $marks->count();
                    $data['averageScore'] = round($marks->avg('total_score') ?? 0, 1);
                    
                    // Get grade distribution
                    $data['gradeDistribution'] = $this->getGradeDistribution($marks);
                    
                    // Get grade and division from first mark
                    $firstMark = $marks->first();
                    $data['grade'] = $firstMark ? $firstMark->grade : 'N/A';
                    $data['division'] = $firstMark ? $firstMark->division : 'N/A';
                    
                    // Get subjects with marks
                    $subjectIds = $marks->pluck('subject_id')->unique()->toArray();
                    if (!empty($subjectIds)) {
                        $subjects = Subject::whereIn('id', $subjectIds)
                            ->orderBy('name')
                            ->get();
                        
                        foreach ($subjects as $subject) {
                            $subjectMarks = $marks->where('subject_id', $subject->id);
                            $subject->average = round($subjectMarks->avg('total_score') ?? 0, 1);
                            $latest = $subjectMarks->sortByDesc('created_at')->first();
                            $subject->grade = $latest ? $latest->grade : 'N/A';
                            $subject->total_score = $latest ? $latest->total_score : 0;
                            $subject->remarks = $latest ? $latest->remarks : 'N/A';
                            $subject->division = $latest ? $latest->division : 'N/A';
                            $subject->subject_count = $subjectMarks->count();
                        }
                        
                        $data['subjects'] = $subjects;
                        
                        // Prepare chart data
                        $data['subjectLabels'] = $subjects->pluck('name')->toArray();
                        $data['performanceData'] = $subjects->pluck('average')->toArray();
                    }
                    
                    // Get recent marks
                    $data['recentMarks'] = $marks->sortByDesc('created_at')->take(5);
                    
                    // Get marks by term
                    $data['marksByTerm'] = $marks->groupBy('term_id');
                    
                    // Get rank and division
                    $rankData = $this->getStudentRank($student);
                    $data['rank'] = $rankData['rank'];
                    $data['division'] = $rankData['division'] ?? $data['division'];
                }
                
                // Calculate attendance (example - you can implement actual attendance)
                $data['attendance'] = $this->calculateAttendance($student);
                
                // Get upcoming exams (example - you can implement actual exams)
                $data['upcomingExams'] = $this->getUpcomingExams($student);
            }
            
            return view('student.dashboard', $data);
            
        } catch (\Exception $e) {
            \Log::error('Student Dashboard error: ' . $e->getMessage() . ' on line ' . $e->getLine());
            
            return view('student.dashboard', [
                'student' => null,
                'totalSubjects' => 0,
                'averageScore' => 0,
                'totalMarks' => 0,
                'rank' => 'N/A',
                'division' => 'N/A',
                'grade' => 'N/A',
                'subjects' => collect([]),
                'recentMarks' => collect([]),
                'gradeDistribution' => ['A' => 0, 'B' => 0, 'C' => 0, 'D' => 0, 'F' => 0],
                'class' => null,
                'terms' => collect([]),
                'academicYears' => collect([]),
                'marksByTerm' => collect([]),
                'performanceData' => [],
                'subjectLabels' => [],
                'upcomingExams' => 0,
                'attendance' => 0,
                'error' => 'Unable to load dashboard data'
            ]);
        }
    }

    /**
     * Show the student profile page.
     */
    public function profile()
    {
        $user = Auth::user();
        $student = Student::where('user_id', $user->id)->first();
        $teacherInfo = null;
        
        return view('profile', compact('user', 'student', 'teacherInfo'));
    }

    /**
     * Update student profile.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $student = Student::where('user_id', $user->id)->first();
        
        if (!$student) {
            return redirect()->back()->with('error', 'Student record not found.');
        }
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'guardian_name' => 'nullable|string|max:255',
            'guardian_phone' => 'nullable|string|max:20',
            'guardian_email' => 'nullable|email|max:255',
            'password' => 'nullable|min:8|confirmed',
        ]);
        
        try {
            DB::beginTransaction();
            
            // Update user
            $user->name = $request->name;
            $user->email = $request->email;
            $user->phone = $request->phone ?? $user->phone;
            $user->address = $request->address ?? $user->address;
            
            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }
            $user->save();
            
            // Update student
            $student->update([
                'full_name' => $request->name,
                'guardian_name' => $request->guardian_name ?? $student->guardian_name,
                'guardian_phone' => $request->guardian_phone ?? $student->guardian_phone,
                'guardian_email' => $request->guardian_email ?? $student->guardian_email,
                'address' => $request->address ?? $student->address,
                'phone' => $request->phone ?? $student->phone,
            ]);
            
            DB::commit();
            
            return redirect()->route('student.profile')
                ->with('success', 'Profile updated successfully.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Profile update error: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Failed to update profile: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Get grade distribution from marks.
     */
    protected function getGradeDistribution($marks)
    {
        $distribution = [
            'A' => 0,
            'B' => 0,
            'C' => 0,
            'D' => 0,
            'F' => 0
        ];
        
        foreach ($marks as $mark) {
            $grade = $mark->grade ?? 'F';
            if (isset($distribution[$grade])) {
                $distribution[$grade]++;
            }
        }
        
        return $distribution;
    }

    /**
     * Calculate student rank in class.
     */
    protected function getStudentRank($student)
    {
        try {
            if (!$student->class_id) {
                return ['rank' => 'N/A', 'division' => 'N/A'];
            }
            
            // Get all students in the same class
            $classStudents = Student::where('class_id', $student->class_id)
                ->where('is_active', true)
                ->get();
            
            if ($classStudents->isEmpty()) {
                return ['rank' => 'N/A', 'division' => 'N/A'];
            }
            
            // Calculate average for each student
            $averages = [];
            $studentDivisions = [];
            
            foreach ($classStudents as $s) {
                $avg = Mark::where('student_id', $s->id)
                    ->where('is_published', 1)
                    ->avg('total_score') ?? 0;
                $averages[$s->id] = $avg;
                
                // Get division for this student
                $mark = Mark::where('student_id', $s->id)
                    ->where('is_published', 1)
                    ->first();
                $studentDivisions[$s->id] = $mark ? $mark->division : 'N/A';
            }
            
            // Sort by average descending
            arsort($averages);
            
            // Find rank and division
            $rank = 1;
            $studentDivision = 'N/A';
            
            foreach ($averages as $id => $avg) {
                if ($id == $student->id) {
                    $studentDivision = $studentDivisions[$id] ?? 'N/A';
                    return [
                        'rank' => $rank,
                        'division' => $studentDivision
                    ];
                }
                $rank++;
            }
            
            return ['rank' => 'N/A', 'division' => 'N/A'];
            
        } catch (\Exception $e) {
            \Log::error('Rank calculation error: ' . $e->getMessage());
            return ['rank' => 'N/A', 'division' => 'N/A'];
        }
    }

    /**
     * Calculate attendance percentage.
     */
    protected function calculateAttendance($student)
    {
        // This is a placeholder - implement actual attendance logic
        // For now, return a random value or 0
        return rand(75, 98);
    }

    /**
     * Get upcoming exams count.
     */
    protected function getUpcomingExams($student)
    {
        // This is a placeholder - implement actual exam logic
        // For now, return a random value or 0
        return rand(0, 3);
    }

    /**
     * Get student results.
     */
    public function results()
    {
        $student = Student::where('user_id', Auth::id())->first();
        
        if (!$student) {
            return redirect()->back()->with('error', 'Student record not found.');
        }
        
        $marks = Mark::with(['subject', 'term', 'academicYear'])
            ->where('student_id', $student->id)
            ->where('is_published', 1)
            ->get()
            ->groupBy('term_id');
        
        $terms = Term::where('is_active', true)->get();
        $academicYears = AcademicYear::where('is_active', true)->get();
        
        return view('student.results', compact('marks', 'terms', 'academicYears', 'student'));
    }

    /**
     * Show a single result.
     */
    public function showResult($id)
    {
        $student = Student::where('user_id', Auth::id())->first();
        
        if (!$student) {
            return redirect()->back()->with('error', 'Student record not found.');
        }
        
        $mark = Mark::with(['subject', 'term', 'academicYear'])
            ->where('student_id', $student->id)
            ->where('id', $id)
            ->where('is_published', 1)
            ->firstOrFail();
        
        return view('student.result_show', compact('mark'));
    }

    /**
     * Print a result.
     */
    public function printResult($id)
    {
        $student = Student::where('user_id', Auth::id())->first();
        
        if (!$student) {
            return redirect()->back()->with('error', 'Student record not found.');
        }
        
        $mark = Mark::with(['subject', 'term', 'academicYear'])
            ->where('student_id', $student->id)
            ->where('id', $id)
            ->where('is_published', 1)
            ->firstOrFail();
        
        return view('student.result_print', compact('mark', 'student'));
    }

    /**
     * Download a result.
     */
    public function downloadResult($id)
    {
        // This would generate a PDF download
        // For now, redirect to print view
        return redirect()->route('student.results.print', $id);
    }
}