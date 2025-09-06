<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_lowongan_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lowongan', function (Blueprint $table) {
            $table->id('id_lowongan');
            $table->foreignId('id_hr')->constrained('hr', 'id_hr');
            $table->string('nama_posisi');
            $table->text('deskripsi_posisi');
            $table->date('tanggal_dibuka');
            $table->date('tanggal_ditutup');
            $table->text('kualifikasi');
            $table->integer('kuotaPendaftaran')->default(0);
            $table->integer('jumlahPendaftaranSaatIni')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lowongan');
    }
};