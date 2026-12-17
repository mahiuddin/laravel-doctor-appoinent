<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Chamber extends Model
{
    protected $fillable = [
        'doctor_profile_id',
        'name',
        'address',
        'google_maps_url',
        'contact_number',
        'visiting_instructions',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function doctorProfile(): BelongsTo
    {
        return $this->belongsTo(DoctorProfile::class);
    }

    public function appointmentSchedules(): HasMany
    {
        return $this->hasMany(AppointmentSchedule::class);
    }
}