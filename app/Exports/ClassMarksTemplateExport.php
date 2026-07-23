<?php

namespace App\Exports;

use App\Models\Student;
use App\Models\Subject;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class ClassMarksTemplateExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithTitle
{
    protected $classId;
    protected $termId;
    protected $academicYearId;
    protected $subjects;
    protected $class;
    protected $students;

    public function __construct($classId, $termId, $academicYearId)
    {
        $this->classId = $classId;
        $this->termId = $termId;
        $this->academicYearId = $academicYearId;
        
        $this->class = \App\Models\ClassModel::find($classId);
        
        // Get subjects for this class
        $this->subjects = Subject::whereHas('teacherSubjects', function($query) {
            $query->where('class_id', $this->classId)
                  ->where('is_active', true);
        })->orderBy('name')->get();
        
        // Get students for this class
        $this->students = Student::where('class_id', $this->classId)
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->orderBy('full_name')
            ->get();
    }

    public function collection()
    {
        $data = collect();
        
        // Create a row for each student (Horizontal Format)
        foreach ($this->students as $student) {
            $rowData = [
                'admission_number' => $student->admission_number,
                'student_name' => $student->full_name,
            ];
            
            // Add empty columns for each subject
            foreach ($this->subjects as $subject) {
                $rowData[$subject->name] = '';
            }
            
            $data->push((object) $rowData);
        }
        
        return $data;
    }

    public function headings(): array
    {
        $headings = [
            'admission_number',
            'student_name',
        ];

        // Add subject columns
        foreach ($this->subjects as $subject) {
            $headings[] = $subject->name;
        }

        return $headings;
    }

    public function map($row): array
    {
        $data = [
            $row->admission_number,
            $row->student_name,
        ];

        // Add empty marks for each subject
        foreach ($this->subjects as $subject) {
            $data[] = $row->{$subject->name} ?? '';
        }

        return $data;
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
        
        // Set column widths
        $sheet->getColumnDimension('A')->setWidth(20);
        $sheet->getColumnDimension('B')->setWidth(25);
        
        // Highlight empty cells for subjects (light yellow)
        $subjectColumns = count($this->subjects);
        for ($col = 3; $col <= 2 + $subjectColumns; $col++) {
            $columnLetter = $this->getColumnLetter($col);
            for ($row = 2; $row <= $highestRow; $row++) {
                $cell = $sheet->getCell($columnLetter . $row);
                if (empty($cell->getValue())) {
                    $sheet->getStyle($columnLetter . $row)
                        ->getFill()->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()->setARGB('FFFFFF00');
                }
            }
        }
        
        return $sheet;
    }

    private function getColumnLetter($index)
    {
        $letters = range('A', 'Z');
        $count = count($letters);
        
        if ($index <= $count) {
            return $letters[$index - 1];
        }
        
        $first = floor(($index - 1) / $count);
        $second = ($index - 1) % $count;
        return $letters[$first - 1] . $letters[$second];
    }

    public function title(): string
    {
        $className = $this->class ? $this->class->form . ' ' . $this->class->stream : 'Class';
        return $className . ' - Import Template';
    }
}