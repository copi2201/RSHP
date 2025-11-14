<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KodeTindakanTerapi extends Model
{
    // Nama tabel di database
    protected $table = 'kode_tindakan_terapi';

    // Primary key tabel
    protected $primaryKey = 'idkode_tindakan_terapi';

    // Kolom yang bisa diisi (mass assignable)
    protected $fillable = [
        'kode',
        'nama_tindakan',
        'harga',
        'idkategori_klinis',
    ];

    // Kalau tabel tidak pakai kolom created_at & updated_at
    public $timestamps = false;

    /**
     * Relasi ke KategoriKlinis (many to one)
     * Banyak tindakan terapi termasuk ke satu kategori klinis
     */
    public function kategoriKlinis()
    {
        return $this->belongsTo(KategoriKlinis::class, 'idkategori_klinis', 'idkategori_klinis');
    }
}
