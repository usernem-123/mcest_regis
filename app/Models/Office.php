<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Office extends Model
{
    protected $primaryKey = 'office_id';

    protected $fillable = [
        'office_name',
    ];

    public function clearanceDetails(): HasMany
    {
        return $this->hasMany(
            ClearanceDetail::class,
            'office_id',
            'office_id'
        );
    }
}
