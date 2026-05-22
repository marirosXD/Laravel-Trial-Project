<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $fillable = ['room_name', 'room_type', 'is_available'];

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }
}