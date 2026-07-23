<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GradeScale extends Model
{
    protected $fillable = [
        'grade',
        'division',
        'min_score',
        'max_score',
        'remarks',
        'description',
        'is_active'
    ];

    protected $casts = [
        'min_score' => 'decimal:2',
        'max_score' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Get grade details based on score
    public static function getGradeDetails($score)
    {
        return self::where('min_score', '<=', $score)
            ->where('max_score', '>=', $score)
            ->where('is_active', true)
            ->first();
    }

    // Get grade letter only
    public static function getGrade($score)
    {
        $grade = self::getGradeDetails($score);
        return $grade ? $grade->grade : 'F';
    }

    // Get division
    public static function getDivision($score)
    {
        $grade = self::getGradeDetails($score);
        return $grade ? $grade->division : 'IV';
    }

    // Get remarks
    public static function getRemarks($score)
    {
        $grade = self::getGradeDetails($score);
        return $grade ? $grade->remarks : 'Fail';
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
