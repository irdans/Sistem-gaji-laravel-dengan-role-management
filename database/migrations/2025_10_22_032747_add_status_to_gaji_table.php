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
            // Tambah kolom status setelah total_pendapatan
            // Default: belum_diserahkan (gaji baru dibuat)
            $table->enum('status', ['belum_diserahkan', 'sudah_diserahkan'])
                  ->default('belum_diserahkan')
                  ->after('total_pendapatan');
            
            // Tambah kolom tanggal diserahkan (nullable)
            $table->timestamp('diserahkan_at')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gaji', function (Blueprint $table) {
            $table->dropColumn(['status', 'diserahkan_at']);
        });
    }
};