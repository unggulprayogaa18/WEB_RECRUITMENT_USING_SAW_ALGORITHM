<?php

// database/migrations/xxxx_xx_xx_xxxxxx_add_details_to_hr_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hr', function (Blueprint $table) {
            $table->string('email')->nullable()->after('nomer_tlphr'); // Email HRD
            $table->string('nama_perusahaan')->nullable()->after('email'); // Nama Perusahaan
            $table->text('alamat_perusahaan')->nullable()->after('nama_perusahaan'); // Alamat Perusahaan
            $table->string('logo_perusahaan')->nullable()->after('alamat_perusahaan'); // Path ke logo perusahaan
        });
    }

    public function down(): void
    {
        Schema::table('hr', function (Blueprint $table) {
            $table->dropColumn([
                'email',
                'nama_perusahaan',
                'alamat_perusahaan',
                'logo_perusahaan'
            ]);
        });
    }
};