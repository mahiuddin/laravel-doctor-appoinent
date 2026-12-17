<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ConsultationFee extends Model
{
    protected $fillable = [
        'fee_type',
        'amount',
        'currency',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function changeLogs(): HasMany
    {
        return $this->hasMany(FeeChangeLog::class);
    }
}