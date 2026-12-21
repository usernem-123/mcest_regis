<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model
{
    protected $primaryKey = 'subject_id';

    protected $fillable = [
        'subject_code',
        'subject_name',
        'lecture_units',
        'lab_units',
        'total_units',
    ];

    protected function casts(): array
    {
        return [
            'lecture_units' => 'decimal:2',
            'lab_units' => 'decimal:2',
            'total_units' => 'decimal:2',
        ];
    }

    public function curriculumSubjects(): HasMany
    {
        return $this->hasMany(CurriculumSubject::class, 'subject_id', 'subject_id');
    }

    public function academicRecords(): HasMany
    {
        return $this->hasMany(AcademicRecord::class, 'subject_id', 'subject_id');
    }

    public function transferCredits(): HasMany
    {
        return $this->hasMany(TransferCredit::class, 'equivalent_subject_id', 'subject_id');
    }

    public function prerequisites(): HasMany
    {
        return $this->hasMany(SubjectPrerequisite::class, 'subject_id', 'subject_id');
    }

    public function requiredFor(): HasMany
    {
        return $this->hasMany(SubjectPrerequisite::class, 'prerequisite_subject_id', 'subject_id');
    }
}