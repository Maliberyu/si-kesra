<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dusun extends Model
{
    protected $table = 'dusun'; // nama tabel kamu

    protected $fillable = [
        'nama_dusun',
        'jumlah_kk'
    ];

    // Kalau ID kamu bukan 'id' atau pakai bigint, sesuaikan
    // protected $primaryKey = 'id';
    // public $incrementing = true;
    // protected $keyType = 'bigint';
}