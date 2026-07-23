<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Subject;
use App\Models\TeacherSubject;
use App\Models\ClassModel;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminAssignmentController extends Controller
{
    /**
     * Display a listing of teacher assignments.
     */
    public function index()
    {
        $teachers = User::where('role', 'teacher')
            ->where('is_active', true)
            ->with(['teacherSubjects.subject', 'teacherSubjects.class', 'teacherSubjects.academicYear'])
            ->orderBy('name')
            ->get();

        return view('admin.assignments', compact('teachers'));
    }

    /**
     * Show the form for creating a new assignment.
     */
    public function create()
    {
        $teachers = User::where('role', 'teacher')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
        
        $subjects = Subject::orderBy('name')->get();
        $classes = ClassModel::orderBy('form')->orderBy('stream')->get();
        $academicYears = AcademicYear::orderBy('name', 'desc')->get();

        return view('admin.assignments_create', compact('teachers', 'subjects', 'classes', 'academicYears'));
    }

    /**
     * Store a newly created assignment.
     */
    public function store(Request $request)
    {
        $request->validate([
            'teacher_id' => 'required|exists:users,id',
            'subject_ids' => 'required|array|min:1',
            'subject_ids.*' => 'exists:subjects,id',
            'class_ids' => 'required|array|min:1',
            'class_ids.*' => 'exists:classes,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'is_active' => 'boolean',
        ]);

        try {
            DB::beginTransaction();

            $assigned = 0;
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
                        'is_active' => $request->is_active ?? true,
                    ]);
                    $assigned++;
                }
            }

            DB::commit();

            $teacher = User::find($request->teacher_id);
            $message = "✅ Teacher <strong>{$teacher->name}</strong> assigned successfully!<br>";
            $message .= "📊 {$assigned} new assignment(s) created.<br>";
            if ($skipped > 0) {
                $message .= "⏭️ {$skipped} skipped (already assigned).";
            }

            return redirect()->route('admin.assignments.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to assign teacher: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified assignment (teacher details).
     */
    public function show($id)
    {
        $teacher = User::with(['teacherSubjects.subject', 'teacherSubjects.class', 'teacherSubjects.academicYear'])
            ->findOrFail($id);
        
        $groupedAssignments = $teacher->teacherSubjects->groupBy('subject_id');

        return view('admin.assignments_show', compact('teacher', 'groupedAssignments'));
    }

    /**
     * Show the form for editing the specified assignment.
     */
    public function edit($id)
    {
        $assignment = TeacherSubject::with(['teacher', 'subject', 'class', 'academicYear'])
            ->findOrFail($id);

        $teachers = User::where('role', 'teacher')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $subjects = Subject::orderBy('name')->get();
        $classes = ClassModel::orderBy('form')->orderBy('stream')->get();
        $academicYears = AcademicYear::orderBy('name', 'desc')->get();

        return view('admin.assignments_edit', compact('assignment', 'teachers', 'subjects', 'classes', 'academicYears'));
    }

    /**
     * Update the specified assignment.
     */
    public function update(Request $request, $id)
    {
        $assignment = TeacherSubject::findOrFail($id);

        $request->validate([
            'teacher_id' => 'required|exists:users,id',
            'subject_id' => 'required|exists:subjects,id',
            'class_id' => 'required|exists:classes,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'is_active' => 'boolean',
        ]);

        try {
            DB::beginTransaction();

            $exists = TeacherSubject::where('user_id', $request->teacher_id)
                ->where('subject_id', $request->subject_id)
                ->where('class_id', $request->class_id)
                ->where('academic_year_id', $request->academic_year_id)
                ->where('id', '!=', $id)
                ->exists();

            if ($exists) {
                DB::rollBack();
                return back()->with('error', 'This assignment already exists.')
                    ->withInput();
            }

            $assignment->update([
                'user_id' => $request->teacher_id,
                'subject_id' => $request->subject_id,
                'class_id' => $request->class_id,
                'academic_year_id' => $request->academic_year_id,
                'is_active' => $request->is_active ?? true,
            ]);

            DB::commit();

            return redirect()->route('admin.assignments.index')
                ->with('success', 'Assignment updated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to update assignment: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified assignment.
     */
    public function destroy($id)
    {
        try {
            $assignment = TeacherSubject::findOrFail($id);
            $assignment->delete();

            return redirect()->route('admin.assignments.index')
                ->with('success', 'Assignment removed successfully.');

        } catch (\Exception $e) {
            return back()->with('error', 'Failed to remove assignment: ' . $e->getMessage());
        }
    }

    /**
     * Get teacher assignments for AJAX.
     */
    public function teacherAssignments(Request $request, $teacherId)
    {
        $academicYearId = $request->get('academic_year_id');
        
        $query = TeacherSubject::with(['subject', 'class'])
            ->where('user_id', $teacherId);

        if ($academicYearId) {
            $query->where('academic_year_id', $academicYearId);
        }

        $assignments = $query->get();

        return response()->json($assignments->map(function($item) {
            return [
                'id' => $item->id,
                'subject_id' => $item->subject_id,
                'subject_name' => $item->subject->name ?? 'N/A',
                'class_id' => $item->class_id,
                'class_name' => $item->class ? $item->class->form . ' ' . $item->class->stream : 'N/A',
            ];
        }));
    }

    /**
     * Get class assignments.
     */
    public function classAssignments($classId)
    {
        $assignments = TeacherSubject::with(['teacher', 'subject', 'academicYear'])
            ->where('class_id', $classId)
            ->get();

        return view('admin.assignments_class', compact('assignments'));
    }

    /**
     * Export assignments.
     */
    public function export(Request $request)
    {
        $query = TeacherSubject::with(['teacher', 'subject', 'class', 'academicYear']);

        if ($request->filled('teacher_id')) {
            $query->where('user_id', $request->teacher_id);
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('academic_year_id')) {
            $query->where('academic_year_id', $request->academic_year_id);
        }

        $assignments = $query->get();

        $filename = 'teacher_assignments_' . date('Y-m-d_His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($assignments) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            fputcsv($file, [
                'ID', 'Teacher Name', 'Teacher Email', 'Subject Name', 
                'Subject Code', 'Class', 'Academic Year', 'Status'
            ]);
            
            foreach ($assignments as $assignment) {
                $classDisplay = 'N/A';
                if ($assignment->class) {
                    $classDisplay = trim($assignment->class->form . ' ' . $assignment->class->stream);
                }

                fputcsv($file, [
                    $assignment->id,
                    $assignment->teacher->name ?? 'N/A',
                    $assignment->teacher->email ?? 'N/A',
                    $assignment->subject->name ?? 'N/A',
                    $assignment->subject->code ?? 'N/A',
                    $classDisplay,
                    $assignment->academicYear->name ?? 'N/A',
                    $assignment->is_active ? 'Active' : 'Inactive'
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Toggle assignment status.
     */
    public function toggleStatus($id)
    {
        try {
            $assignment = TeacherSubject::findOrFail($id);
            $assignment->is_active = !$assignment->is_active;
            $assignment->save();

            $status = $assignment->is_active ? 'activated' : 'deactivated';

            return back()->with('success', "Assignment {$status} successfully.");

        } catch (\Exception $e) {
            return back()->with('error', 'Failed to toggle status: ' . $e->getMessage());
        }
    }
}