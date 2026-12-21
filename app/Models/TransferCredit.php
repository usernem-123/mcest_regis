<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransferCredit extends Model
{
    protected $primaryKey = 'transfer_credit_id';

    protected $fillable = [
        'transfer_id',
        'equivalent_subject_id',
        'previous_subject',
        'credited_units',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'credited_units' => 'decimal:2',
        ];
    }

    public function transferCredential(): BelongsTo
    {
        return $this->belongsTo(
            TransferCredential::class,
            'transfer_id',
            'transfer_id'
        );
    }

    public function equivalentSubject(): BelongsTo
    {
        return $this->belongsTo(
            Subject::class,
            'equivalent_subject_id',
            'subject_id'
        );
    }
}
