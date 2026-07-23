<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use App\Models\Subject;
use App\Models\Term;
use App\Models\AcademicYear;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $classes = ClassModel::where('is_active', true)->get();
        $subjects = Subject::where('is_active', true)->get();
        $terms = Term::where('is_active', true)->get();
        $academicYears = AcademicYear::where('is_active', true)->get();
        
        return view('admin.reports.index', compact('classes', 'subjects', 'terms', 'academicYears'));
    }

    public function generate(Request $request)
    {
        return redirect()->route('admin.reports.index')
            ->with('success', 'Report generated successfully!');
    }
}
