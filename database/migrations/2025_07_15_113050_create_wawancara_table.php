<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_wawancara_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wawancara', function (Blueprint $table) {
            $table->id('id_wawancara');
            // Relasi ke lamaran, bukan langsung ke pelamar
            $table->foreignId('id_lamaran')->constrained('lamaran', 'id_lamaran');
            $table->dateTime('tanggal_wawancara');
            $table->string('metode_wawancara'); // Online/Offline
            $table->string('status_wawancara')->default('Dijadwalkan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wawancara');
    }
};