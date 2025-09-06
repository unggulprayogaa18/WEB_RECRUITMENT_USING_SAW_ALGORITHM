<?php

// database/seeders/UserSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema; // Import Schema

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Nonaktifkan foreign key check untuk truncate
        Schema::disableForeignKeyConstraints();
        User::truncate();
        // Aktifkan kembali foreign key check
        Schema::enableForeignKeyConstraints();

        // Buat 3 user dengan peran yang berbeda
        User::create([
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'), // Ganti dengan password yang aman
            'role' => 'admin',
        ]);

        User::create([
            'username' => 'hrd_user',
            'email' => 'hrd@example.com',
            'password' => Hash::make('password'),
            'role' => 'hr',
        ]);

        User::create([
            'username' => 'pelamar_user',
            'email' => 'pelamar@example.com',
            'password' => Hash::make('password'),
            'role' => 'pelamar',
        ]);
    }
}