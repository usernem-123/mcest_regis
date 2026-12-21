<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $primaryKey = 'student_id';

    protected $fillable = [
        'program_id',
        'student_number',
        'first_name',
        'middle_name',
        'last_name',
        'birth_date',
        'sex',
        'email',
        'contact_number',
        'address',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
        ];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class, 'program_id', 'program_id');
    }

    public function admissions(): HasMany
    {
        return $this->hasMany(Admission::class, 'student_id', 'student_id');
    }

    public function academicRecords(): HasMany
    {
        return $this->hasMany(AcademicRecord::class, 'student_id', 'student_id');
    }

    public function transferCredentials(): HasMany
    {
        return $this->hasMany(TransferCredential::class, 'student_id', 'student_id');
    }

    public function documentRequests(): HasMany
    {
        return $this->hasMany(DocumentRequest::class, 'student_id', 'student_id');
    }

    public function clearances(): HasMany
    {
        return $this->hasMany(Clearance::class, 'student_id', 'student_id');
    }

    public function graduationApplications(): HasMany
    {
        return $this->hasMany(GraduationApplication::class, 'student_id', 'student_id');
    }
}
