<?php

// database/migrations/xxxx_xx_xx_xxxxxx_create_hr_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hr', function (Blueprint $table) {
            $table->id('id_hr');
            // Foreign key ke tabel users
            $table->foreignId('id_users')->constrained('users', 'id_users')->onDelete('cascade');
            $table->string('nama_hr');
            $table->string('nomer_tlphr')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hr');
    }
};
