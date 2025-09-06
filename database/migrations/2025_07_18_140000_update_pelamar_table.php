<?php
use Illuminate\Database\Migrations\Migration;

use Illuminate\Database\Schema\Blueprint;

use Illuminate\Support\Facades\Schema;



return new class extends Migration {

    public function up(): void
    {

        Schema::table('pelamar', function (Blueprint $table) {

            // Mengubah nama kolom atau menambahkan kolom baru untuk pendidikan agar lebih spesifik

            // $table->renameColumn('pendidikan_terakhir', 'pendidikan_terakhir_teks')->nullable()->change(); // Jika ingin menyimpan teks aslinya

            $table->string('pendidikan_tingkat')->nullable()->after('pendidikan_terakhir'); // Contoh: 'SMA', 'D3', 'S1', 'S2'

            $table->string('jurusan')->nullable()->after('pendidikan_tingkat'); // Contoh: 'Teknik Informatika', 'Manajemen', 'Akuntansi'

            $table->integer('tahun_pengalaman')->default(0)->after('jurusan'); // Jumlah tahun pengalaman

            $table->json('keahlian')->nullable()->after('tahun_pengalaman'); // Menyimpan array keahlian dalam format JSON

            $table->string('kota_domisili')->nullable()->after('alamat'); // Kota domisili pelamar

            $table->string('jenis_kelamin')->nullable()->after('tanggal_lahir'); // 'Laki-laki', 'Perempuan' (opsional)

            $table->decimal('gaji_diharapkan', 15, 2)->nullable()->after('keahlian'); // Gaji yang diharapkan (opsional)

            $table->string('nik', 16)->unique()->nullable()->after('id_users');

            $table->string('tempat_lahir')->nullable()->after('tanggal_lahir');

        });

    }



    public function down(): void
    {

        Schema::table('pelamar', function (Blueprint $table) {

            // Rollback penambahan kolom

            $table->dropColumn([

                'pendidikan_tingkat',

                'jurusan',

                'tahun_pengalaman',

                'keahlian',

                'kota_domisili',

                'jenis_kelamin',

                'gaji_diharapkan',

                'nik',
                
                'tempat_lahir'

            ]);

            // Jika ada rename kolom, perlu di-rename kembali atau drop

            // $table->renameColumn('pendidikan_terakhir_teks', 'pendidikan_terakhir')->nullable()->change();

        });

    }

};