<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Subject;
use App\Models\ClassModel;
use App\Models\AcademicYear;
use App\Models\TeacherSubject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssignmentController extends Controller
{
    public function index()
    {
        // Get all teachers with their assignments using Eloquent
        $teachers = User::where('role', 'teacher')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
        
        $teachersWithAssignments = [];
        
        foreach ($teachers as $teacher) {
            // Get assignments for this teacher
            $assignments = TeacherSubject::with(['subject', 'class', 'academicYear'])
                ->where('user_id', $teacher->id)
                ->where('is_active', true)
                ->get();
            
            if ($assignments->count() > 0) {
                $teacher->teacherSubjects = $assignments;
                $teachersWithAssignments[] = $teacher;
            }
        }
        
        $teachers = collect($teachersWithAssignments);
        
        return view('admin.assignments', compact('teachers'));
    }

    public function show($id)
    {
        // Get teacher with assignments
        $teacher = User::findOrFail($id);
        
        // Load assignments
        $assignments = TeacherSubject::with(['subject', 'class', 'academicYear'])
            ->where('user_id', $teacher->id)
            ->where('is_active', true)
            ->get();
        
        $teacher->teacherSubjects = $assignments;
        
        // Group assignments by subject
        $groupedAssignments = $assignments->groupBy('subject_id');
        
        return view('admin.assignments_show', compact('teacher', 'groupedAssignments'));
    }

    public function create()
    {
        $teachers = User::where('role', 'teacher')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
        
        $subjects = Subject::where('is_active', true)
            ->orderBy('name')
            ->get();
        
        $classes = ClassModel::where('is_active', true)
            ->orderBy('form')
            ->orderBy('stream')
            ->get();
        
        $academicYears = AcademicYear::where('is_active', true)
            ->orderBy('name', 'desc')
            ->get();
        
        return view('admin.assignments_create', compact('teachers', 'subjects', 'classes', 'academicYears'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'teacher_id' => 'required|exists:users,id',
            'subject_ids' => 'required|array|min:1',
            'subject_ids.*' => 'exists:subjects,id',
            'class_ids' => 'required|array|min:1',
            'class_ids.*' => 'exists:classes,id',
            'academic_year_id' => 'required|exists:academic_years,id',
        ]);

        $created = 0;
        $skipped = 0;

        foreach ($request->subject_ids as $subjectId) {
            foreach ($request->class_ids as $classId) {
                $exists = TeacherSubject::where('user_id', $request->teacher_id)
                    ->where('subject_id', $subjectId)
                    ->where('class_id', $classId)
                    ->where('academic_year_id', $request->academic_year_id)
                    ->exists();

                if ($exists) {
                    $skipped++;
                    continue;
                }

                TeacherSubject::create([
                    'user_id' => $request->teacher_id,
                    'subject_id' => $subjectId,
                    'class_id' => $classId,
                    'academic_year_id' => $request->academic_year_id,
                    'is_active' => $request->has('is_active'),
                ]);
                $created++;
            }
        }

        $message = "✅ {$created} assignment(s) created successfully!";
        if ($skipped > 0) {
            $message .= " ⚠️ {$skipped} skipped (already exist).";
        }

        return redirect()->route('admin.assignments.index')
            ->with('success', $message);
    }

    public function edit($id)
    {
        $assignment = TeacherSubject::with(['teacher', 'subject', 'class', 'academicYear'])->findOrFail($id);
        
        $teachers = User::where('role', 'teacher')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
        
        $subjects = Subject::where('is_active', true)
            ->orderBy('name')
            ->get();
        
        $classes = ClassModel::where('is_active', true)
            ->orderBy('form')
            ->orderBy('stream')
            ->get();
        
        $academicYears = AcademicYear::where('is_active', true)
            ->orderBy('name', 'desc')
            ->get();
        
        return view('admin.assignments_edit', compact('assignment', 'teachers', 'subjects', 'classes', 'academicYears'));
    }

    public function update(Request $request, $id)
    {
        $assignment = TeacherSubject::findOrFail($id);
        
        $request->validate([
            'teacher_id' => 'required|exists:users,id',
            'subject_id' => 'required|exists:subjects,id',
            'class_id' => 'required|exists:classes,id',
            'academic_year_id' => 'required|exists:academic_years,id',
        ]);

        $exists = TeacherSubject::where('user_id', $request->teacher_id)
            ->where('subject_id', $request->subject_id)
            ->where('class_id', $request->class_id)
            ->where('academic_year_id', $request->academic_year_id)
            ->where('id', '!=', $assignment->id)
            ->exists();

        if ($exists) {
            return redirect()->back()
                ->with('error', 'This teacher is already assigned to this subject and class for the selected academic year.')
                ->withInput();
        }

        $assignment->update([
            'user_id' => $request->teacher_id,
            'subject_id' => $request->subject_id,
            'class_id' => $request->class_id,
            'academic_year_id' => $request->academic_year_id,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.assignments.index')
            ->with('success', 'Assignment updated successfully!');
    }

    public function destroy($id)
    {
        $assignment = TeacherSubject::findOrFail($id);
        $assignment->delete();
        
        return redirect()->route('admin.assignments.index')
            ->with('success', 'Assignment removed successfully!');
    }
}
