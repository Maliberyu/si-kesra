<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── 1. bansos_penduduk: tambah nominal & jenis_barang ──
        Schema::table('bansos_penduduk', function (Blueprint $table) {
            if (!Schema::hasColumn('bansos_penduduk', 'nominal')) {
                $table->bigInteger('nominal')->unsigned()->nullable()->after('tahun_bansos');
            }
            if (!Schema::hasColumn('bansos_penduduk', 'jenis_barang')) {
                $table->string('jenis_barang', 200)->nullable()->after('nominal');
            }
        });

        // ── 2. anak_posyandu: tambah imunisasi, vitamin_a, sdidtk ──
        Schema::table('anak_posyandu', function (Blueprint $table) {
            if (!Schema::hasColumn('anak_posyandu', 'imunisasi')) {
                $table->string('imunisasi', 100)->nullable()->after('status_gizi');
            }
            if (!Schema::hasColumn('anak_posyandu', 'vitamin_a')) {
                $table->string('vitamin_a', 100)->nullable()->after('imunisasi');
            }
            if (!Schema::hasColumn('anak_posyandu', 'sdidtk')) {
                $table->string('sdidtk', 50)->nullable()->after('vitamin_a');
            }
        });

        // ── 3. serapan_mbg: tambah kolom pencairan ──
        Schema::table('serapan_mbg', function (Blueprint $table) {
            if (!Schema::hasColumn('serapan_mbg', 'tanggal_pencairan')) {
                $table->date('tanggal_pencairan')->nullable()->after('realisasi');
            }
            if (!Schema::hasColumn('serapan_mbg', 'jumlah_dicairkan')) {
                $table->bigInteger('jumlah_dicairkan')->unsigned()->nullable()->after('tanggal_pencairan');
            }
            if (!Schema::hasColumn('serapan_mbg', 'no_referensi')) {
                $table->string('no_referensi', 100)->nullable()->after('jumlah_dicairkan');
            }
            if (!Schema::hasColumn('serapan_mbg', 'periode_pencairan')) {
                $table->string('periode_pencairan', 100)->nullable()->after('no_referensi');
            }
            if (!Schema::hasColumn('serapan_mbg', 'keterangan_pencairan')) {
                $table->text('keterangan_pencairan')->nullable()->after('periode_pencairan');
            }
        });

        // ── 4. surat: tambah kolom Permendagri ──
        Schema::table('surat', function (Blueprint $table) {
            if (!Schema::hasColumn('surat', 'sifat_kecepatan')) {
                $table->string('sifat_kecepatan', 30)->default('biasa')->after('klasifikasi_keamanan');
            }
            if (!Schema::hasColumn('surat', 'nama_penandatangan')) {
                $table->string('nama_penandatangan', 150)->nullable()->after('sifat_kecepatan');
            }
            if (!Schema::hasColumn('surat', 'jabatan_penandatangan')) {
                $table->string('jabatan_penandatangan', 150)->nullable()->after('nama_penandatangan');
            }
        });

        // ── 5. koperasi_profil ──
        if (!Schema::hasTable('koperasi_profil')) {
            Schema::create('koperasi_profil', function (Blueprint $table) {
                $table->id();
                $table->string('nama_koperasi', 200);
                $table->string('jenis_koperasi', 100)->nullable();
                $table->year('tahun_berdiri')->nullable();
                $table->string('nama_ketua', 150)->nullable();
                $table->string('no_badan_hukum', 100)->nullable();
                $table->date('tanggal_rat')->nullable();
                $table->string('alamat', 300)->nullable();
                $table->text('bidang_usaha')->nullable();
                $table->timestamps();
            });
        }

        // ── 6. koperasi_anggota ──
        if (!Schema::hasTable('koperasi_anggota')) {
            Schema::create('koperasi_anggota', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('id_penduduk')->nullable();
                $table->string('nama_anggota', 150)->nullable();
                $table->bigInteger('simpanan_pokok')->unsigned()->default(0);
                $table->bigInteger('simpanan_wajib')->unsigned()->default(0);
                $table->date('tanggal_bergabung')->nullable();
                $table->enum('status_anggota', ['aktif','nonaktif'])->default('aktif');
                $table->timestamps();
            });
        }

        // ── 7. koperasi_pinjaman ──
        if (!Schema::hasTable('koperasi_pinjaman')) {
            Schema::create('koperasi_pinjaman', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('id_anggota')->nullable();
                $table->string('nama_peminjam', 150)->nullable();
                $table->bigInteger('jumlah_pinjaman')->unsigned()->default(0);
                $table->integer('tenor_bulan')->default(12);
                $table->decimal('bunga_persen', 5, 2)->default(12.00);
                $table->date('tanggal_pinjam')->nullable();
                $table->string('tujuan', 300)->nullable();
                $table->enum('status', ['aktif','berjalan','lunas','macet'])->default('aktif');
                $table->timestamps();
            });
        }

        // ── 8. bumdes_unit ──
        if (!Schema::hasTable('bumdes_unit')) {
            Schema::create('bumdes_unit', function (Blueprint $table) {
                $table->id();
                $table->string('nama_unit', 200);
                $table->string('jenis_usaha', 100)->nullable();
                $table->bigInteger('modal')->unsigned()->default(0);
                $table->bigInteger('omset_tahunan')->unsigned()->default(0);
                $table->bigInteger('laba_rugi')->nullable();
                $table->text('deskripsi')->nullable();
                $table->enum('status_usaha', ['aktif','nonaktif'])->default('aktif');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('bumdes_unit');
        Schema::dropIfExists('koperasi_pinjaman');
        Schema::dropIfExists('koperasi_anggota');
        Schema::dropIfExists('koperasi_profil');
    }
};
