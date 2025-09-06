<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_dokumen_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen', function (Blueprint $table) {
            $table->id('id_dokumen');
            $table->foreignId('id_pelamar')->constrained('pelamar', 'id_pelamar');
            $table->string('nama_dokumen');
            $table->string('path_dokumen'); // Menyimpan path file di server
            $table->timestamp('tanggal_upload')->useCurrent();
            $table->string('status_validasi')->default('Pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen');
    }
};