<?php

namespace App\Imports;

use App\Models\Mark;
use App\Models\Student;
use App\Models\Subject;
use App\Models\ClassModel;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class ClassMarksImport implements ToCollection, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use SkipsFailures;

    protected $classId;
    protected $termId;
    protected $academicYearId;
    protected $teacherId;
    protected $subjects;
    protected $subjectMap = [];
    protected $created = 0;
    protected $updated = 0;
    protected $skipped = 0;
    protected $errors = [];
    protected $warnings = [];
    protected $isHorizontal = false;

    public function __construct($classId, $termId, $academicYearId, $teacherId)
    {
        $this->classId = $classId;
        $this->termId = $termId;
        $this->academicYearId = $academicYearId;
        $this->teacherId = $teacherId;
        
        // Get all subjects for this class
        $this->subjects = Subject::whereHas('teacherSubjects', function($query) {
            $query->where('class_id', $this->classId)
                  ->where('is_active', true);
        })->orderBy('name')->get();
        
        // Build subject map for horizontal format (case-insensitive)
        foreach ($this->subjects as $subject) {
            $key = strtolower(trim($subject->name));
            $this->subjectMap[$key] = $subject->id;
            // Also add without spaces for flexibility
            $keyNoSpace = str_replace(' ', '', $key);
            $this->subjectMap[$keyNoSpace] = $subject->id;
        }
    }

    public function collection(Collection $rows)
    {
        if ($rows->isEmpty()) {
            $this->errors[] = "The uploaded file is empty.";
            return;
        }

        // Get headers from first row
        $firstRow = $rows->first();
        $headers = array_keys($firstRow->toArray());
        $headersLower = array_map('strtolower', $headers);
        
        Log::info('Import Headers', ['headers' => $headersLower]);

        // Determine format
        if (in_array('subject_name', $headersLower)) {
            // Vertical format: admission_number, student_name, subject_name, subject_score
            $this->isHorizontal = false;
            Log::info('Using vertical format (subject_name column found)');
            $this->importVertical($rows);
        } else {
            // Check for horizontal format (subject columns)
            $hasSubjectColumns = false;
            foreach ($this->subjectMap as $key => $subjectId) {
                if (in_array($key, $headersLower)) {
                    $hasSubjectColumns = true;
                    break;
                }
            }
            
            if ($hasSubjectColumns) {
                $this->isHorizontal = true;
                Log::info('Using horizontal format (subject columns found)');
                $this->importHorizontal($rows);
            } else {
                // Try to detect if it's a horizontal format with different column names
                // Check if any header matches subject names partially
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
                
                if ($hasSubjectColumns) {
                    $this->isHorizontal = true;
                    Log::info('Using horizontal format (partial subject match found)');
                    $this->importHorizontal($rows);
                } else {
                    $this->errors[] = "Unable to determine file format. Please use the template provided.";
                    Log::warning('Unable to determine import format', ['headers' => $headersLower]);
                }
            }
        }
    }

    /**
     * Import vertical format: admission_number, student_name, subject_name, subject_score
     */
    private function importVertical(Collection $rows)
    {
        $rowNumber = 1;
        
        foreach ($rows as $row) {
            $rowNumber++;
            
            // Extract data
            $admissionNumber = trim($row['admission_number'] ?? '');
            $studentName = trim($row['student_name'] ?? '');
            $subjectName = trim($row['subject_name'] ?? '');
            $score = $this->parseNumber($row['subject_score'] ?? null);

            // Validate admission number
            if (empty($admissionNumber)) {
                $this->errors[] = "Row {$rowNumber}: Admission number is required";
                $this->skipped++;
                continue;
            }

            // Validate subject name
            if (empty($subjectName)) {
                $this->errors[] = "Row {$rowNumber}: Subject name is required for student '{$admissionNumber}'";
                $this->skipped++;
                continue;
            }

            // Find student
            $student = Student::where('admission_number', $admissionNumber)
                ->where('class_id', $this->classId)
                ->whereNull('deleted_at')
                ->first();

            if (!$student) {
                $this->errors[] = "Row {$rowNumber}: Student '{$admissionNumber}' not found in this class";
                $this->skipped++;
                continue;
            }

            // Find subject (case-insensitive)
            $subject = Subject::whereRaw('LOWER(name) = ?', [strtolower($subjectName)])->first();
            
            if (!$subject) {
                $this->errors[] = "Row {$rowNumber}: Subject '{$subjectName}' not found in the system";
                $this->skipped++;
                continue;
            }

            // Check if subject belongs to this class
            if (!$this->subjects->contains('id', $subject->id)) {
                $this->errors[] = "Row {$rowNumber}: Subject '{$subjectName}' is not assigned to this class";
                $this->skipped++;
                continue;
            }

            // Validate score
            if ($score === null) {
                $this->errors[] = "Row {$rowNumber}: Score is required for '{$student->full_name}' in '{$subjectName}'";
                $this->skipped++;
                continue;
            }

            if ($score < 0 || $score > 100) {
                $this->errors[] = "Row {$rowNumber}: Score for '{$student->full_name}' in '{$subjectName}' is {$score}. Must be 0-100";
                $this->skipped++;
                continue;
            }

            // Save the mark
            $this->saveMark($student->id, $subject->id, $score);
        }
    }

    /**
     * Import horizontal format: admission_number, student_name, subject1, subject2, ...
     */
    private function importHorizontal(Collection $rows)
    {
        $rowNumber = 1;
        
        foreach ($rows as $row) {
            $rowNumber++;
            
            // Extract admission number
            $admissionNumber = trim($row['admission_number'] ?? '');
            
            if (empty($admissionNumber)) {
                $this->errors[] = "Row {$rowNumber}: Admission number is required";
                $this->skipped++;
                continue;
            }

            // Find student
            $student = Student::where('admission_number', $admissionNumber)
                ->where('class_id', $this->classId)
                ->whereNull('deleted_at')
                ->first();

            if (!$student) {
                $this->errors[] = "Row {$rowNumber}: Student '{$admissionNumber}' not found in this class";
                $this->skipped++;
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

                // Check if this column is a subject (case-insensitive)
                $subjectId = null;
                $matchedKey = null;
                
                // Direct match
                if (isset($this->subjectMap[$keyLower])) {
                    $subjectId = $this->subjectMap[$keyLower];
                    $matchedKey = $keyLower;
                } else {
                    // Try partial match
                    foreach ($this->subjectMap as $mapKey => $mapSubjectId) {
                        if (strpos($keyLower, $mapKey) !== false || strpos($mapKey, $keyLower) !== false) {
                            $subjectId = $mapSubjectId;
                            $matchedKey = $mapKey;
                            break;
                        }
                    }
                }

                if ($subjectId && !in_array($subjectId, $processedSubjects)) {
                    $processedSubjects[] = $subjectId;
                    $score = $this->parseNumber($value);
                    
                    if ($score !== null) {
                        if ($score < 0 || $score > 100) {
                            $this->errors[] = "Row {$rowNumber}: Score for '{$student->full_name}' in '{$key}' is {$score}. Must be 0-100";
                            continue;
                        }
                        $hasMarks = true;
                        $this->saveMark($student->id, $subjectId, $score);
                    }
                }
            }

            if (!$hasMarks) {
                $this->warnings[] = "Row {$rowNumber}: No valid marks found for student '{$student->full_name}'";
                $this->skipped++;
            }
        }
    }

    /**
     * Save or update a mark
     */
    private function saveMark($studentId, $subjectId, $score)
    {
        try {
            $existingMark = Mark::where('student_id', $studentId)
                ->where('subject_id', $subjectId)
                ->where('class_id', $this->classId)
                ->where('term_id', $this->termId)
                ->where('academic_year_id', $this->academicYearId)
                ->first();

            // Calculate grade and remarks based on Tanzania O-Level system
            $grade = $this->calculateGrade($score);
            $gradePoint = $this->getGradePoint($grade);
            $remarks = $this->getRemarks($grade);

            if ($existingMark) {
                $existingMark->subject_score = $score;
                $existingMark->grade = $grade;
                $existingMark->grade_point = $gradePoint;
                $existingMark->remarks = $remarks;
                $existingMark->teacher_id = $this->teacherId;
                $existingMark->save();
                $this->updated++;
            } else {
                Mark::create([
                    'student_id' => $studentId,
                    'subject_id' => $subjectId,
                    'class_id' => $this->classId,
                    'teacher_id' => $this->teacherId,
                    'term_id' => $this->termId,
                    'academic_year_id' => $this->academicYearId,
                    'subject_score' => $score,
                    'grade' => $grade,
                    'grade_point' => $gradePoint,
                    'remarks' => $remarks,
                    'is_published' => 1,
                ]);
                $this->created++;
            }
        } catch (\Exception $e) {
            Log::error('Error saving mark: ' . $e->getMessage());
            $this->errors[] = "Database error: " . $e->getMessage();
        }
    }

    /**
     * Calculate grade based on Tanzania O-Level system
     */
    private function calculateGrade($score)
    {
        if ($score >= 75) return 'A';
        if ($score >= 65) return 'B';
        if ($score >= 45) return 'C';
        if ($score >= 30) return 'D';
        return 'F';
    }

    /**
     * Get grade point based on grade
     */
    private function getGradePoint($grade)
    {
        $points = [
            'A' => 1,
            'B' => 2,
            'C' => 3,
            'D' => 4,
            'F' => 5
        ];
        return $points[$grade] ?? 5;
    }

    /**
     * Get remarks based on grade
     */
    private function getRemarks($grade)
    {
        $remarks = [
            'A' => 'Excellent',
            'B' => 'Very Good',
            'C' => 'Good',
            'D' => 'Satisfactory',
            'F' => 'Fail'
        ];
        return $remarks[$grade] ?? 'Fail';
    }

    private function parseNumber($value)
    {
        if ($value === null || $value === '' || $value === 'null' || $value === 'NULL') {
            return null;
        }
        
        // If it's a string, clean it
        if (is_string($value)) {
            // Remove any non-numeric characters except decimal point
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
            // No strict rules here, handled in collection method
        ];
    }

    public function getCreatedCount()
    {
        return $this->created;
    }

    public function getUpdatedCount()
    {
        return $this->updated;
    }

    public function getSkippedCount()
    {
        return $this->skipped;
    }

    public function getErrors()
    {
        return $this->errors;
    }

    public function getWarnings()
    {
        return $this->warnings;
    }
}