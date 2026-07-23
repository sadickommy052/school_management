<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'students';

    protected $fillable = [
        'admission_number',
        'full_name',
        'gender',
        'date_of_birth',
        'class_id',
        'academic_year_id',
        'user_id',
        'guardian_name',
        'guardian_phone',
        'guardian_email',
        'guardian_occupation',
        'address',
        'nationality',
        'religion',
        'enrollment_date',
        'is_active',
        'profile_photo'
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'enrollment_date' => 'date',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // Relationships
    public function class()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function marks()
    {
        return $this->hasMany(Mark::class, 'student_id');
    }

    public function marksWithSubject()
    {
        return $this->hasMany(Mark::class, 'student_id')->with('subject');
    }

    // ============ GRADE CALCULATION METHODS ============
    
    /**
     * Get grade information from a score
     */
    public function getGradeFromScore($score)
    {
        if ($score >= 75) {
            return ['grade' => 'A', 'point' => 1, 'remark' => 'Excellent'];
        } elseif ($score >= 65) {
            return ['grade' => 'B', 'point' => 2, 'remark' => 'Very Good'];
        } elseif ($score >= 45) {
            return ['grade' => 'C', 'point' => 3, 'remark' => 'Good'];
        } elseif ($score >= 30) {
            return ['grade' => 'D', 'point' => 4, 'remark' => 'Satisfactory'];
        } else {
            return ['grade' => 'F', 'point' => 5, 'remark' => 'Fail'];
        }
    }

    /**
     * Get division from total grade points
     */
    public function getDivision($totalPoints)
    {
        if ($totalPoints >= 7 && $totalPoints <= 17) {
            return ['division' => 'I', 'description' => 'Excellent'];
        } elseif ($totalPoints >= 18 && $totalPoints <= 21) {
            return ['division' => 'II', 'description' => 'Very Good'];
        } elseif ($totalPoints >= 22 && $totalPoints <= 25) {
            return ['division' => 'III', 'description' => 'Good'];
        } elseif ($totalPoints >= 26 && $totalPoints <= 33) {
            return ['division' => 'IV', 'description' => 'Satisfactory'];
        } elseif ($totalPoints >= 34 && $totalPoints <= 35) {
            return ['division' => '0', 'description' => 'Incomplete'];
        }
        return ['division' => 'N/A', 'description' => 'Not Available'];
    }

    // ============ ACCESSORS ============
    
    public function getAverageMarksAttribute()
    {
        return $this->marks()->avg('marks') ?? 0;
    }

    public function getTotalMarksAttribute()
    {
        return $this->marks()->sum('marks') ?? 0;
    }

    public function getSubjectsCountAttribute()
    {
        return $this->marks()->distinct('subject_id')->count('subject_id');
    }

    public function getGradeAttribute()
    {
        $average = $this->average_marks;
        $gradeInfo = $this->getGradeFromScore($average);
        return $gradeInfo['grade'];
    }

    public function getGradePointAttribute()
    {
        $average = $this->average_marks;
        $gradeInfo = $this->getGradeFromScore($average);
        return $gradeInfo['point'];
    }

    public function getGradeRemarkAttribute()
    {
        $average = $this->average_marks;
        $gradeInfo = $this->getGradeFromScore($average);
        return $gradeInfo['remark'];
    }

    public function getTotalGradePointsAttribute()
    {
        $marks = $this->marks;
        $totalPoints = 0;
        foreach ($marks as $mark) {
            $gradeInfo = $this->getGradeFromScore($mark->marks);
            $totalPoints += $gradeInfo['point'];
        }
        return $totalPoints;
    }

    public function getDivisionInfoAttribute()
    {
        $totalPoints = $this->total_grade_points;
        return $this->getDivision($totalPoints);
    }

    public function getDivisionAttribute()
    {
        return $this->division_info['division'];
    }

    public function getDivisionDescriptionAttribute()
    {
        return $this->division_info['description'];
    }

    // ============ SCOPES ============
    
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByClass($query, $classId)
    {
        return $query->where('class_id', $classId);
    }

    public function scopeByAdmission($query, $admissionNumber)
    {
        return $query->where('admission_number', $admissionNumber);
    }
}