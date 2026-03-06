<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            // Tambah kolom kegiatan kalau belum ada
            if (!Schema::hasColumn('attendances', 'kegiatan')) {
                $table->text('kegiatan')->nullable()->after('status');
            }
            
            // Tambah kolom pesan
            if (!Schema::hasColumn('attendances', 'pesan')) {
                $table->text('pesan')->nullable()->after('kegiatan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn(['kegiatan', 'pesan']);
        });
    }
};