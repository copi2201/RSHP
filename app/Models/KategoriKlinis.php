<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriKlinis extends Model
{
     // Nama tabel di database
    protected $table = 'kategori_klinis';

    // Primary key tabel
    protected $primaryKey = 'idkategori_klinis';

    // Kolom yang bisa diisi (mass assignable)
    protected $fillable = [
        'nama_kategori_klinis',
    ];

    // Jika tabel tidak memiliki kolom created_at dan updated_at
    public $timestamps = false;

    /**
     * Relasi ke tabel kode_tindakan_terapi (jika ada hubungan)
     * 1 kategori klinis bisa punya banyak tindakan terapi
     */
    public function kodeTindakanTerapi()
    {
        return $this->hasMany(KodeTindakanTerapi::class, 'idkategori_klinis', 'idkategori_klinis');
    }
}
