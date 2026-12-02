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
        Schema::create('bukti_penyaluran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penugasan_distribusi_id')->constrained('penugasan_distribusi')->cascadeOnDelete();
            $table->string('path_foto');
            $table->string('nama_file')->nullable();
            $table->string('mime_type', 50)->nullable();
            $table->unsignedInteger('ukuran_file')->nullable();
            $table->text('catatan_kendala')->nullable();
            $table->timestamp('waktu_unggah');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bukti_penyaluran');
    }
};
