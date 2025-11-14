<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    
    protected $table = 'kategori';
    protected $primaryKey = 'idkategori';
    protected $fillable = ['nama_kategori',];

    // Jika tabel tidak memiliki timestamps (created_at, updated_at)
    public $timestamps = false;

    /**
     * Relasi ke tabel kode_tindakan_terapi
     * (1 kategori memiliki banyak kode tindakan terapi)
     */
    public function kodeTindakanTerapi()
    {
        return $this->hasMany(KodeTindakanTerapi::class, 'idkategori', 'idkategori');
    }
}
