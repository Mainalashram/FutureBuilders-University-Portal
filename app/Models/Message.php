<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// A message from the contact form of the home page.
// رسالة من نموذج التواصل في الصفحة الرئيسية
class Message extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'subject', 'body'];

    protected $casts = ['read_at' => 'datetime'];

    public function scopeUnread(Builder $query): void
    {
        $query->whereNull('read_at');
    }
}
