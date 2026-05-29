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
        Schema::table('surat', function (Blueprint $table) {
            if (!Schema::hasColumn('surat', 'alamat_tujuan')) {
                $table->string('alamat_tujuan', 255)->nullable()->after('kepada_eksternal');
            }
            if (!Schema::hasColumn('surat', 'lampiran')) {
                $table->string('lampiran', 255)->nullable()->after('lampiran_paths');
            }
            if (!Schema::hasColumn('surat', 'tembusan')) {
                $table->text('tembusan')->nullable()->after('lampiran');
            }
            if (!Schema::hasColumn('surat', 'pangkat_penandatangan')) {
                $table->string('pangkat_penandatangan', 100)->nullable()->after('jabatan_penandatangan');
            }
            if (!Schema::hasColumn('surat', 'nip_penandatangan')) {
                $table->string('nip_penandatangan', 30)->nullable()->after('pangkat_penandatangan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('surat', function (Blueprint $table) {
            foreach (['alamat_tujuan', 'lampiran', 'tembusan', 'pangkat_penandatangan', 'nip_penandatangan'] as $col) {
                if (Schema::hasColumn('surat', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
