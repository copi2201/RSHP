<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    // Nama tabel di database
    protected $table = 'role';

    // Primary key tabel
    protected $primaryKey = 'idrole';

    // Kolom yang bisa diisi (mass assignable)
    protected $fillable = [
        'nama_role',
        'keterangan',
    ];

    // Jika tabel tidak menggunakan created_at & updated_at
    public $timestamps = false;

    /**
     * Relasi ke tabel User
     * Satu role bisa dimiliki oleh banyak user
     */
    public function users()
    {
        return $this->hasMany(User::class, 'idrole', 'idrole');
    }
}
