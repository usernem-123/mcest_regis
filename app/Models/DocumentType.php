<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DocumentType extends Model
{
    protected $primaryKey = 'document_type_id';

    protected $fillable = [
        'document_name',
        'processing_fee',
    ];

    protected function casts(): array
    {
        return [
            'processing_fee' => 'decimal:2',
        ];
    }

    public function documentRequests(): HasMany
    {
        return $this->hasMany(
            DocumentRequest::class,
            'document_type_id',
            'document_type_id'
        );
    }
}
