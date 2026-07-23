<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use App\Models\Term;
use App\Models\AcademicYear;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Mark;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ClassMarksExport;

class ExcelUploadController extends Controller
{
    public function index()
    {
        $teacher = Auth::user();
        
        $classes = ClassModel::whereHas('teacherSubjects', function($query) use ($teacher) {
            $query->where('user_id', $teacher->id)->where('is_active', true);
        })->orWhere('class_teacher_id', $teacher->id)
        ->where('is_active', true)->get();
        
        $terms = Term::where('is_active', true)->get();
        $academicYears = AcademicYear::where('is_active', true)->get();
        
        return view('teacher.excel.upload', compact('classes', 'terms', 'academicYears'));
    }

    // DOWNLOAD TEMPLATE - Horizontal format
    public function downloadTemplate(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'term_id' => 'required|exists:terms,id',
            'academic_year_id' => 'required|exists:academic_years,id'
        ]);

        $teacher = Auth::user();
        $classId = $request->class_id;
        $termId = $request->term_id;
        $academicYearId = $request->academic_year_id;
        
        // Check access
        $hasAccess = ClassModel::where('id', $classId)
            ->where(function($query) use ($teacher) {
                $query->where('class_teacher_id', $teacher->id)
                      ->orWhereHas('teacherSubjects', function($q) use ($teacher) {
                          $q->where('user_id', $teacher->id)->where('is_active', true);
                      });
            })->exists();

        if (!$hasAccess) {
            return redirect()->back()->with('error', 'You do not have access to this class.');
        }

        // Get students and subjects
        $students = Student::where('class_id', $classId)
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->orderBy('full_name')
            ->get();

        $subjects = Subject::whereHas('teacherSubjects', function($query) use ($classId) {
            $query->where('class_id', $classId)->where('is_active', true);
        })->orderBy('name')->get();

        // Create CSV
        $filename = 'marks_template_' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($students, $subjects) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Headers
            $headerRow = ['admission_number', 'student_name'];
            foreach ($subjects as $subject) {
                $headerRow[] = $subject->name;
            }
            fputcsv($file, $headerRow);
            
            // Data rows - one per student
            foreach ($students as $student) {
                $row = [$student->admission_number, $student->full_name];
                foreach ($subjects as $subject) {
                    $row[] = ''; // Empty for template
                }
                fputcsv($file, $row);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // EXPORT RESULTS - Horizontal format
    public function exportResults(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'term_id' => 'required|exists:terms,id',
            'academic_year_id' => 'required|exists:academic_years,id'
        ]);

        $teacher = Auth::user();
        $classId = $request->class_id;
        $termId = $request->term_id;
        $academicYearId = $request->academic_year_id;
        
        // Check access
        $hasAccess = ClassModel::where('id', $classId)
            ->where(function($query) use ($teacher) {
                $query->where('class_teacher_id', $teacher->id)
                      ->orWhereHas('teacherSubjects', function($q) use ($teacher) {
                          $q->where('user_id', $teacher->id)->where('is_active', true);
                      });
            })->exists();

        if (!$hasAccess) {
            return redirect()->back()->with('error', 'You do not have access to this class.');
        }

        return Excel::download(
            new ClassMarksExport($classId, $termId, $academicYearId),
            'class_results_' . date('Y-m-d') . '.xlsx'
        );
    }

    // UPLOAD - Reads horizontal format
    public function upload(Request $request)
    {
        set_time_limit(0);
        
        $request->validate([
            'file' => 'required|file|mimes:csv,xlsx,xls|max:10240',
            'class_id' => 'required|exists:classes,id',
            'term_id' => 'required|exists:terms,id',
            'academic_year_id' => 'required|exists:academic_years,id'
        ]);

        $teacher = Auth::user();
        $classId = $request->class_id;
        $termId = $request->term_id;
        $academicYearId = $request->academic_year_id;

        // Check access
        $hasAccess = ClassModel::where('id', $classId)
            ->where(function($query) use ($teacher) {
                $query->where('class_teacher_id', $teacher->id)
                      ->orWhereHas('teacherSubjects', function($q) use ($teacher) {
                          $q->where('user_id', $teacher->id)->where('is_active', true);
                      });
            })->exists();

        if (!$hasAccess) {
            return redirect()->back()->with('error', 'You do not have access to this class.');
        }

        // Get subjects for this class
        $subjects = Subject::whereHas('teacherSubjects', function($query) use ($classId) {
            $query->where('class_id', $classId)->where('is_active', true);
        })->orderBy('name')->get();

        if ($subjects->isEmpty()) {
            return redirect()->back()->with('error', 'No subjects assigned to this class.');
        }

        try {
            DB::beginTransaction();

            $file = $request->file('file');
            $handle = fopen($file->getPathname(), 'r');
            
            // Remove BOM if present
            $bom = fread($handle, 3);
            if ($bom !== "\xEF\xBB\xBF") {
                rewind($handle);
            }
            
            // Get headers
            $headers = fgetcsv($handle);
            $headers = array_map('trim', $headers);
            
            // Find subject columns
            $subjectColumns = [];
            foreach ($subjects as $subject) {
                foreach ($headers as $index => $header) {
                    if (strtolower(trim($header)) === strtolower($subject->name)) {
                        $subjectColumns[$subject->id] = $index;
                        break;
                    }
                }
            }

            $created = 0;
            $updated = 0;
            $errors = [];
            $rowNumber = 1;

            while (($row = fgetcsv($handle)) !== false) {
                $rowNumber++;
                
                if (empty(array_filter($row))) {
                    continue;
                }

                $admissionNumber = trim($row[0] ?? '');
                $studentName = trim($row[1] ?? '');

                if (empty($admissionNumber)) {
                    $errors[] = "Row {$rowNumber}: Admission number is required";
                    continue;
                }

                // Find student
                $student = Student::where('admission_number', $admissionNumber)
                    ->where('class_id', $classId)
                    ->whereNull('deleted_at')
                    ->first();

                if (!$student) {
                    $errors[] = "Row {$rowNumber}: Student '{$admissionNumber}' not found in this class";
                    continue;
                }

                // Process each subject
                foreach ($subjectColumns as $subjectId => $columnIndex) {
                    if (!isset($row[$columnIndex])) continue;
                    
                    $score = trim($row[$columnIndex]);
                    if ($score === '' || $score === null) continue;

                    if (!is_numeric($score) || $score < 0 || $score > 100) {
                        $errors[] = "Row {$rowNumber}: Score '{$score}' must be between 0 and 100";
                        continue;
                    }

                    // Calculate grade
                    $grade = $this->calculateGrade($score);
                    $gradePoint = $this->getGradePoint($grade);
                    $remarks = $this->getRemarks($score);

                    // Check if mark exists
                    $existingMark = Mark::where('student_id', $student->id)
                        ->where('subject_id', $subjectId)
                        ->where('class_id', $classId)
                        ->where('term_id', $termId)
                        ->where('academic_year_id', $academicYearId)
                        ->first();

                    if ($existingMark) {
                        $existingMark->update([
                            'subject_score' => $score,
                            'marks' => $score,
                            'grade' => $grade,
                            'grade_point' => $gradePoint,
                            'remarks' => $remarks,
                            'teacher_id' => $teacher->id,
                        ]);
                        $updated++;
                    } else {
                        Mark::create([
                            'student_id' => $student->id,
                            'subject_id' => $subjectId,
                            'class_id' => $classId,
                            'teacher_id' => $teacher->id,
                            'term_id' => $termId,
                            'academic_year_id' => $academicYearId,
                            'subject_score' => $score,
                            'marks' => $score,
                            'grade' => $grade,
                            'grade_point' => $gradePoint,
                            'remarks' => $remarks,
                            'is_published' => 1,
                        ]);
                        $created++;
                    }
                }
            }

            fclose($handle);
            DB::commit();

            $message = "✅ Import completed!<br>";
            $message .= "📥 {$created} marks created, {$updated} marks updated!";

            if (!empty($errors)) {
                $message .= "<br><br><strong>Errors:</strong><br>";
                $message .= "❌ " . implode("<br>❌ ", array_slice($errors, 0, 10));
            }

            return redirect()->route('teacher.excel.upload')
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    private function calculateGrade($marks)
    {
        if ($marks >= 75) return 'A';
        if ($marks >= 65) return 'B';
        if ($marks >= 45) return 'C';
        if ($marks >= 30) return 'D';
        return 'F';
    }

    private function getGradePoint($grade)
    {
        $points = ['A' => 1, 'B' => 2, 'C' => 3, 'D' => 4, 'F' => 5];
        return $points[$grade] ?? 5;
    }

    private function getRemarks($marks)
    {
        if ($marks >= 75) return 'Excellent';
        if ($marks >= 65) return 'Very Good';
        if ($marks >= 45) return 'Good';
        if ($marks >= 30) return 'Satisfactory';
        return 'Fail';
    }
}