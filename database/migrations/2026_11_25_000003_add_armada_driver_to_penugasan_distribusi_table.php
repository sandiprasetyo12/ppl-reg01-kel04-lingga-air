<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penugasan_distribusi', function (Blueprint $table) {
            $table->string('armada_nopol', 20)->nullable()->after('jam_distribusi');
            $table->string('nama_driver', 100)->nullable()->after('armada_nopol');
        });
    }

    public function down(): void
    {
        Schema::table('penugasan_distribusi', function (Blueprint $table) {
            $table->dropColumn(['armada_nopol', 'nama_driver']);
        });
    }
};
