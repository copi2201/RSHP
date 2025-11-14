<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Nama tabel di database
     */
    protected $table = 'user';

    /**
     * Primary key dari tabel
     */
    protected $primaryKey = 'iduser';

    /**
     * Kolom yang bisa diisi (mass assignable)
     */
    protected $fillable = [
        'nama',
        'email',
        'password',
        'idrole',
    ];

    /**
     * Kolom yang disembunyikan saat serialisasi
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Kolom yang di-casting otomatis
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Relasi ke tabel Pemilik (1 User memiliki 1 data Pemilik)
     */
    public function pemilik()
    {
        return $this->hasOne(Pemilik::class, 'iduser', 'iduser');
    }

    /**
     * Relasi ke tabel Role (1 User memiliki 1 Role)
     */
    public function role()
    {
        return $this->belongsTo(Role::class, 'idrole', 'idrole');
    }
}
