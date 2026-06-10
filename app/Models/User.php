<?php

namespace App\Models;

// PENTING: Pastikan model User menggunakan HasApiTokens dari Sanctum!
// Buka file app/Models/User.php yang sudah ada, dan pastikan seperti ini:

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // ← TAMBAHKAN IMPORT INI

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable; // ← TAMBAHKAN HasApiTokens

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
