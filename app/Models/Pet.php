<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    // Nama tabel di database
    protected $table = 'pet';

    // Primary key tabel
    protected $primaryKey = 'idpet';

    // Kolom yang bisa diisi (mass assignable)
    protected $fillable = [
        'nama_pet',
        'idjenis_hewan',
        'idras_hewan',
        'idpemilik',
        'jenis_kelamin',
        'tanggal_lahir',
    ];

    // Jika tabel tidak memakai timestamps (created_at, updated_at)
    public $timestamps = false;

    /**
     * Relasi ke tabel JenisHewan
     * Setiap pet punya satu jenis hewan
     */
    public function jenisHewan()
    {
        return $this->belongsTo(JenisHewan::class, 'idjenis_hewan', 'idjenis_hewan');
    }

    /**
     * Relasi ke tabel RasHewan
     * Setiap pet punya satu ras hewan
     */
    public function rasHewan()
    {
        return $this->belongsTo(RasHewan::class, 'idras_hewan', 'idras_hewan');
    }

    /**
     * Relasi ke tabel Pemilik
     * Setiap pet dimiliki oleh satu pemilik
     */
    public function pemilik()
    {
        return $this->belongsTo(Pemilik::class, 'idpemilik', 'idpemilik');
    }
}
