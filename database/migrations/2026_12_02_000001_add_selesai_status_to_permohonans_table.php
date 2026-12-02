<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan nilai status 'Selesai' pada tabel permohonans agar sinkron dengan F-07.
     */
    public function up(): void
    {
        Schema::table('permohonans', function (Blueprint $table) {
            $table->enum('status', ['Menunggu Verifikasi', 'Disetujui', 'Ditolak', 'Revisi', 'Selesai'])
                ->default('Menunggu Verifikasi')
                ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permohonans', function (Blueprint $table) {
            $table->enum('status', ['Menunggu Verifikasi', 'Disetujui', 'Ditolak', 'Revisi'])
                ->default('Menunggu Verifikasi')
                ->change();
        });
    }
};
