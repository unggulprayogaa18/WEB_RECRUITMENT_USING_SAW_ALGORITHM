<?php
// app/Models/Lamaran.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Lamaran
 *
 * @property int $id_lamaran
 * @property int $id_pelamar
 * @property int $id_lowongan
 * @property \Illuminate\Support\Carbon $tanggal_lamaran
 * @property string $status_lamaran
 * @property string $kualifikasi
 * @property string $batas_lamaran
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Lowongan $lowongan
 * @property-read \App\Models\Pelamar $pelamar
 * @property-read \App\Models\Wawancara|null $wawancara
 * @method static \Illuminate\Database\Eloquent\Builder|Lamaran newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Lamaran newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Lamaran query()
 * @method static \Illuminate\Database\Eloquent\Builder|Lamaran whereBatasLamaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lamaran whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lamaran whereIdLamaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lamaran whereIdLowongan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lamaran whereIdPelamar($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lamaran whereKualifikasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lamaran whereStatusLamaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lamaran whereTanggalLamaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lamaran whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Lamaran extends Model
{
    use HasFactory;
    protected $table = 'lamaran';
    protected $primaryKey = 'id_lamaran';

    protected $fillable = [
        'id_pelamar',
        'id_lowongan',
        'tanggal_lamaran',
        'status_lamaran',
        'kualifikasi',
        'batas_lamaran'
    ];
    protected $casts = [
        'tanggal_lamaran' => 'datetime', // <-- TAMBAHKAN BARIS INI
    ];
    // Relasi ke model Pelamar
    public function pelamar()
    {
        return $this->belongsTo(Pelamar::class, 'id_pelamar');
    }

    // Relasi ke model Lowongan
    public function lowongan()
    {
        return $this->belongsTo(Lowongan::class, 'id_lowongan');
    }

    // Relasi ke model Wawancara
    public function wawancara()
    {
        return $this->hasOne(Wawancara::class, 'id_lamaran');
    }
}