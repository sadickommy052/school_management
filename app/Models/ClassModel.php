<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClassModel extends Model
{
    use SoftDeletes;

    protected $table = 'classes';

    protected $fillable = [
        'form',
        'stream',
        'academic_year_id',
        'class_teacher_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relationships
    public function students()
    {
        return $this->hasMany(Student::class, 'class_id');
    }

    public function teacherSubjects()
    {
        return $this->hasMany(TeacherSubject::class, 'class_id');
    }

    public function marks()
    {
        return $this->hasMany(Mark::class, 'class_id');
    }

    public function classTeacher()
    {
        return $this->belongsTo(User::class, 'class_teacher_id');
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id');
    }

    // Accessors
    public function getFullNameAttribute()
    {
        return $this->form . ' ' . $this->stream;
    }

    public function getStudentCountAttribute()
    {
        return $this->students()->count();
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByForm($query, $form)
    {
        return $query->where('form', $form);
    }

    public function scopeByStream($query, $stream)
    {
        return $query->where('stream', $stream);
    }
}