<?php

namespace App\Imports;

use App\Models\Student;
use App\Models\Subject;
use App\Models\Mark;
use App\Models\ClassModel;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\Importable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class MarksImport implements ToCollection, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use Importable, SkipsFailures;

    protected $classId;
    protected $termId;
    protected $academicYearId;
    protected $teacherId;
    protected $subjects;
    protected $classStudents;
    protected $subjectMap = [];
    protected $result;

    public function __construct($classId, $termId, $academicYearId, $teacherId, $subjects, $classStudents)
    {
        $this->classId = $classId;
        $this->termId = $termId;
        $this->academicYearId = $academicYearId;
        $this->teacherId = $teacherId;
        $this->subjects = $subjects;
        $this->classStudents = $classStudents;
        $this->result = [
            'created' => 0,
            'updated' => 0,
            'warnings' => [],
            'errors' => []
        ];
        
        // Build subject map for horizontal format
        foreach ($this->subjects as $subject) {
            $key = strtolower(trim($subject->name));
            $this->subjectMap[$key] = $subject->id;
            $keyNoSpace = str_replace(' ', '', $key);
            $this->subjectMap[$keyNoSpace] = $subject->id;
        }
    }

    public function collection(Collection $rows)
    {
        if ($rows->isEmpty()) {
            $this->result['errors'][] = "The uploaded file is empty.";
            return;
        }

        // Get headers from first row
        $firstRow = $rows->first();
        $headers = array_keys($firstRow->toArray());
        $headersLower = array_map('strtolower', $headers);
        
        Log::info('MarksImport Headers', ['headers' => $headersLower]);

        // Check if this is horizontal format
        $hasSubjectColumns = false;
        foreach ($this->subjectMap as $key => $subjectId) {
            if (in_array($key, $headersLower)) {
                $hasSubjectColumns = true;
                break;
            }
        }
        
        // Try partial matching for horizontal format
        if (!$hasSubjectColumns) {
            foreach ($headersLower as $header) {
                foreach ($this->subjects as $subject) {
                    $subjectLower = strtolower(trim($subject->name));
                    if (strpos($header, $subjectLower) !== false || strpos($subjectLower, $header) !== false) {
                        $hasSubjectColumns = true;
                        break;
                    }
                }
                if ($hasSubjectColumns) break;
            }
        }
        
        if ($hasSubjectColumns) {
            Log::info('Using horizontal format');
            $this->importHorizontal($rows);
        } else {
            $this->result['errors'][] = "Unable to determine file format. Headers found: " . implode(', ', $headers);
            $this->result['errors'][] = "Expected format: admission_number, student_name, subject1, subject2, ...";
        }
    }

    /**
     * Import horizontal format: admission_number, student_name, subject1, subject2, ...
     */
    private function importHorizontal(Collection $rows)
    {
        $classData = ClassModel::find($this->classId);
        $className = $classData ? "Form {$classData->form} {$classData->stream}" : 'Unknown Class';
        $rowNumber = 1;
        
        foreach ($rows as $row) {
            $rowNumber++;
            
            $admissionNumber = trim($row['admission_number'] ?? '');
            $studentName = trim($row['student_name'] ?? '');
            
            if (empty($admissionNumber)) {
                $this->result['errors'][] = "Row {$rowNumber}: Admission number is required";
                continue;
            }

            // Check if student exists in this class
            if (!in_array($admissionNumber, $this->classStudents)) {
                $studentInSystem = Student::where('admission_number', $admissionNumber)
                    ->whereNull('deleted_at')
                    ->first();
                
                if ($studentInSystem) {
                    $studentClass = ClassModel::find($studentInSystem->class_id);
                    $studentClassName = $studentClass ? "Form {$studentClass->form} {$studentClass->stream}" : 'Unknown Class';
                    $this->result['errors'][] = "Row {$rowNumber}: Student '{$admissionNumber}' is in {$studentClassName}, but import is for {$className}";
                } else {
                    $this->result['errors'][] = "Row {$rowNumber}: Student '{$admissionNumber}' not found in the system";
                }
                continue;
            }

            $student = Student::where('admission_number', $admissionNumber)
                ->where('class_id', $this->classId)
                ->whereNull('deleted_at')
                ->first();

            if (!$student) {
                $this->result['errors'][] = "Row {$rowNumber}: Student '{$admissionNumber}' not found in class {$className}";
                continue;
            }

            $hasMarks = false;
            $processedSubjects = [];

            // Process each subject column
            foreach ($row as $key => $value) {
                $keyLower = strtolower(trim($key));
                
                // Skip non-subject columns
                $skipColumns = ['admission_number', 'student_name', 'gender', 'total', 'average', 'grade', 'remarks', 'division', 'position', '#', 'id'];
                if (in_array($keyLower, $skipColumns)) {
                    continue;
                }

                // Check if this column is a subject
                $subjectId = null;
                
                // Direct match
                if (isset($this->subjectMap[$keyLower])) {
                    $subjectId = $this->subjectMap[$keyLower];
                } else {
                    // Try partial match
                    foreach ($this->subjectMap as $mapKey => $mapSubjectId) {
                        if (strpos($keyLower, $mapKey) !== false || strpos($mapKey, $keyLower) !== false) {
                            $subjectId = $mapSubjectId;
                            break;
                        }
                    }
                }

                if ($subjectId && !in_array($subjectId, $processedSubjects)) {
                    $processedSubjects[] = $subjectId;
                    $marks = $this->parseNumber($value);
                    
                    if ($marks !== null) {
                        if ($marks < 0 || $marks > 100) {
                            $this->result['errors'][] = "Row {$rowNumber}: Score for '{$student->full_name}' in '{$key}' is {$marks}. Must be 0-100";
                            continue;
                        }
                        $hasMarks = true;
                        $this->saveMark($student->id, $subjectId, $marks, $rowNumber);
                    }
                }
            }

            if (!$hasMarks) {
                $this->result['warnings'][] = "Row {$rowNumber}: No valid marks found for student '{$student->full_name}'";
            }
        }
    }

    private function saveMark($studentId, $subjectId, $marks, $rowNumber)
    {
        try {
            \DB::beginTransaction();

            // Calculate grade and remarks
            $grade = $this->calculateGrade($marks);
            $gradePoint = $this->getGradePoint($grade);
            $remarks = $this->getRemarks($marks);

            $existingMark = Mark::where('student_id', $studentId)
                ->where('subject_id', $subjectId)
                ->where('class_id', $this->classId)
                ->where('academic_year_id', $this->academicYearId)
                ->where('term_id', $this->termId)
                ->first();

            if ($existingMark) {
                $existingMark->update([
                    'subject_score' => $marks,
                    'marks' => $marks,
                    'grade' => $grade,
                    'grade_point' => $gradePoint,
                    'remarks' => $remarks,
                    'teacher_id' => $this->teacherId,
                ]);
                $this->result['updated']++;
            } else {
                Mark::create([
                    'student_id' => $studentId,
                    'subject_id' => $subjectId,
                    'class_id' => $this->classId,
                    'teacher_id' => $this->teacherId,
                    'term_id' => $this->termId,
                    'academic_year_id' => $this->academicYearId,
                    'subject_score' => $marks,
                    'marks' => $marks,
                    'grade' => $grade,
                    'grade_point' => $gradePoint,
                    'remarks' => $remarks,
                    'is_published' => 1,
                ]);
                $this->result['created']++;
            }

            \DB::commit();

        } catch (\Exception $e) {
            \DB::rollBack();
            $this->result['errors'][] = "Row {$rowNumber}: Database error - " . $e->getMessage();
        }
    }

    private function parseNumber($value)
    {
        if ($value === null || $value === '' || $value === 'null' || $value === 'NULL') {
            return null;
        }
        
        if (is_string($value)) {
            $cleaned = preg_replace('/[^0-9.]/', '', $value);
            if ($cleaned === '') {
                return null;
            }
            return (float) $cleaned;
        }
        
        return (float) $value;
    }

    public function rules(): array
    {
        return [
            'admission_number' => 'required|string',
        ];
    }

    public function getResult()
    {
        return $this->result;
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