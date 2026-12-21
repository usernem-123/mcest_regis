<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubjectPrerequisite extends Model
{
    protected $primaryKey = 'prerequisite_id';

    protected $fillable = [
        'subject_id',
        'prerequisite_subject_id',
        'minimum_grade',
    ];

    protected function casts(): array
    {
        return [
            'minimum_grade' => 'decimal:2',
        ];
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class, 'subject_id', 'subject_id');
    }

    public function prerequisiteSubject(): BelongsTo
    {
        return $this->belongsTo(Subject::class, 'prerequisite_subject_id', 'subject_id');
    }
}