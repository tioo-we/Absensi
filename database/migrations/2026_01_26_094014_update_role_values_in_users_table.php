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
        // 1. Update enum DULU (tambah nilai baru)
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('mahasiswa', 'dosen', 'admin', 'siswa', 'pembimbing') DEFAULT 'mahasiswa'");
        
        // 2. BARU update data
        DB::table('users')->where('role', 'mahasiswa')->update(['role' => 'siswa']);
        DB::table('users')->where('role', 'dosen')->update(['role' => 'pembimbing']);
        
        // 3. Hapus nilai lama dari enum
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('siswa', 'pembimbing', 'admin') DEFAULT 'siswa'");
    }

    public function down(): void
    {
        // Rollback dengan urutan yang benar
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('mahasiswa', 'dosen', 'admin', 'siswa', 'pembimbing') DEFAULT 'mahasiswa'");
        DB::table('users')->where('role', 'siswa')->update(['role' => 'mahasiswa']);
        DB::table('users')->where('role', 'pembimbing')->update(['role' => 'dosen']);
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('mahasiswa', 'dosen', 'admin') DEFAULT 'mahasiswa'");
    }
};
