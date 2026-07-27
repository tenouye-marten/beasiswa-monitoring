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
            $table->enum('rekomendasi_admin', ['Direkomendasikan', 'Tidak Direkomendasikan'])
                  ->nullable()
                  ->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penerima_beasiswas', function (Blueprint $table) {
            $table->dropColumn('rekomendasi_admin');
        });
    }
};
