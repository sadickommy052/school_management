<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use App\Models\Subject;
use App\Models\Term;
use App\Models\AcademicYear;
use App\Models\TeacherSubject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MarkController extends Controller
{
    public function index()
    {
        $teacher = Auth::user();
        
        // Get classes where teacher is class teacher
        $classTeacherOf = ClassModel::where('class_teacher_id', $teacher->id)
            ->where('is_active', true)
            ->get();
        
        // Get classes where teacher teaches subjects
        $teachingClasses = ClassModel::whereHas('teacherSubjects', function($query) use ($teacher) {
            $query->where('user_id', $teacher->id)
                  ->where('is_active', true);
        })->where('is_active', true)->get();
        
        // Merge both and get unique classes
        $assignedClasses = $classTeacherOf->merge($teachingClasses)->unique('id');
        
        // Get subjects teacher is assigned to
        $assignedSubjects = Subject::whereHas('teacherSubjects', function($query) use ($teacher) {
            $query->where('user_id', $teacher->id)
                  ->where('is_active', true);
        })->where('is_active', true)->get();
        
        // Load subjects for each class
        foreach ($assignedClasses as $class) {
            $class->subjects = Subject::whereHas('teacherSubjects', function($query) use ($teacher, $class) {
                $query->where('user_id', $teacher->id)
                      ->where('class_id', $class->id)
                      ->where('is_active', true);
            })->get();
        }
        
        $terms = Term::where('is_active', true)->get();
        $academicYears = AcademicYear::where('is_active', true)->get();
        
        return view('teacher.marks.index', [
            'assignedClasses' => $assignedClasses,
            'assignedSubjects' => $assignedSubjects,
            'terms' => $terms,
            'academicYears' => $academicYears
        ]);
    }

    public function create()
    {
        return view('teacher.marks.create');
    }

    public function store(Request $request)
    {
        return redirect()->route('teacher.marks.index')->with('success', 'Marks saved successfully!');
    }

    public function edit($id)
    {
        return view('teacher.marks.edit');
    }

    public function update(Request $request, $id)
    {
        return redirect()->route('teacher.marks.index')->with('success', 'Marks updated successfully!');
    }

    public function destroy($id)
    {
        return redirect()->route('teacher.marks.index')->with('success', 'Marks deleted successfully!');
    }

    public function view(Request $request)
    {
        return view('teacher.marks.view');
    }

    public function viewClassMarks(Request $request)
    {
        return view('teacher.marks.class_view');
    }
}
