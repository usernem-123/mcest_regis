<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TransferCredential extends Model
{
    protected $primaryKey = 'transfer_id';

    protected $fillable = [
        'student_id',
        'previous_school',
        'previous_program',
        'status',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id', 'student_id');
    }

    public function transferCredits(): HasMany
    {
        return $this->hasMany(
            TransferCredit::class,
            'transfer_id',
            'transfer_id'
        );
    }
}
