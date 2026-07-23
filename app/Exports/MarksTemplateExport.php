<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MarksTemplateExport implements FromArray, WithHeadings, ShouldAutoSize, WithStyles
{
    public function array(): array
    {
        return [
            ['STU/001', 'John Doe', 75, 80],
            ['STU/002', 'Jane Smith', 65, 70],
            ['STU/003', 'Bob Johnson', 85, 90],
        ];
    }

    public function headings(): array
    {
        return [
            'Admission Number',
            'Student Name',
            'Mid Term Exam',
            'End Term Exam',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
