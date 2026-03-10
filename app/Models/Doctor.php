<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $fillable = [
        'name',
        'email',
        'mobile',
        'bm_dc_number',
        'degree',
        'training',
        'workplace',
        'designation',
        'trxid',
        'feedback',
        'image',
        'status'
    ];

    public function scopeActive($query)
    {
        return $query->where('status', '1');
    }


    public function specialties()
    {
        return $this->belongsToMany(Speciality::class, 'doctor_speciality', 'doctor_id', 'speciality_id');
    }

    public function hospitals()
    {
        return $this->belongsToMany(Hospital::class, 'doctor_hospital', 'doctor_id', 'hospital_id');
    }

    public function chambers()
    {
        return $this->hasMany(Chamber::class);
    }
}
