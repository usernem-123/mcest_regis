<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentRequest extends Model
{
    protected $primaryKey = 'request_id';

    protected $fillable = [
        'student_id',
        'document_type_id',
        'request_date',
        'purpose',
        'status',
        'release_date',
    ];

    protected function casts(): array
    {
        return [
            'request_date' => 'date',
            'release_date' => 'date',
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

    public function documentType(): BelongsTo
    {
        return $this->belongsTo(
            DocumentType::class,
            'document_type_id',
            'document_type_id'
        );
    }
}
