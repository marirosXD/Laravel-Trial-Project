<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Doctor extends Model
{
    protected $fillable = [
        'name', 'specialization', 'regular_checkup_fee',
        'specialized_consultation_fee', 'clinic_schedule', 'status'
    ];

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function getConsultationFee(string $type): float
    {
        return $type === 'Regular Checkup' 
            ? $this->regular_checkup_fee 
            : $this->specialized_consultation_fee;
    }
}