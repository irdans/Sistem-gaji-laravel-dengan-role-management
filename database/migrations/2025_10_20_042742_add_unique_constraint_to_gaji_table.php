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
        Schema::table('gaji', function (Blueprint $table) {
            // Agar tidak bisa input gaji dengan karyawan dan periode yang sama 2x
            // Point 11 dari requirement
            $table->unique(['id_karyawan', 'periode'], 'unique_karyawan_periode');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gaji', function (Blueprint $table) {
            $table->dropUnique('unique_karyawan_periode');
        });
    }
};