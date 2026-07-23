<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Result extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'student_id',
        'class_id',
        'term_id',
        'academic_year_id',
        'total_marks',
        'average',
        'grade',
        'grade_point',
        'division',
        'remarks',
        'subject_count',
        'is_published'
    ];

    protected $casts = [
        'total_marks' => 'float',
        'average' => 'float',
        'grade_point' => 'integer',
        'subject_count' => 'integer',
        'is_published' => 'boolean',
    ];

    /**
     * Get the student that owns the result.
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the class that owns the result.
     */
    public function class()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    /**
     * Get the term that owns the result.
     */
    public function term()
    {
        return $this->belongsTo(Term::class);
    }

    /**
     * Get the academic year that owns the result.
     */
    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    /**
     * Scope for published results.
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', 1);
    }

    /**
     * Scope for a specific student.
     */
    public function scopeForStudent($query, $studentId)
    {
        return $query->where('student_id', $studentId);
    }

    /**
     * Scope for a specific class.
     */
    public function scopeForClass($query, $classId)
    {
        return $query->where('class_id', $classId);
    }

    /**
     * Scope for a specific term.
     */
    public function scopeForTerm($query, $termId)
    {
        return $query->where('term_id', $termId);
    }

    /**
     * Scope for a specific academic year.
     */
    public function scopeForAcademicYear($query, $academicYearId)
    {
        return $query->where('academic_year_id', $academicYearId);
    }
}