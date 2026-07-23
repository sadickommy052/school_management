<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mark extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'marks';

    protected $fillable = [
        'student_id',
        'subject_id',
        'class_id',
        'teacher_id',
        'term_id',
        'academic_year_id',
        'subject_score',
        'continuous_assessment',
        'mid_term_exam',
        'end_term_exam',
        'practical_score',
        'theory_score',
        'project_score',
        'total_score',
        'grade',
        'division',
        'grade_point',
        'remarks',
        'position',
        'is_published'
    ];

    protected $casts = [
        'subject_score' => 'decimal:2',
        'continuous_assessment' => 'decimal:2',
        'mid_term_exam' => 'decimal:2',
        'end_term_exam' => 'decimal:2',
        'practical_score' => 'decimal:2',
        'theory_score' => 'decimal:2',
        'project_score' => 'decimal:2',
        'total_score' => 'decimal:2',
        'grade_point' => 'integer',
        'position' => 'integer',
        'is_published' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // Relationships
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function class()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id');
    }

    public function term()
    {
        return $this->belongsTo(Term::class, 'term_id');
    }

    // ============ GRADE CALCULATION METHODS ============
    
    /**
     * Calculate grade based on score (instance method)
     */
    public function calculateGrade()
    {
        $score = $this->total_score ?? $this->subject_score ?? 0;
        $gradeInfo = $this->getGradeInfo($score);
        
        $this->grade = $gradeInfo['grade'];
        $this->grade_point = $gradeInfo['grade_point'];
        $this->division = $gradeInfo['division'];
        $this->remarks = $gradeInfo['remarks'];
        
        return $this;
    }

    /**
     * Calculate division (instance method)
     */
    public function calculateDivision()
    {
        return $this->calculateGrade();
    }

    /**
     * Static method to calculate division from score
     */
    public static function calculateDivisionStatic($score)
    {
        $info = self::getGradeInfo($score);
        return $info['division'];
    }

    /**
     * Static method to get grade info
     */
    public static function getGradeInfo($score)
    {
        if ($score >= 75) {
            return ['grade' => 'A', 'grade_point' => 1, 'division' => 'I', 'remarks' => 'Excellent'];
        } elseif ($score >= 65) {
            return ['grade' => 'B', 'grade_point' => 2, 'division' => 'I', 'remarks' => 'Very Good'];
        } elseif ($score >= 45) {
            return ['grade' => 'C', 'grade_point' => 3, 'division' => 'II', 'remarks' => 'Good'];
        } elseif ($score >= 30) {
            return ['grade' => 'D', 'grade_point' => 4, 'division' => 'III', 'remarks' => 'Satisfactory'];
        } else {
            return ['grade' => 'F', 'grade_point' => 5, 'division' => 'IV', 'remarks' => 'Fail'];
        }
    }

    /**
     * Static method to calculate total score from components
     */
    public static function calculateTotalScoreStatic($data)
    {
        $total = 0;
        
        if (isset($data['subject_score'])) {
            $total += $data['subject_score'];
        }
        if (isset($data['continuous_assessment'])) {
            $total += $data['continuous_assessment'];
        }
        if (isset($data['mid_term_exam'])) {
            $total += $data['mid_term_exam'];
        }
        if (isset($data['end_term_exam'])) {
            $total += $data['end_term_exam'];
        }
        if (isset($data['practical_score'])) {
            $total += $data['practical_score'];
        }
        if (isset($data['theory_score'])) {
            $total += $data['theory_score'];
        }
        if (isset($data['project_score'])) {
            $total += $data['project_score'];
        }
        
        return $total;
    }

    // ============ ACCESSORS ============
    
    public function getGradeLetterAttribute()
    {
        $info = self::getGradeInfo($this->total_score ?? 0);
        return $info['grade'];
    }

    public function getGradePointAttribute()
    {
        $info = self::getGradeInfo($this->total_score ?? 0);
        return $info['grade_point'];
    }

    public function getDivisionAttribute()
    {
        $info = self::getGradeInfo($this->total_score ?? 0);
        return $info['division'];
    }

    public function getRemarksAttribute()
    {
        $info = self::getGradeInfo($this->total_score ?? 0);
        return $info['remarks'];
    }

    // ============ SCOPES ============
    
    public function scopePublished($query)
    {
        return $query->where('is_published', 1);
    }

    public function scopeByStudent($query, $studentId)
    {
        return $query->where('student_id', $studentId);
    }

    public function scopeBySubject($query, $subjectId)
    {
        return $query->where('subject_id', $subjectId);
    }

    public function scopeByClass($query, $classId)
    {
        return $query->where('class_id', $classId);
    }

    public function scopeByTerm($query, $termId)
    {
        return $query->where('term_id', $termId);
    }

    public function scopeByAcademicYear($query, $academicYearId)
    {
        return $query->where('academic_year_id', $academicYearId);
    }
}