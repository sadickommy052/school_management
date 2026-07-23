<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use App\Models\Student;
use App\Models\TeacherSubject;
use App\Models\AcademicYear;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class ClassController extends Controller
{
    public function index()
    {
        $teacher = Auth::user();
        
        $classTeacherOf = ClassModel::where('class_teacher_id', $teacher->id)
            ->where('is_active', true)
            ->first();
        
        $assignedClasses = ClassModel::whereHas('teacherSubjects', function($query) use ($teacher) {
            $query->where('user_id', $teacher->id)
                  ->where('is_active', true);
        })->where('is_active', true)->get();
        
        return view('teacher.classes.index', compact('classTeacherOf', 'assignedClasses'));
    }

    public function show(ClassModel $class)
    {
        $teacher = Auth::user();
        
        $isClassTeacher = $class->class_teacher_id == $teacher->id;
        $teachesSubject = TeacherSubject::where('user_id', $teacher->id)
            ->where('class_id', $class->id)
            ->where('is_active', true)
            ->exists();
        
        if (!$isClassTeacher && !$teachesSubject) {
            abort(403, 'You do not have access to this class.');
        }
        
        $class->load(['students', 'classTeacher']);
        $students = Student::where('class_id', $class->id)
            ->where('is_active', true)
            ->orderBy('full_name')
            ->get();
        
        return view('teacher.classes.show', compact('class', 'students', 'isClassTeacher'));
    }

    public function addStudentForm(ClassModel $class)
    {
        $teacher = Auth::user();
        
        if ($class->class_teacher_id != $teacher->id) {
            abort(403, 'Only the class teacher can add students to this class.');
        }
        
        // Get all academic years
        $academicYears = AcademicYear::where('is_active', true)->get();
        
        // If no academic years exist, create a default one
        if ($academicYears->isEmpty()) {
            $currentYear = date('Y');
            $nextYear = $currentYear + 1;
            $year = AcademicYear::create([
                'name' => $currentYear . '/' . $nextYear . ' Academic Year',
                'start_date' => $currentYear . '-01-01',
                'end_date' => $nextYear . '-12-31',
                'is_current' => true,
                'is_active' => true,
            ]);
            $academicYears = collect([$year]);
        }
        
        return view('teacher.classes.add_student', compact('class', 'academicYears'));
    }

    /**
     * Add a student to the class and create a user account automatically
     */
    public function addStudent(Request $request, ClassModel $class)
    {
        $teacher = Auth::user();
        
        if ($class->class_teacher_id != $teacher->id) {
            abort(403, 'Only the class teacher can add students to this class.');
        }
        
        $request->validate([
            'full_name' => 'required|string|max:255',
            'gender' => 'required|in:Male,Female',
            'date_of_birth' => 'required|date|before:today',
            'academic_year_id' => 'required|exists:academic_years,id',
            'enrollment_date' => 'required|date',
            'guardian_name' => 'required|string|max:255',
            'guardian_phone' => 'required|string|max:20',
            'guardian_email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            // Generate admission number
            $admissionNumber = $this->generateAdmissionNumber();

            // Generate email for user account
            $email = $request->guardian_email ?? strtolower(str_replace(' ', '_', $admissionNumber)) . '@school.local';
            
            // Check if email already exists
            $existingUser = User::where('email', $email)->first();
            if ($existingUser) {
                $email = strtolower(str_replace(' ', '_', $admissionNumber)) . '_' . time() . '@school.local';
            }

            // 1. Create user account for student
            $user = User::create([
                'name' => $request->full_name,
                'email' => $email,
                'password' => Hash::make('s1234'), // Default password
                'role' => 'student',
                'phone' => $request->guardian_phone,
                'address' => $request->address,
                'is_active' => true,
            ]);

            // 2. Create student record linked to user
            $student = Student::create([
                'full_name' => $request->full_name,
                'admission_number' => $admissionNumber,
                'gender' => $request->gender,
                'date_of_birth' => $request->date_of_birth,
                'class_id' => $class->id,
                'academic_year_id' => $request->academic_year_id,
                'user_id' => $user->id, // Link to user
                'enrollment_date' => $request->enrollment_date,
                'guardian_name' => $request->guardian_name,
                'guardian_phone' => $request->guardian_phone,
                'guardian_email' => $request->guardian_email,
                'address' => $request->address,
                'is_active' => true,
            ]);

            DB::commit();

            return redirect()->route('teacher.classes.show', $class)
                ->with('success', "✅ Student added successfully!<br>👤 Name: {$student->full_name}<br>📋 Admission: {$admissionNumber}<br>📧 Email: {$user->email}<br>🔑 Password: <strong>s1234</strong>");

        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            
            if ($e->getCode() == 23000) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Admission number "' . $admissionNumber . '" already exists. Please try again.');
            }
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to add student: ' . $e->getMessage());
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to add student: ' . $e->getMessage());
        }
    }

    public function removeStudent(ClassModel $class, Student $student)
    {
        $teacher = Auth::user();
        
        if ($class->class_teacher_id != $teacher->id) {
            abort(403, 'Only the class teacher can remove students from this class.');
        }
        
        if ($student->class_id != $class->id) {
            return redirect()->back()
                ->with('error', 'Student does not belong to this class.');
        }

        try {
            DB::beginTransaction();

            // Soft delete the student
            $student->delete();

            // Also soft delete the associated user if exists
            if ($student->user_id) {
                $user = User::find($student->user_id);
                if ($user) {
                    $user->delete();
                }
            }

            DB::commit();

            return redirect()->route('teacher.classes.show', $class)
                ->with('success', 'Student removed from class successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->with('error', 'Failed to remove student: ' . $e->getMessage());
        }
    }

    public function getStudents(ClassModel $class)
    {
        $teacher = Auth::user();
        
        $isClassTeacher = $class->class_teacher_id == $teacher->id;
        $teachesSubject = TeacherSubject::where('user_id', $teacher->id)
            ->where('class_id', $class->id)
            ->where('is_active', true)
            ->exists();
        
        if (!$isClassTeacher && !$teachesSubject) {
            abort(403, 'You do not have access to this class.');
        }
        
        $students = Student::where('class_id', $class->id)
            ->where('is_active', true)
            ->orderBy('full_name')
            ->get(['id', 'admission_number', 'full_name', 'gender', 'user_id']);
        
        return response()->json($students);
    }

    /**
     * Generate admission number in format STU/XXX
     * Example: STU/001, STU/002, STU/010, STU/100
     */
    private function generateAdmissionNumber()
    {
        // Get the last student
        $lastStudent = Student::orderBy('id', 'desc')->first();
        
        if ($lastStudent) {
            // Extract the number from the last admission number
            $lastNumber = (int) substr($lastStudent->admission_number, 4);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }
        
        // Format: STU/XXX (pad with zeros to 3 digits)
        return 'STU/' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    }
}