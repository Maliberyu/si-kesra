<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisNaskah extends Model
{
    // 🔑 WAJIB: sesuaikan nama tabel
    protected $table = 'jenis_naskah';

    // Primary key (jika bukan 'id', sesuaikan)
    protected $primaryKey = 'id';

    // Auto-increment
    public $incrementing = true;
    protected $keyType = 'int';

    // Fillable fields
    protected $fillable = [
        'kategori',
        'nama',
        'template_path'
    ];

    // Relasi (opsional tapi bagus)
    public function surat()
    {
        return $this->hasMany(\App\Models\Surat::class, 'jenis_naskah_id');
    }
}