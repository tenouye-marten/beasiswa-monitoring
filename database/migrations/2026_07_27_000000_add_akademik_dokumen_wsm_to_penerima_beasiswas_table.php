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
        Schema::table('penerima_beasiswas', function (Blueprint $table) {
            // Data Akademik & Kehadiran
            $table->decimal('ipk', 3, 2)->nullable()->after('semester');
            $table->decimal('persentase_kehadiran', 5, 2)->nullable()->after('ipk');

            // Unggah 7 Dokumen Persyaratan
            $table->string('file_krs')->nullable()->after('persentase_kehadiran');
            $table->string('file_surat_aktif')->nullable()->after('file_krs');
            $table->string('file_ktp')->nullable()->after('file_surat_aktif');
            $table->string('file_ktm')->nullable()->after('file_ktp');
            $table->string('file_khs')->nullable()->after('file_ktm');
            $table->string('file_bukti_pembayaran')->nullable()->after('file_khs');
            $table->string('file_surat_pernyataan')->nullable()->after('file_bukti_pembayaran');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penerima_beasiswas', function (Blueprint $table) {
            $table->dropColumn([
                'ipk',
                'persentase_kehadiran',
                'file_krs',
                'file_surat_aktif',
                'file_ktp',
                'file_ktm',
                'file_khs',
                'file_bukti_pembayaran',
                'file_surat_pernyataan',
            ]);
        });
    }
};
