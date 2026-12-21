<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CurriculumSubject extends Model
{
    protected $primaryKey = 'curriculum_subject_id';

    protected $fillable = [
        'curriculum_id',
        'subject_id',
        'year_level',
        'semester_no',
        'subject_type',
        'is_required',
    ];

    protected function casts(): array
    {
        return [
            'year_level' => 'integer',
            'semester_no' => 'integer',
            'is_required' => 'boolean',
        ];
    }

    public function curriculum(): BelongsTo
    {
        return $this->belongsTo(Curriculum::class, 'curriculum_id', 'curriculum_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class, 'subject_id', 'subject_id');
    }
}