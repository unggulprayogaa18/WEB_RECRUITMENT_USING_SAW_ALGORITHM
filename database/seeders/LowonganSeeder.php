<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Lowongan;
use App\Models\Hrd;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;

class LowonganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Nonaktifkan foreign key check untuk truncate
        Schema::disableForeignKeyConstraints();
        Lowongan::truncate();
        Schema::enableForeignKeyConstraints();

        $hrIds = Hrd::pluck('id_hr')->toArray();

        if (empty($hrIds)) {
            $this->command->info('Tidak ada data HR. Silakan jalankan HrdSeeder terlebih dahulu.');
            return;
        }

        $lowonganData = [
            [
                'nama_posisi' => 'Software Engineer (Backend)',
                'deskripsi_posisi' => 'Membangun dan memelihara layanan backend yang skalabel dan efisien menggunakan PHP Laravel.',
                'kualifikasi' => "Minimal S1 Teknik Informatika/Ilmu Komputer.\nPengalaman 3+ tahun dengan Laravel.\nMenguasai database MySQL/PostgreSQL.\nMemahami RESTful API dan Git.",
                'min_pendidikan_tingkat' => 'S1',
                'jurusan_relevan' => ['Teknik Informatika', 'Ilmu Komputer', 'Sistem Informasi'],
                'min_pengalaman_tahun' => 3,
                'keahlian_dibutuhkan' => ['PHP', 'Laravel', 'MySQL', 'REST API', 'Git'],
                'lokasi_kerja' => 'Bandung',
                'min_usia' => 25,
                'max_usia' => 35,
                'persyaratan_jenis_kelamin' => 'Tidak Ada',
                'rentang_gaji_min' => 7000000.00,
                'rentang_gaji_max' => 12000000.00,
            ],
            [
                'nama_posisi' => 'Frontend Developer (ReactJS)',
                'deskripsi_posisi' => 'Mengembangkan antarmuka pengguna yang interaktif dan responsif menggunakan ReactJS.',
                'kualifikasi' => "Minimal D3/S1 bidang terkait.\nPengalaman 2+ tahun dengan ReactJS.\nMenguasai HTML, CSS, JavaScript.\nFamiliar dengan Tailwind CSS adalah nilai tambah.",
                'min_pendidikan_tingkat' => 'D3',
                'jurusan_relevan' => ['Teknik Informatika', 'Ilmu Komputer', 'Desain Web'],
                'min_pengalaman_tahun' => 2,
                'keahlian_dibutuhkan' => ['ReactJS', 'HTML', 'CSS', 'JavaScript'],
                'lokasi_kerja' => 'Jakarta',
                'min_usia' => 22,
                'max_usia' => 30,
                'persyaratan_jenis_kelamin' => 'Tidak Ada',
                'rentang_gaji_min' => 6000000.00,
                'rentang_gaji_max' => 9000000.00,
            ],
            [
                'nama_posisi' => 'UI/UX Designer',
                'deskripsi_posisi' => 'Merancang pengalaman pengguna yang intuitif dan antarmuka yang menarik untuk produk digital.',
                'kualifikasi' => "Minimal D3 Desain Komunikasi Visual/bidang terkait.\nPengalaman 1+ tahun sebagai UI/UX Designer.\nMenguasai Figma/Sketch/Adobe XD.\nMemiliki portofolio yang kuat.",
                'min_pendidikan_tingkat' => 'D3',
                'jurusan_relevan' => ['Desain Komunikasi Visual', 'Desain Grafis', 'Multimedia'],
                'min_pengalaman_tahun' => 1,
                'keahlian_dibutuhkan' => ['Figma', 'Sketch', 'Adobe XD', 'UI/UX Design'],
                'lokasi_kerja' => 'Jakarta',
                'min_usia' => 20,
                'max_usia' => 28,
                'persyaratan_jenis_kelamin' => 'Tidak Ada',
                'rentang_gaji_min' => 5000000.00,
                'rentang_gaji_max' => 7500000.00,
            ],
            [
                'nama_posisi' => 'Digital Marketing Specialist',
                'deskripsi_posisi' => 'Merencanakan dan mengeksekusi kampanye pemasaran digital untuk meningkatkan brand awareness dan akuisisi pelanggan.',
                'kualifikasi' => "Minimal S1 Pemasaran/Komunikasi.\nPengalaman 2+ tahun di Digital Marketing.\nMenguasai SEO, SEM, Social Media Marketing.",
                'min_pendidikan_tingkat' => 'S1',
                'jurusan_relevan' => ['Pemasaran', 'Manajemen', 'Komunikasi'],
                'min_pengalaman_tahun' => 2,
                'keahlian_dibutuhkan' => ['SEO', 'SEM', 'Social Media Marketing', 'Google Ads'],
                'lokasi_kerja' => 'Remote', // Contoh lowongan remote
                'min_usia' => 24,
                'max_usia' => 32,
                'persyaratan_jenis_kelamin' => 'Tidak Ada',
                'rentang_gaji_min' => 6500000.00,
                'rentang_gaji_max' => 10000000.00,
            ],
            [
                'nama_posisi' => 'Customer Service (Wanita)', // Contoh lowongan dengan persyaratan gender
                'deskripsi_posisi' => 'Melayani pertanyaan dan keluhan pelanggan dengan baik dan profesional.',
                'kualifikasi' => "Minimal SMA/SMK.\nRamah dan komunikatif.\nMampu bekerja di bawah tekanan.",
                'min_pendidikan_tingkat' => 'SMA',
                'jurusan_relevan' => [], // Tidak ada jurusan spesifik
                'min_pengalaman_tahun' => 0,
                'keahlian_dibutuhkan' => ['Komunikasi', 'Pelayanan Pelanggan'],
                'lokasi_kerja' => 'Bandung',
                'min_usia' => 18,
                'max_usia' => 25,
                'persyaratan_jenis_kelamin' => 'Perempuan', // Contoh persyaratan jenis kelamin
                'rentang_gaji_min' => 3000000.00,
                'rentang_gaji_max' => 4500000.00,
            ],
        ];

        foreach ($lowonganData as $data) {
            $randomHrId = $hrIds[array_rand($hrIds)];
            $tanggalDibuka = Carbon::now()->subDays(rand(1, 30)); // Dibuka dalam 30 hari terakhir
            $tanggalDitutup = $tanggalDibuka->copy()->addDays(rand(15, 60)); // Ditutup 15-60 hari setelah dibuka

            // Jika tanggal ditutup sudah lewat dari hari ini, buat lowongan ditutup
            if ($tanggalDitutup->isPast()) {
                $tanggalDitutup = Carbon::now()->addDays(rand(1, 10)); // Pastikan aktif untuk testing SAW
            }

            $kuota = rand(5, 15);
            $jumlahPendaftaran = rand(0, $kuota); // Jumlah pendaftaran saat ini tidak melebihi kuota

            Lowongan::create([
                'id_hr' => $randomHrId,
                'nama_posisi' => $data['nama_posisi'],
                'deskripsi_posisi' => $data['deskripsi_posisi'],
                'tanggal_dibuka' => $tanggalDibuka,
                'tanggal_ditutup' => $tanggalDitutup,
                'kualifikasi' => $data['kualifikasi'],
                'min_pendidikan_tingkat' => $data['min_pendidikan_tingkat'],
                'jurusan_relevan' => $data['jurusan_relevan'],
                'min_pengalaman_tahun' => $data['min_pengalaman_tahun'],
                'keahlian_dibutuhkan' => $data['keahlian_dibutuhkan'],
                'lokasi_kerja' => $data['lokasi_kerja'],
                'min_usia' => $data['min_usia'],
                'max_usia' => $data['max_usia'],
                'persyaratan_jenis_kelamin' => $data['persyaratan_jenis_kelamin'],
                'rentang_gaji_min' => $data['rentang_gaji_min'],
                'rentang_gaji_max' => $data['rentang_gaji_max'],
                'kuotaPendaftaran' => $kuota,
                'jumlahPendaftaranSaatIni' => $jumlahPendaftaran,
            ]);
        }

        $this->command->info('Data lowongan berhasil ditambahkan!');
    }
}