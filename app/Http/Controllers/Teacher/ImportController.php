<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use App\Models\Term;
use App\Models\AcademicYear;
use App\Models\Subject;
use App\Models\Student;
use App\Models\Mark;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ImportController extends Controller
{
    public function index()
    {
        $teacher = Auth::user();
        
        $classTeacherOf = ClassModel::where('class_teacher_id', $teacher->id)
            ->where('is_active', true)
            ->get();
        
        $teachingClasses = ClassModel::whereHas('teacherSubjects', function($query) use ($teacher) {
            $query->where('user_id', $teacher->id)
                  ->where('is_active', true);
        })->where('is_active', true)->get();
        
        $assignedClasses = $classTeacherOf->merge($teachingClasses)->unique('id');
        
        $terms = Term::where('is_active', true)->get();
        $academicYears = AcademicYear::where('is_active', true)->get();
        
        return view('teacher.import.index', compact('assignedClasses', 'terms', 'academicYears'));
    }

    public function download(Request $request)
    {
        $teacher = Auth::user();
        
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'term_id' => 'required|exists:terms,id',
            'academic_year_id' => 'required|exists:academic_years,id'
        ]);

        $hasAccess = ClassModel::where('id', $request->class_id)
            ->where(function($query) use ($teacher) {
                $query->where('class_teacher_id', $teacher->id)
                      ->orWhereHas('teacherSubjects', function($q) use ($teacher) {
                          $q->where('user_id', $teacher->id)
                            ->where('is_active', true);
                      });
            })->exists();

        if (!$hasAccess) {
            return redirect()->route('teacher.import.index')
                ->with('error', 'You do not have access to this class.');
        }

        // Get students for this class
        $students = Student::where('class_id', $request->class_id)
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->orderBy('full_name')
            ->get();

        if ($students->isEmpty()) {
            return redirect()->route('teacher.import.index')
                ->with('error', 'No students found in this class. Please add students first.');
        }

        // Get subjects for this class
        $subjects = Subject::whereHas('teacherSubjects', function($query) use ($request) {
            $query->where('class_id', $request->class_id)
                  ->where('is_active', true);
        })->orderBy('name')->get();

        if ($subjects->isEmpty()) {
            return redirect()->route('teacher.import.index')
                ->with('error', 'No subjects assigned to this class. Please assign subjects first.');
        }

        // Generate CSV with actual data
        $filename = 'marks_template_' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($students, $subjects) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM
            
            // Headers
            fputcsv($file, [
                'admission_number',
                'student_name',
                'subject_name',
                'subject_score',
                'grade',
                'remarks'
            ]);
            
            // Data rows - one row per student per subject
            foreach ($students as $student) {
                foreach ($subjects as $subject) {
                    fputcsv($file, [
                        $student->admission_number,
                        $student->full_name,
                        $subject->name,
                        '', // subject_score - to be filled by user
                        '', // grade - to be filled by user
                        ''  // remarks - to be filled by user
                    ]);
                }
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function upload(Request $request)
    {
        set_time_limit(0);
        
        $teacher = Auth::user();
        
        try {
            $request->validate([
                'file' => 'required|file|mimes:csv,txt|max:10240',
                'class_id' => 'required|exists:classes,id',
                'term_id' => 'required|exists:terms,id',
                'academic_year_id' => 'required|exists:academic_years,id'
            ]);

            $hasAccess = ClassModel::where('id', $request->class_id)
                ->where(function($query) use ($teacher) {
                    $query->where('class_teacher_id', $teacher->id)
                          ->orWhereHas('teacherSubjects', function($q) use ($teacher) {
                              $q->where('user_id', $teacher->id)
                                ->where('is_active', true);
                          });
                })->exists();

            if (!$hasAccess) {
                return redirect()->route('teacher.import.index')
                    ->with('error', 'You do not have access to this class.');
            }

            // Get class details
            $class = ClassModel::find($request->class_id);
            $className = $class ? "Form {$class->form} {$class->stream}" : 'Unknown Class';

            // Get class subjects
            $subjects = Subject::whereHas('teacherSubjects', function($query) use ($request) {
                $query->where('class_id', $request->class_id)
                      ->where('is_active', true);
            })->get();

            // Get class students
            $students = Student::where('class_id', $request->class_id)
                ->where('is_active', true)
                ->whereNull('deleted_at')
                ->get();

            // Validate data exists
            if ($students->isEmpty()) {
                return redirect()->route('teacher.import.index')
                    ->with('error', "No students found in {$className}. Please add students first.");
            }

            if ($subjects->isEmpty()) {
                return redirect()->route('teacher.import.index')
                    ->with('error', "No subjects assigned to {$className}. Please assign subjects first.");
            }

            // Get student admission numbers for validation
            $studentAdmissionNumbers = $students->pluck('admission_number')->toArray();
            $subjectNames = $subjects->pluck('name')->toArray();

            // Read the CSV file
            $file = $request->file('file');
            $handle = fopen($file->getPathname(), 'r');
            
            // Remove BOM if present
            $bom = fread($handle, 3);
            if ($bom !== "\xEF\xBB\xBF") {
                rewind($handle);
            }
            
            // Get headers
            $headers = fgetcsv($handle);
            
            // Clean headers - trim and convert to lowercase
            if ($headers) {
                $headers = array_map(function($header) {
                    $header = str_replace("\xEF\xBB\xBF", '', $header);
                    return strtolower(trim($header));
                }, $headers);
            }
            
            // Check if headers are correct
            $expectedHeaders = ['admission_number', 'student_name', 'subject_name', 'subject_score', 'grade', 'remarks'];
            $headerMatch = true;
            
            if ($headers) {
                foreach ($expectedHeaders as $index => $expected) {
                    if (!isset($headers[$index]) || $headers[$index] !== $expected) {
                        $headerMatch = false;
                        break;
                    }
                }
            } else {
                $headerMatch = false;
            }

            if (!$headerMatch) {
                fclose($handle);
                $foundHeaders = $headers ? implode(', ', $headers) : 'No headers found';
                return redirect()->route('teacher.import.index')
                    ->with('error', 'Invalid CSV format. Headers must be: admission_number, student_name, subject_name, subject_score, grade, remarks<br><br>Found: ' . $foundHeaders);
            }

            $created = 0;
            $updated = 0;
            $errors = [];
            $rowNumber = 1;

            while (($row = fgetcsv($handle)) !== false) {
                $rowNumber++;
                
                // Skip empty rows
                if (empty(array_filter($row))) {
                    continue;
                }

                // Extract data - using subject_score instead of marks
                $admissionNumber = trim($row[0] ?? '');
                $studentName = trim($row[1] ?? '');
                $subjectName = trim($row[2] ?? '');
                $subjectScore = trim($row[3] ?? '');
                $grade = trim($row[4] ?? '');
                $remarks = trim($row[5] ?? '');

                // Validate admission number
                if (empty($admissionNumber)) {
                    $errors[] = "Row {$rowNumber}: Admission number is required";
                    continue;
                }

                // Check if student exists in this class
                if (!in_array($admissionNumber, $studentAdmissionNumbers)) {
                    $errors[] = "Row {$rowNumber}: Student '{$admissionNumber}' not found in this class";
                    continue;
                }

                // Get student
                $student = Student::where('admission_number', $admissionNumber)
                    ->where('class_id', $request->class_id)
                    ->whereNull('deleted_at')
                    ->first();

                if (!$student) {
                    $errors[] = "Row {$rowNumber}: Student '{$admissionNumber}' not found";
                    continue;
                }

                // Validate subject
                if (empty($subjectName)) {
                    $errors[] = "Row {$rowNumber}: Subject name is required for student '{$admissionNumber}'";
                    continue;
                }

                $subject = Subject::where('name', $subjectName)->first();

                if (!$subject) {
                    $errors[] = "Row {$rowNumber}: Subject '{$subjectName}' not found in the system";
                    continue;
                }

                if (!in_array($subjectName, $subjectNames)) {
                    $errors[] = "Row {$rowNumber}: Subject '{$subjectName}' is not assigned to this class";
                    continue;
                }

                // Validate subject_score
                if ($subjectScore === '' || $subjectScore === null) {
                    $errors[] = "Row {$rowNumber}: Subject score is required for '{$studentName}' - '{$subjectName}'";
                    continue;
                }

                if (!is_numeric($subjectScore) || $subjectScore < 0 || $subjectScore > 100) {
                    $errors[] = "Row {$rowNumber}: Subject score '{$subjectScore}' must be a number between 0 and 100";
                    continue;
                }

                try {
                    DB::beginTransaction();

                    $finalGrade = $grade ?: $this->calculateGrade($subjectScore);
                    $finalRemarks = $remarks ?: $this->getRemarks($subjectScore);

                    // Check if mark already exists
                    $existingMark = Mark::where('student_id', $student->id)
                        ->where('subject_id', $subject->id)
                        ->where('class_id', $request->class_id)
                        ->where('academic_year_id', $request->academic_year_id)
                        ->where('term_id', $request->term_id)
                        ->first();

                    if ($existingMark) {
                        $existingMark->update([
                            'subject_score' => $subjectScore,
                            'grade' => $finalGrade,
                            'remarks' => $finalRemarks,
                            'teacher_id' => $teacher->id,
                            'updated_by' => $teacher->id,
                        ]);
                        $updated++;
                    } else {
                        Mark::create([
                            'student_id' => $student->id,
                            'subject_id' => $subject->id,
                            'class_id' => $request->class_id,
                            'academic_year_id' => $request->academic_year_id,
                            'term_id' => $request->term_id,
                            'teacher_id' => $teacher->id,
                            'subject_score' => $subjectScore,
                            'grade' => $finalGrade,
                            'remarks' => $finalRemarks,
                            'created_by' => $teacher->id,
                            'updated_by' => $teacher->id,
                            'is_published' => 1,
                        ]);
                        $created++;
                    }

                    DB::commit();

                } catch (\Exception $e) {
                    DB::rollBack();
                    $errors[] = "Row {$rowNumber}: " . $e->getMessage();
                }
            }

            fclose($handle);

            // Build response
            if ($created === 0 && $updated === 0 && empty($errors)) {
                return redirect()->route('teacher.import.index')
                    ->with('warning', '⚠️ No data was imported. Your file might be empty or contain no valid data.<br><br>📋 <strong>Debug Info:</strong><br>• Class: ' . $className . '<br>• Students in class: ' . count($studentAdmissionNumbers) . '<br>• Subjects assigned: ' . count($subjectNames) . '<br>• Students: ' . implode(', ', $studentAdmissionNumbers));
            }

            $message = "✅ Import completed!<br>";
            $message .= "📥 {$created} marks created, {$updated} marks updated!";

            if (!empty($errors)) {
                $message .= "<br><br><strong>Errors:</strong><br>";
                $message .= "❌ " . implode("<br>❌ ", array_slice($errors, 0, 10));
                if (count($errors) > 10) {
                    $message .= "<br>... and " . (count($errors) - 10) . " more errors.";
                }
            }

            return redirect()->route('teacher.import.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            Log::error('Import error: ' . $e->getMessage() . "\n" . $e->getTraceAsString());
            
            return redirect()->route('teacher.import.index')
                ->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    // Removed downloadSample() method

    public function history()
    {
        $teacher = Auth::user();
        return view('teacher.import.history');
    }

    public function status($import)
    {
        return response()->json(['status' => 'completed']);
    }

    public function destroy($import)
    {
        return redirect()->back()->with('success', 'Import record deleted.');
    }

    private function calculateGrade($marks)
    {
        if ($marks >= 80) return 'A';
        if ($marks >= 70) return 'B+';
        if ($marks >= 60) return 'B';
        if ($marks >= 50) return 'C+';
        if ($marks >= 40) return 'C';
        if ($marks >= 30) return 'D';
        return 'F';
    }

    private function getRemarks($marks)
    {
        if ($marks >= 80) return 'Excellent';
        if ($marks >= 70) return 'Very Good';
        if ($marks >= 60) return 'Good';
        if ($marks >= 50) return 'Average';
        if ($marks >= 40) return 'Below Average';
        if ($marks >= 30) return 'Poor';
        return 'Very Poor';
    }
}