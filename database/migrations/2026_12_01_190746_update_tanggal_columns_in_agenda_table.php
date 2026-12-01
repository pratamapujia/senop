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
        Schema::table('agenda', function (Blueprint $table) {
            //mengubah nama kolom tanggal menjadi tanggal_mulai tanpa menghapus data yang sudah ada
            $table->renameColumn('tanggal', 'tanggal_mulai');
        });

        Schema::table('agenda', function (Blueprint $table) {
            //menambahkan kolom tanggal_selesai
            $table->date('tanggal_selesai')->nullable()->after('tanggal_mulai');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('agenda', function (Blueprint $table) {
            //menghapus kolom tanggal_selesai
            $table->dropColumn('tanggal_selesai');
            //mengubah nama kolom tanggal_mulai menjadi tanggal
            $table->renameColumn('tanggal_mulai', 'tanggal');
        });
    }
};
