<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Surat extends Model
{
    // 🔑 INI YANG PALING PENTING!
    protected $table = 'surat';

    // Jika primary key bukan 'id', tambahkan:
    // protected $primaryKey = 'id';

    // Jika pakai auto-increment bigint, pastikan:
    protected $keyType = 'int';
    public $incrementing = true;

    // Fillable fields
    protected $fillable = [
        'nomor_surat',
        'tanggal_surat',
        'perihal',
        'isi_ringkas',
        'jenis_naskah_id',
        'dari_user_id',
        'kepada_user_id',
        'kepada_eksternal',
        'alamat_tujuan',
        'lampiran_paths',
        'lampiran',
        'tembusan',
        'status',
        'klasifikasi_keamanan',
        'sifat_kecepatan',
        'nama_penandatangan',
        'jabatan_penandatangan',
        'pangkat_penandatangan',
        'nip_penandatangan',
        'media_surat',
        'ttd_elektronik_qr',
    ];

    // Casting untuk JSON (jika lampiran_paths dipakai sebagai array)
    protected $casts = [
        'lampiran_paths' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relasi
    public function jenisNaskah()
    {
        return $this->belongsTo(JenisNaskah::class, 'jenis_naskah_id');
    }

    public function dariUser()
    {
        return $this->belongsTo(\App\Models\User::class, 'dari_user_id');
    }

    public function kepadaUser()
    {
        return $this->belongsTo(\App\Models\User::class, 'kepada_user_id');
    }
}