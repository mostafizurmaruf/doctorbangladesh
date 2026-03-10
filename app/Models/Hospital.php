<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Division;

class Hospital extends Model
{
    protected $fillable = [
        'name',
        'division_id',
        'address',
        'mobile'
    ];

    public function division(){
        return $this->belongsTo(Division::class);
    }

    public function doctors(){
        return $this->belongsToMany(Doctor::class);
    }
}
