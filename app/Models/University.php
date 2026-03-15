<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class University extends Model
{
    use HasFactory;

    protected $fillable = [
        'logo',
        'university_name',
        'start_of_registration',
        'registration_requirements',
        'seat_link',
        'tuition_fee_link',
        'required_certificates_link',
        'registration_link',
    ];
}
