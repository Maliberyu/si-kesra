<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // ── 1. Lengkapi kolom profil_desa ──────────────────────────────────
        Schema::table('profil_desa', function (Blueprint $table) {
            if (!Schema::hasColumn('profil_desa', 'kecamatan'))
                $table->string('kecamatan', 100)->nullable()->after('alamat');
            if (!Schema::hasColumn('profil_desa', 'kabupaten'))
                $table->string('kabupaten', 100)->nullable()->after('kecamatan');
            if (!Schema::hasColumn('profil_desa', 'provinsi'))
                $table->string('provinsi', 100)->nullable()->after('kabupaten');
            if (!Schema::hasColumn('profil_desa', 'kode_pos'))
                $table->string('kode_pos', 10)->nullable()->after('provinsi');
            if (!Schema::hasColumn('profil_desa', 'telepon'))
                $table->string('telepon', 30)->nullable()->after('kode_pos');
            if (!Schema::hasColumn('profil_desa', 'email'))
                $table->string('email', 100)->nullable()->after('telepon');
            if (!Schema::hasColumn('profil_desa', 'website'))
                $table->string('website', 150)->nullable()->after('email');
            if (!Schema::hasColumn('profil_desa', 'logo_path'))
                $table->string('logo_path', 255)->nullable()->after('website');
            if (!Schema::hasColumn('profil_desa', 'nip_kepala_desa'))
                $table->string('nip_kepala_desa', 30)->nullable()->after('kepala_desa');
            if (!Schema::hasColumn('profil_desa', 'jabatan_kepala_desa'))
                $table->string('jabatan_kepala_desa', 100)->nullable()->after('nip_kepala_desa');
        });

        // Seed data awal profil_desa jika belum ada
        if (\DB::table('profil_desa')->count() === 0) {
            \DB::table('profil_desa')->insert([
                'nama_desa'           => 'Bangunrejo',
                'alamat'              => 'Jl. Raya Bangunrejo No. 1',
                'kecamatan'           => 'Lawang',
                'kabupaten'           => 'Malang',
                'provinsi'            => 'Jawa Timur',
                'kode_pos'            => '65215',
                'telepon'             => null,
                'email'               => null,
                'website'             => null,
                'logo_path'           => null,
                'kepala_desa'         => '',
                'nip_kepala_desa'     => null,
                'jabatan_kepala_desa' => 'Kepala Desa Bangunrejo',
                'visi'                => null,
                'misi'                => null,
                'created_at'          => now(),
                'updated_at'          => now(),
            ]);
        }

        // ── 2. Tambah kode + perluas ENUM kategori di jenis_naskah ─────────
        if (!Schema::hasColumn('jenis_naskah', 'kode')) {
            Schema::table('jenis_naskah', function (Blueprint $table) {
                $table->string('kode', 10)->nullable()->after('id');
            });
        }
        // Perluas ENUM kategori agar menampung semua kelompok Permendagri
        \DB::statement("ALTER TABLE jenis_naskah MODIFY kategori ENUM('arahan','penugasan','korespondensi','korespondensi_internal','korespondensi_eksternal','khusus') NOT NULL DEFAULT 'khusus'");

        // ── 3. Update existing jenis_naskah (pertahankan ID agar FK surat tidak rusak)
        $updates = [
            1 => ['kode'=>'STG', 'nama'=>'Surat Tugas',         'kategori'=>'penugasan',               'template_path'=>'surat.surat-tugas'],
            2 => ['kode'=>'SED', 'nama'=>'Surat Edaran',         'kategori'=>'khusus',                  'template_path'=>'surat.print'],
            3 => ['kode'=>'NTD', 'nama'=>'Nota Dinas',           'kategori'=>'korespondensi_internal',  'template_path'=>'surat.print'],
            4 => ['kode'=>'SDS', 'nama'=>'Surat Dinas',          'kategori'=>'korespondensi_eksternal', 'template_path'=>'surat.print'],
            5 => ['kode'=>'SKT', 'nama'=>'Surat Keterangan',     'kategori'=>'khusus',                  'template_path'=>'surat.surat-keterangan'],
            6 => ['kode'=>'SUD', 'nama'=>'Surat Undangan',       'kategori'=>'khusus',                  'template_path'=>'surat.print'],
            7 => ['kode'=>'LPR', 'nama'=>'Laporan',              'kategori'=>'khusus',                  'template_path'=>'surat.print'],
            8 => ['kode'=>'PNG', 'nama'=>'Pengumuman',           'kategori'=>'khusus',                  'template_path'=>'surat.print'],
        ];
        foreach ($updates as $id => $data) {
            \DB::table('jenis_naskah')->where('id', $id)->update($data);
        }

        // Insert jenis baru yang belum ada
        $newJenis = [
            ['kode'=>'PRD', 'nama'=>'Peraturan Desa',                       'kategori'=>'arahan',                 'template_path'=>'surat.print'],
            ['kode'=>'KKD', 'nama'=>'Keputusan Kepala Desa',                'kategori'=>'arahan',                 'template_path'=>'surat.print'],
            ['kode'=>'SPT', 'nama'=>'Surat Perintah',                       'kategori'=>'penugasan',              'template_path'=>'surat.print'],
            ['kode'=>'SPD', 'nama'=>'Surat Perjalanan Dinas',               'kategori'=>'penugasan',              'template_path'=>'surat.print'],
            ['kode'=>'MMO', 'nama'=>'Memo',                                 'kategori'=>'korespondensi_internal', 'template_path'=>'surat.print'],
            ['kode'=>'DSP', 'nama'=>'Disposisi',                            'kategori'=>'korespondensi_internal', 'template_path'=>'surat.print'],
            ['kode'=>'INS', 'nama'=>'Instruksi',                            'kategori'=>'khusus',                 'template_path'=>'surat.print'],
            ['kode'=>'SKU', 'nama'=>'Surat Kuasa',                          'kategori'=>'khusus',                 'template_path'=>'surat.print'],
            ['kode'=>'BAC', 'nama'=>'Berita Acara',                         'kategori'=>'khusus',                 'template_path'=>'surat.print'],
            ['kode'=>'SPN', 'nama'=>'Surat Pengantar',                      'kategori'=>'khusus',                 'template_path'=>'surat.print'],
            ['kode'=>'TLS', 'nama'=>'Telaahan Staf',                        'kategori'=>'khusus',                 'template_path'=>'surat.print'],
            ['kode'=>'NTL', 'nama'=>'Notula',                               'kategori'=>'khusus',                 'template_path'=>'surat.print'],
            ['kode'=>'SPM', 'nama'=>'Surat Pernyataan Melaksanakan Tugas',  'kategori'=>'khusus',                 'template_path'=>'surat.print'],
            ['kode'=>'SGP', 'nama'=>'Surat Panggilan',                      'kategori'=>'khusus',                 'template_path'=>'surat.print'],
            ['kode'=>'SIZ', 'nama'=>'Surat Izin',                           'kategori'=>'khusus',                 'template_path'=>'surat.print'],
            ['kode'=>'RKM', 'nama'=>'Rekomendasi',                          'kategori'=>'khusus',                 'template_path'=>'surat.print'],
        ];
        foreach ($newJenis as $j) {
            if (!\DB::table('jenis_naskah')->where('kode', $j['kode'])->exists()) {
                \DB::table('jenis_naskah')->insert($j);
            }
        }
    }

    public function down(): void
    {
        Schema::table('profil_desa', function (Blueprint $table) {
            $cols = ['kecamatan','kabupaten','provinsi','kode_pos','telepon','email','website',
                     'logo_path','nip_kepala_desa','jabatan_kepala_desa'];
            foreach ($cols as $c)
                if (Schema::hasColumn('profil_desa', $c)) $table->dropColumn($c);
        });
        if (Schema::hasColumn('jenis_naskah', 'kode'))
            Schema::table('jenis_naskah', fn($t) => $t->dropColumn('kode'));
    }
};
