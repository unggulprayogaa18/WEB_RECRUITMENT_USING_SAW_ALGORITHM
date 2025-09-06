<?php
use Illuminate\Database\Migrations\Migration;

use Illuminate\Database\Schema\Blueprint;

use Illuminate\Support\Facades\Schema;



return new class extends Migration {

    public function up(): void
    {

        Schema::table('lowongan', function (Blueprint $table) {

            // Mengubah nama kolom 'kualifikasi' menjadi 'kualifikasi_deskripsi'

            // jika Anda ingin mempertahankan teks bebasnya, lalu tambahkan kolom terstruktur.

            // $table->renameColumn('kualifikasi', 'kualifikasi_deskripsi')->nullable()->change();



            $table->string('min_pendidikan_tingkat')->nullable()->after('kualifikasi'); // Contoh: 'S1', 'D3', 'SMA'

            $table->json('jurusan_relevan')->nullable()->after('min_pendidikan_tingkat'); // Array JSON jurusan yang relevan

            $table->integer('min_pengalaman_tahun')->default(0)->after('jurusan_relevan'); // Minimum tahun pengalaman

            $table->json('keahlian_dibutuhkan')->nullable()->after('min_pengalaman_tahun'); // Array JSON keahlian yang dibutuhkan

            $table->string('lokasi_kerja')->nullable()->after('keahlian_dibutuhkan'); // Contoh: 'Jakarta', 'Remote', 'Bandung'

            $table->integer('min_usia')->nullable()->after('lokasi_kerja');

            $table->integer('max_usia')->nullable()->after('min_usia');

            $table->string('persyaratan_jenis_kelamin')->nullable()->after('max_usia'); // 'Tidak Ada', 'Laki-laki', 'Perempuan' (opsional)

            $table->decimal('rentang_gaji_min', 15, 2)->nullable()->after('persyaratan_jenis_kelamin'); // Gaji minimum (opsional)

            $table->decimal('rentang_gaji_max', 15, 2)->nullable()->after('rentang_gaji_min'); // Gaji maksimum (opsional)

        });

    }



    public function down(): void
    {

        Schema::table('lowongan', function (Blueprint $table) {

            // Rollback penambahan kolom

            $table->dropColumn([

                'min_pendidikan_tingkat',

                'jurusan_relevan',

                'min_pengalaman_tahun',

                'keahlian_dibutuhkan',

                'lokasi_kerja',

                'min_usia',

                'max_usia',

                'persyaratan_jenis_kelamin',

                'rentang_gaji_min',

                'rentang_gaji_max'

            ]);

            // Jika ada rename kolom, perlu di-rename kembali atau drop

            // $table->renameColumn('kualifikasi_deskripsi', 'kualifikasi')->nullable()->change();

        });

    }

};