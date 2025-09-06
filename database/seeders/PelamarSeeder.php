<?php

// database/seeders/PelamarSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Pelamar;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon; // Import Carbon untuk manipulasi tanggal

class PelamarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Nonaktifkan foreign key check untuk truncate
        Schema::disableForeignKeyConstraints();
        Pelamar::truncate(); // Menghapus semua data lama
        // Aktifkan kembali foreign key check
        Schema::enableForeignKeyConstraints();

        // Cari user dengan peran 'pelamar'
        $pelamarUser = User::where('role', 'pelamar')->first();

        // Jika user pelamar ditemukan, buat profil untuknya
        if ($pelamarUser) {
            Pelamar::create([
                'id_users' => $pelamarUser->id_users,
                'nik' => '3204011234567890', // Contoh NIK 16 digit
                'nama_lengkap' => 'Ahmad Budi Raharjo',
                'tanggal_lahir' => '1995-05-10', // Contoh tanggal lahir (usia sekitar 30 tahun)
                'tempat_lahir' => 'Bandung',
                'jenis_kelamin' => 'Laki-laki',
                'nomor_tlp' => '081234567890',
                'alamat' => 'Jl. Anggrek No. 10, RT01/RW02, Sukajadi, Bandung',
                'kota_domisili' => 'Bandung',
                'agama' => 'Islam',
                'pendidikan_terakhir' => 'S1 Teknik Informatika Universitas ABCD', // Teks bebas
                'pendidikan_tingkat' => 'S1', // Terstruktur: S1
                'jurusan' => 'Teknik Informatika',
                'tahun_pengalaman' => 3, // 3 tahun pengalaman
                'keahlian' => ['PHP', 'Laravel', 'MySQL', 'API Development', 'Git'], // Array keahlian
                'gaji_diharapkan' => 8000000.00, // 8 juta
            ]);

            // Tambahkan contoh pelamar lain dengan data berbeda
            $pelamarUser2 = User::where('username', 'hrd_perusahaanA')->first(); // Misal pakai user HRD untuk jadi pelamar juga
            if($pelamarUser2){
                Pelamar::create([
                    'id_users' => $pelamarUser2->id_users,
                    'nik' => '3204020987654321',
                    'nama_lengkap' => 'Siti Fatimah Dewi',
                    'tanggal_lahir' => '1998-11-20', // Usia sekitar 27 tahun
                    'tempat_lahir' => 'Jakarta',
                    'jenis_kelamin' => 'Perempuan',
                    'nomor_tlp' => '081298765432',
                    'alamat' => 'Jl. Kamboja No. 5, RT03/RW01, Kebayoran Baru, Jakarta Selatan',
                    'kota_domisili' => 'Jakarta',
                    'agama' => 'Islam',
                    'pendidikan_terakhir' => 'D3 Desain Komunikasi Visual',
                    'pendidikan_tingkat' => 'D3',
                    'jurusan' => 'Desain Komunikasi Visual',
                    'tahun_pengalaman' => 1,
                    'keahlian' => ['Photoshop', 'Illustrator', 'Figma', 'UI/UX Design'],
                    'gaji_diharapkan' => 5500000.00,
                ]);
            }
        }
    }
}