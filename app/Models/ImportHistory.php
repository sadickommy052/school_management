<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImportHistory extends Model
{
    protected $table = 'import_history';

    protected $fillable = [
        'class_id',
        'subject_id',
        'term_id',
        'academic_year_id',
        'user_id',
        'file_name',
        'file_path',
        'total_records',
        'created_records',
        'updated_records',
        'skipped_records',
        'errors',
        'status'
    ];

    protected $casts = [
        'total_records' => 'integer',
        'created_records' => 'integer',
        'updated_records' => 'integer',
        'skipped_records' => 'integer',
        'errors' => 'array',
    ];

    public function class()
    {
        return $this->belongsTo(ClassModel::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function term()
    {
        return $this->belongsTo(Term::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
