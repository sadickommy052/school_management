<?php

namespace App\Exports;

use App\Models\Student;
use App\Models\Subject;
use App\Models\Mark;
use App\Models\Term;
use App\Models\AcademicYear;
use App\Models\ClassModel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class ClassMarksExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithTitle, WithColumnWidths
{
    protected $classId;
    protected $termId;
    protected $academicYearId;
    protected $subjects;
    protected $class;
    protected $term;
    protected $academicYear;

    public function __construct($classId, $termId, $academicYearId)
    {
        $this->classId = $classId;
        $this->termId = $termId;
        $this->academicYearId = $academicYearId;
        
        $this->class = ClassModel::find($classId);
        $this->term = Term::find($termId);
        $this->academicYear = AcademicYear::find($academicYearId);
        
        // Get subjects for this class
        $this->subjects = Subject::whereHas('teacherSubjects', function($query) {
            $query->where('class_id', $this->classId)
                  ->where('is_active', true);
        })->orderBy('name')->get();
    }

    public function collection()
    {
        return Student::where('class_id', $this->classId)
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->orderBy('full_name')
            ->get();
    }

    public function headings(): array
    {
        $headings = [
            '#',
            'Admission Number',
            'Student Name',
            'Gender',
        ];

        // Add subject columns
        foreach ($this->subjects as $subject) {
            $headings[] = ucfirst($subject->name);
        }

        // Add total, average, grade, remarks columns
        $headings[] = 'Total';
        $headings[] = 'Average';
        $headings[] = 'Grade';
        $headings[] = 'Remarks';

        return $headings;
    }

    public function map($student): array
    {
        static $rowNumber = 0;
        $rowNumber++;
        
        $row = [
            $rowNumber,
            $student->admission_number,
            $student->full_name,
            $student->gender ?? 'N/A',
        ];

        $totalScore = 0;
        $subjectCount = 0;

        // Get marks for each subject
        foreach ($this->subjects as $subject) {
            $mark = Mark::where('student_id', $student->id)
                ->where('subject_id', $subject->id)
                ->where('class_id', $this->classId)
                ->where('term_id', $this->termId)
                ->where('academic_year_id', $this->academicYearId)
                ->first();

            $score = '';
            if ($mark) {
                // Check for subject_score first, then total_score, then marks
                if (isset($mark->subject_score) && $mark->subject_score > 0) {
                    $score = $mark->subject_score;
                } elseif (isset($mark->total_score) && $mark->total_score > 0) {
                    $score = $mark->total_score;
                } elseif (isset($mark->marks) && $mark->marks > 0) {
                    $score = $mark->marks;
                }
                
                if (is_numeric($score) && $score > 0) {
                    $totalScore += $score;
                    $subjectCount++;
                }
            }
            
            $row[] = $score;
        }

        // Calculate total, average, grade, remarks
        $average = $subjectCount > 0 ? round($totalScore / $subjectCount, 1) : 0;
        $grade = $this->calculateGrade($average);
        $remarks = $this->getRemarks($average);

        $row[] = $subjectCount > 0 ? round($totalScore, 1) : '';
        $row[] = $subjectCount > 0 ? $average : '';
        $row[] = $subjectCount > 0 ? $grade : '';
        $row[] = $subjectCount > 0 ? $remarks : '';

        return $row;
    }

    public function styles(Worksheet $sheet)
    {
        // Get highest column and row
        $highestColumn = $sheet->getHighestColumn();
        $highestRow = $sheet->getHighestRow();
        
        // Style header row
        $headerStyle = $sheet->getStyle('A1:' . $highestColumn . '1');
        $headerStyle->getFont()->setBold(true);
        $headerStyle->getFont()->setSize(11);
        $headerStyle->getFont()->getColor()->setARGB('FFFFFFFF');
        $headerStyle->getFill()->setFillType(Fill::FILL_SOLID);
        $headerStyle->getFill()->getStartColor()->setARGB('FF4F81BD');
        $headerStyle->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $headerStyle->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        
        // Freeze header row
        $sheet->freezePane('A2');
        
        // Apply borders to all cells
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => 'FF000000'],
                ],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ];
        
        if ($highestRow > 1) {
            $sheet->getStyle('A1:' . $highestColumn . $highestRow)->applyFromArray($styleArray);
        }
        
        // Alternate row colors
        for ($row = 2; $row <= $highestRow; $row++) {
            if ($row % 2 == 0) {
                $sheet->getStyle('A' . $row . ':' . $highestColumn . $row)
                    ->getFill()->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setARGB('FFF2F2F2');
            }
        }
        
        // Color grade cells
        $gradeColumnIndex = 4 + count($this->subjects) + 3; // #, Admission, Name, Gender + subjects + Total, Average, Grade
        $gradeColumn = $this->getColumnLetter($gradeColumnIndex);
        if ($gradeColumn) {
            for ($row = 2; $row <= $highestRow; $row++) {
                $grade = $sheet->getCell($gradeColumn . $row)->getValue();
                $color = $this->getGradeColor($grade);
                if ($color) {
                    $sheet->getStyle($gradeColumn . $row)
                        ->getFill()->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()->setARGB($color);
                }
            }
        }
        
        return $sheet;
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,      // #
            'B' => 20,     // Admission Number
            'C' => 25,     // Student Name
            'D' => 12,     // Gender
        ];
    }

    public function title(): string
    {
        $className = $this->class ? $this->class->form . ' ' . $this->class->stream : 'Class';
        $termName = $this->term ? $this->term->name : 'Term';
        return $className . ' - ' . $termName . ' Marks';
    }

    private function calculateGrade($score)
    {
        if ($score >= 80) return 'A';
        if ($score >= 70) return 'B+';
        if ($score >= 60) return 'B';
        if ($score >= 50) return 'C+';
        if ($score >= 40) return 'C';
        if ($score >= 30) return 'D';
        return 'F';
    }

    private function getRemarks($score)
    {
        if ($score >= 80) return 'Excellent';
        if ($score >= 70) return 'Very Good';
        if ($score >= 60) return 'Good';
        if ($score >= 50) return 'Average';
        if ($score >= 40) return 'Below Average';
        if ($score >= 30) return 'Poor';
        return 'Very Poor';
    }

    private function getGradeColor($grade)
    {
        $colors = [
            'A' => 'FF28A745',   // Green
            'B+' => 'FF20C997',  // Teal
            'B' => 'FF17A2B8',   // Blue
            'C+' => 'FFFFC107',  // Yellow
            'C' => 'FFFD7E14',   // Orange
            'D' => 'FFFD7E14',   // Orange
            'F' => 'FFDC3545',   // Red
        ];
        return $colors[$grade] ?? null;
    }

    private function getColumnLetter($index)
    {
        $letters = range('A', 'Z');
        $count = count($letters);
        
        if ($index <= $count) {
            return $letters[$index - 1];
        }
        
        // For columns beyond Z (AA, AB, etc.)
        $first = floor(($index - 1) / $count);
        $second = ($index - 1) % $count;
        return $letters[$first - 1] . $letters[$second];
    }
}