<?php

namespace App\Models;

use App\Enums\Gender;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // is_admin is missing here on purpose: no form can make an administrator.
    // حقل المدير غير موجود هنا عمدًا، فلا يستطيع أي نموذج أن يصنع مديرًا
    protected $fillable = ['name', 'surname', 'email', 'password', 'birth_date', 'nationality', 'gender'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'birth_date' => 'date',
        'gender' => Gender::class,
        'is_admin' => 'boolean',
    ];
}
