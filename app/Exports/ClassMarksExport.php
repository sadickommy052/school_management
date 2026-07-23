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
            'admission_number',
            'student_name',
        ];

        // Add subject columns
        foreach ($this->subjects as $subject) {
            $headings[] = strtolower($subject->name);
        }

        return $headings;
    }

    public function map($student): array
    {
        $row = [
            $student->admission_number,
            $student->full_name,
        ];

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
                if (isset($mark->subject_score) && $mark->subject_score > 0) {
                    $score = $mark->subject_score;
                } elseif (isset($mark->marks) && $mark->marks > 0) {
                    $score = $mark->marks;
                } elseif (isset($mark->total_score) && $mark->total_score > 0) {
                    $score = $mark->total_score;
                }
            }
            
            $row[] = $score;
        }

        return $row;
    }

    public function styles(Worksheet $sheet)
    {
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
        
        // Apply borders
        if ($highestRow > 1) {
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
        
        return $sheet;
    }

    public function columnWidths(): array
    {
        return [
            'A' => 20, // admission_number
            'B' => 25, // student_name
        ];
    }

    public function title(): string
    {
        $className = $this->class ? $this->class->form . ' ' . $this->class->stream : 'Class';
        $termName = $this->term ? $this->term->name : 'Term';
        return $className . ' - ' . $termName . ' Marks';
    }
}