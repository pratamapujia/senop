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
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->string('tahun_ajaran')->after('kontak')->nullable();
            $table->boolean('jadwal_aktif')->after('tahun_ajaran')->default(false);
            $table->dateTime('tanggal_buka')->after('jadwal_aktif')->nullable();
            $table->dateTime('tanggal_tutup')->after('tanggal_buka')->nullable();
            $table->text('keterangan')->after('tanggal_tutup')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pendaftaran', function (Blueprint $table) {
            $table->dropColumn([
                'tahun_ajaran',
                'jadwal_aktif',
                'tanggal_buka',
                'tanggal_tutup',
                'keterangan'
            ]);
        });
    }
};
