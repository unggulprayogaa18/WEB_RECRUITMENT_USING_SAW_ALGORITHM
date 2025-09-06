<?php

// database/migrations/xxxx_xx_xx_xxxxxx_create_pelamar_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelamar', function (Blueprint $table) {
            $table->id('id_pelamar');
            // Foreign key ke tabel users
            $table->foreignId('id_users')->constrained('users', 'id_users')->onDelete('cascade');
            $table->string('nama_lengkap');
            $table->date('tanggal_lahir')->nullable();
            $table->string('nomor_tlp')->nullable();
            $table->text('alamat')->nullable();
            $table->string('agama')->nullable();
            $table->string('pendidikan_terakhir')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelamar');
    }
};