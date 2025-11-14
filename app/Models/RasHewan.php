<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RasHewan extends Model
{
    // Nama tabel di database
    protected $table = 'ras_hewan';

    // Primary key tabel
    protected $primaryKey = 'idras_hewan';

    // Kolom yang bisa diisi (mass assignable)
    protected $fillable = [
        'nama_ras',
        'idjenis_hewan',
    ];

    // Jika tabel tidak memakai created_at dan updated_at
    public $timestamps = false;

    /**
     * Relasi ke tabel JenisHewan
     * Setiap ras hewan termasuk dalam satu jenis hewan
     */
    public function jenisHewan()
    {
        return $this->belongsTo(JenisHewan::class, 'idjenis_hewan', 'idjenis_hewan');
    }

    /**
     * Relasi ke tabel Pet
     * Satu ras hewan bisa dimiliki oleh banyak pet
     */
    public function pet()
    {
        return $this->hasMany(Pet::class, 'idras_hewan', 'idras_hewan');
    }
}
