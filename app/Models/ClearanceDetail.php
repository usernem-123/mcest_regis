<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClearanceDetail extends Model
{
    protected $primaryKey = 'clearance_detail_id';

    protected $fillable = [
        'clearance_id',
        'office_id',
        'status',
        'clearance_date',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'clearance_date' => 'date',
        ];
    }

    public function clearance(): BelongsTo
    {
        return $this->belongsTo(
            Clearance::class,
            'clearance_id',
            'clearance_id'
        );
    }

    public function office(): BelongsTo
    {
        return $this->belongsTo(
            Office::class,
            'office_id',
            'office_id'
        );
    }
}
