<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeeChangeLog extends Model
{
    protected $fillable = [
        'consultation_fee_id',
        'previous_amount',
        'new_amount',
        'changed_by',
    ];

    protected function casts(): array
    {
        return [
            'previous_amount' => 'integer',
            'new_amount' => 'integer',
        ];
    }

    public function consultationFee(): BelongsTo
    {
        return $this->belongsTo(ConsultationFee::class);
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}