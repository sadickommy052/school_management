<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use App\Models\User;
use App\Models\Student;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ClassController extends Controller
{
    public function index()
    {
        $classes = ClassModel::with(['classTeacher', 'students'])->paginate(15);
        return view('admin.classes', compact('classes'));
    }

    public function create()
    {
        $teachers = User::where('role', 'teacher')->get();
        $academicYears = AcademicYear::where('is_active', true)->get();
        return view('admin.classes_create', compact('teachers', 'academicYears'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'form' => 'required|string|max:10',
            'stream' => 'required|string|max:10',
            'class_teacher_id' => 'nullable|exists:users,id',
            'academic_year_id' => 'nullable|exists:academic_years,id',
        ]);

        // Check if class already exists
        $exists = ClassModel::where('form', $request->form)
            ->where('stream', $request->stream)
            ->where('academic_year_id', $request->academic_year_id)
            ->exists();

        if ($exists) {
            return redirect()->back()
                ->with('error', 'This class already exists for the selected academic year.')
                ->withInput();
        }

        ClassModel::create([
            'form' => $request->form,
            'stream' => $request->stream,
            'academic_year_id' => $request->academic_year_id,
            'class_teacher_id' => $request->class_teacher_id,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.classes.index')
            ->with('success', 'Class created successfully!');
    }

    public function show(ClassModel $class)
    {
        $class->load(['classTeacher', 'students']);
        return view('admin.classes_show', compact('class'));
    }

    public function edit(ClassModel $class)
    {
        $teachers = User::where('role', 'teacher')->get();
        $academicYears = AcademicYear::where('is_active', true)->get();
        return view('admin.classes_edit', compact('class', 'teachers', 'academicYears'));
    }

    public function update(Request $request, ClassModel $class)
    {
        $request->validate([
            'form' => 'required|string|max:10',
            'stream' => 'required|string|max:10',
            'class_teacher_id' => 'nullable|exists:users,id',
            'academic_year_id' => 'nullable|exists:academic_years,id',
        ]);

        // Check if class already exists (excluding current)
        $exists = ClassModel::where('form', $request->form)
            ->where('stream', $request->stream)
            ->where('academic_year_id', $request->academic_year_id)
            ->where('id', '!=', $class->id)
            ->exists();

        if ($exists) {
            return redirect()->back()
                ->with('error', 'This class already exists for the selected academic year.')
                ->withInput();
        }

        $class->update([
            'form' => $request->form,
            'stream' => $request->stream,
            'academic_year_id' => $request->academic_year_id,
            'class_teacher_id' => $request->class_teacher_id,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.classes.index')
            ->with('success', 'Class updated successfully!');
    }

    public function destroy(ClassModel $class)
    {
        // Check if class has students
        if ($class->students()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Cannot delete class with enrolled students.');
        }

        $class->delete();
        return redirect()->route('admin.classes.index')
            ->with('success', 'Class deleted successfully!');
    }

    // ============================================
    // STUDENT MANAGEMENT METHODS
    // ============================================

    // Show form to add student to class
    public function addStudentForm(ClassModel $class)
    {
        return view('admin.classes_add_student', compact('class'));
    }

    // Add student to class
    public function addStudent(Request $request, ClassModel $class)
    {
        $request->validate([
            'admission_number' => 'required|string|unique:students',
            'full_name' => 'required|string|max:255',
            'gender' => 'required|in:Male,Female',
            'date_of_birth' => 'required|date|before:today',
            'guardian_name' => 'required|string|max:255',
            'guardian_phone' => 'required|string|max:20',
            'guardian_email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
        ]);

        // Create student
        $student = Student::create([
            'admission_number' => $request->admission_number,
            'full_name' => $request->full_name,
            'gender' => $request->gender,
            'date_of_birth' => $request->date_of_birth,
            'class_id' => $class->id,
            'guardian_name' => $request->guardian_name,
            'guardian_phone' => $request->guardian_phone,
            'guardian_email' => $request->guardian_email,
            'address' => $request->address,
            'enrollment_date' => now(),
            'is_active' => true,
        ]);

        return redirect()->route('admin.classes.show', $class)
            ->with('success', 'Student added successfully! Admission Number: ' . $student->admission_number);
    }

    // Bulk upload students
    public function bulkUploadForm(ClassModel $class)
    {
        return view('admin.classes_bulk_upload', compact('class'));
    }

    public function bulkUpload(Request $request, ClassModel $class)
    {
        $request->validate([
            'students' => 'required|array|min:1',
            'students.*.admission_number' => 'required|string|unique:students',
            'students.*.full_name' => 'required|string|max:255',
            'students.*.gender' => 'required|in:Male,Female',
            'students.*.date_of_birth' => 'required|date',
            'students.*.guardian_name' => 'required|string|max:255',
            'students.*.guardian_phone' => 'required|string|max:20',
        ]);

        $created = 0;
        $errors = [];

        foreach ($request->students as $studentData) {
            try {
                Student::create([
                    'admission_number' => $studentData['admission_number'],
                    'full_name' => $studentData['full_name'],
                    'gender' => $studentData['gender'],
                    'date_of_birth' => $studentData['date_of_birth'],
                    'class_id' => $class->id,
                    'guardian_name' => $studentData['guardian_name'],
                    'guardian_phone' => $studentData['guardian_phone'],
                    'guardian_email' => $studentData['guardian_email'] ?? null,
                    'address' => $studentData['address'] ?? null,
                    'enrollment_date' => now(),
                    'is_active' => true,
                ]);
                $created++;
            } catch (\Exception $e) {
                $errors[] = $studentData['admission_number'] . ': ' . $e->getMessage();
            }
        }

        $message = "$created students added successfully!";
        if (!empty($errors)) {
            $message .= " Errors: " . implode(', ', $errors);
        }

        return redirect()->route('admin.classes.show', $class)
            ->with('success', $message);
    }

    // Remove student from class
    public function removeStudent(ClassModel $class, Student $student)
    {
        if ($student->class_id != $class->id) {
            return redirect()->back()
                ->with('error', 'Student does not belong to this class.');
        }

        $student->delete();

        return redirect()->route('admin.classes.show', $class)
            ->with('success', 'Student removed from class successfully!');
    }

    // Transfer student to another class
    public function transferStudentForm(ClassModel $class, Student $student)
    {
        $classes = ClassModel::where('id', '!=', $class->id)
            ->where('is_active', true)
            ->get();
        return view('admin.classes_transfer_student', compact('class', 'student', 'classes'));
    }

    public function transferStudent(Request $request, ClassModel $class, Student $student)
    {
        $request->validate([
            'new_class_id' => 'required|exists:classes,id|different:class_id',
        ]);

        $newClass = ClassModel::find($request->new_class_id);
        
        $student->update([
            'class_id' => $newClass->id
        ]);

        return redirect()->route('admin.classes.show', $newClass)
            ->with('success', 'Student transferred to ' . $newClass->form . ' ' . $newClass->stream . ' successfully!');
    }

    // Get students by class (for API/AJAX)
    public function getStudents(ClassModel $class)
    {
        $students = Student::where('class_id', $class->id)
            ->where('is_active', true)
            ->orderBy('full_name')
            ->get(['id', 'admission_number', 'full_name', 'gender']);
        
        return response()->json($students);
    }
}
