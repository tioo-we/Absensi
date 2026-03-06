<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        //  ADMIN
        User::create([
            'name' => 'Admin PKL',
            'email' => 'admin@pkl.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        //  PEMBIMBING 
        User::create([
            'name' => 'Pak Budi Pembimbing',
            'email' => 'pembimbing@pkl.com',
            'password' => Hash::make('password123'),
            'role' => 'pembimbing',
        ]);

        //  SISWA 
        User::create([
            'name' => 'Andi Siswa',
            'email' => 'siswa@pkl.com',
            'password' => Hash::make('password123'),
            'role' => 'siswa',
            'pembimbing_id' => 2, // assign ke pembimbing ID 2
        ]);
    }
}