<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AppointmentSlot extends Model
{
    protected $fillable = [
        'appointment_schedule_id',
        'serial_number',
        'start_time',
        'end_time',
        'status',
        'reserved_until',
    ];

    protected function casts(): array
    {
        return [
            'serial_number' => 'integer',
            'reserved_until' => 'datetime',
        ];
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(
            AppointmentSchedule::class,
            'appointment_schedule_id'
        );
    }
}