<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Clearance extends Model
{
    protected $primaryKey = 'clearance_id';

    protected $fillable = [
        'student_id',
        'semester_id',
        'clearance_type',
        'overall_status',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(
            Student::class,
            'student_id',
            'student_id'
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

    public function clearanceDetails(): HasMany
    {
        return $this->hasMany(
            ClearanceDetail::class,
            'clearance_id',
            'clearance_id'
        );
    }
}
