<?php

// database/seeders/HrdSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Hrd;
use Illuminate\Support\Facades\Schema; // Import Schema

class HrdSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cari user dengan peran 'hr'
        $hrUser = User::where('role', 'hr')->first();

        // Jika user HR ditemukan, buat profil HR untuknya
        if ($hrUser) {
            // Nonaktifkan foreign key check untuk truncate
            Schema::disableForeignKeyConstraints();
            Hrd::truncate();
            // Aktifkan kembali foreign key check
            Schema::enableForeignKeyConstraints();

            Hrd::create([
                'id_users' => $hrUser->id_users,
                'nama_hr' => 'Bapak HRD Utama',
                'nomer_tlphr' => '081234567890',
            ]);
        }
    }
}