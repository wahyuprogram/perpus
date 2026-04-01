<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $guarded = ['id']; // Mengizinkan semua kolom diisi kecuali ID

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class);
    }
}