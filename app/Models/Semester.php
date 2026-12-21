<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Semester extends Model
{
    protected $primaryKey = 'semester_id';

    protected $fillable = [
        'academic_year_id',
        'semester_name',
        'term_code',
        'start_date',
        'end_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id', 'academic_year_id');
    }

    public function academicRecords(): HasMany
    {
        return $this->hasMany(AcademicRecord::class, 'semester_id', 'semester_id');
    }

    public function clearances(): HasMany
    {
        return $this->hasMany(Clearance::class, 'semester_id', 'semester_id');
    }

    public function graduationApplications(): HasMany
    {
        return $this->hasMany(GraduationApplication::class, 'semester_id', 'semester_id');
    }
}