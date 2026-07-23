<?php

namespace App\Helpers;

use App\Models\GradeScale;

class Helper
{
    /**
     * Get grade based on score
     */
    public static function getGrade($score)
    {
        return GradeScale::getGrade($score);
    }

    /**
     * Get division based on score
     */
    public static function getDivision($score)
    {
        return GradeScale::getDivision($score);
    }

    /**
     * Get remarks based on score
     */
    public static function getRemarks($score)
    {
        return GradeScale::getRemarks($score);
    }

    /**
     * Format number with 2 decimal places
     */
    public static function formatNumber($number)
    {
        return number_format((float)$number, 2);
    }

    /**
     * Get student full name
     */
    public static function getStudentName($student)
    {
        return $student->full_name ?? 'N/A';
    }

    /**
     * Get subject name
     */
    public static function getSubjectName($subject)
    {
        return $subject->name ?? 'N/A';
    }

    /**
     * Get class name
     */
    public static function getClassName($class)
    {
        if ($class) {
            return $class->form . ' ' . $class->stream;
        }
        return 'N/A';
    }
}
