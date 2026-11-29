<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Fitur F-07: Tracking Status Pengajuan (PBI-020 & PBI-021)
     */
    public function up(): void
    {
        Schema::table('pengajuan', function (Blueprint $table) {
            // PBI-020: Tanggapi revisi dan unggah berkas susulan
            if (!Schema::hasColumn('pengajuan', 'catatan_revisi_desa')) {
                $table->text('catatan_revisi_desa')->nullable()->after('catatan_tambahan');
            }
            if (!Schema::hasColumn('pengajuan', 'waktu_revisi_desa')) {
                $table->timestamp('waktu_revisi_desa')->nullable()->after('catatan_revisi_desa');
            }

            // PBI-021: Konfirmasi penerimaan bantuan air
            if (!Schema::hasColumn('pengajuan', 'konfirmasi_volume')) {
                $table->string('konfirmasi_volume', 25)->nullable()->after('waktu_revisi_desa'); // 'sesuai' | 'kurang'
            }
            if (!Schema::hasColumn('pengajuan', 'catatan_konfirmasi_desa')) {
                $table->text('catatan_konfirmasi_desa')->nullable()->after('konfirmasi_volume');
            }
            if (!Schema::hasColumn('pengajuan', 'waktu_konfirmasi_desa')) {
                $table->timestamp('waktu_konfirmasi_desa')->nullable()->after('catatan_konfirmasi_desa');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengajuan', function (Blueprint $table) {
            $columns = [
                'catatan_revisi_desa',
                'waktu_revisi_desa',
                'konfirmasi_volume',
                'catatan_konfirmasi_desa',
                'waktu_konfirmasi_desa',
            ];
            foreach ($columns as $column) {
                if (Schema::hasColumn('pengajuan', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
