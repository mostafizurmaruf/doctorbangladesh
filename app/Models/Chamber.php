<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chamber extends Model
{
    protected $fillable = [
        'doctor_id',
        'name',
        'address',
        'visiting_hour',
        'appointment_number'
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}
