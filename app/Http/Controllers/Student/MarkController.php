<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Mark;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MarkController extends Controller
{
    public function index()
    {
        $student = Student::where('user_id', Auth::id())->first();
        $marks = Mark::where('student_id', $student->id ?? 0)->with(['subject', 'term'])->get();
        return view('student.marks.index', compact('marks'));
    }
}
