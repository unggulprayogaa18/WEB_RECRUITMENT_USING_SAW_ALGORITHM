<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lamaran', function (Blueprint $table) {
            $table->id('id_lamaran');
            $table->foreignId('id_pelamar')->constrained('pelamar', 'id_pelamar');

            // 👇 UBAH BAGIAN INI
            $table->foreignId('id_lowongan')
                  ->constrained('lowongan', 'id_lowongan')
                  ->onDelete('cascade'); // <-- TAMBAHKAN BARIS INI

            $table->date('tanggal_lamaran');
            $table->string('status_lamaran')->default('Diajukan');
            $table->text('kualifikasi');
            $table->date('batas_lamaran');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lamaran');
    }
};