<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feedback_penyaluran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penugasan_distribusi_id')
                ->unique()
                ->constrained('penugasan_distribusi')
                ->cascadeOnDelete();
            $table->foreignId('pemohon_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedTinyInteger('rating_kualitas_air');
            $table->unsignedTinyInteger('rating_ketepatan_waktu');
            $table->string('ulasan', 500)->nullable();
            $table->text('tanggapan_admin')->nullable();
            $table->foreignId('ditanggapi_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('waktu_tanggapan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feedback_penyaluran');
    }
};
