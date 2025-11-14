<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pemilik extends Model
{
    protected $table = 'pemilik';
    protected $primaryKey = 'idpemilik';
    public $fillable = ['no_wa','alamat',];

    public function user()
    {
        return $this->belongsTo(user::class, 'iduser', 'iduser');
    }
}
