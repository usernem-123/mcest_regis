<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GraduationApplication extends Model
{
    protected $primaryKey = 'graduation_application_id';

    protected $fillable = [
        'student_id',
        'program_id',
        'semester_id',
        'application_date',
        'evaluation_status',
        'clearance_status',
        'graduation_status',
    ];

    protected function casts(): array
    {
        return [
            'application_date' => 'date',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(
            Student::class,
            'student_id',
            'student_id'
        );
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(
            Program::class,
            'program_id',
            'program_id'
        );
    }

    public function semester(): BelongsTo
    {
        return $this->belongsTo(
            Semester::class,
            'semester_id',
            'semester_id'
        );
    }
}
