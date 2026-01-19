<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Patient extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'profile_image',
        'name',
        'age',
        'email',
        'phone',
        'surgery_history',
        'illness_history',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    public function consultations()
    {
        return $this->hasMany(Consultation::class);
    }
}
