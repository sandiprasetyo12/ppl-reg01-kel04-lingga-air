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
        Schema::create('penugasan_distribusi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_penugasan', 30)->unique();
            $table->foreignId('permohonan_id')->constrained('permohonans')->cascadeOnDelete();
            $table->foreignId('penyalur_id')->constrained('penyalurs')->cascadeOnDelete();
            $table->foreignId('ditugaskan_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->date('tanggal_distribusi');
            $table->string('jam_distribusi', 10);
            $table->unsignedInteger('volume_air_liter');
            $table->enum('status', ['Dijadwalkan', 'Dalam Perjalanan', 'Tiba di Lokasi', 'Selesai'])
                ->default('Dijadwalkan');
            $table->text('catatan_admin')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penugasan_distribusi');
    }
};
