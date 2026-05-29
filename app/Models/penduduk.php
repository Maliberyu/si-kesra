<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penduduk extends Model
{
    protected $table = 'penduduk';
    protected $primaryKey = 'id_penduduk'; // penting!
    public $incrementing = true;
    protected $keyType = 'int';

    // Tidak perlu relasi apa-apa lagi
    // Hapus semua function alamat(), pendidikan(), dll
}                                           