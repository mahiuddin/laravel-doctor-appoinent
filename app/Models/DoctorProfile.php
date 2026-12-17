<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DoctorProfile extends Model
{
    protected $fillable = [
        'user_id',
        'professional_title',
        'specialization',
        'qualifications',
        'years_of_experience',
        'bmdc_registration_number',
        'photo',
        'professional_bio',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function chambers(): HasMany
    {
        return $this->hasMany(Chamber::class);
    }
    public function appointmentSchedules(): HasMany
    {
        return $this->hasMany(AppointmentSchedule::class);
    }
}