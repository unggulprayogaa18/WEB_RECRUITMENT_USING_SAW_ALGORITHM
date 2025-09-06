<?php
// app/Models/Dokumen.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Dokumen
 *
 * @property int $id_dokumen
 * @property int $id_pelamar
 * @property string $nama_dokumen
 * @property string $path_dokumen
 * @property string $tanggal_upload
 * @property string $status_validasi
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Pelamar $pelamar
 * @method static \Illuminate\Database\Eloquent\Builder|Dokumen newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Dokumen newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Dokumen query()
 * @method static \Illuminate\Database\Eloquent\Builder|Dokumen whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dokumen whereIdDokumen($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dokumen whereIdPelamar($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dokumen whereNamaDokumen($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dokumen wherePathDokumen($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dokumen whereStatusValidasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dokumen whereTanggalUpload($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Dokumen whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Dokumen extends Model
{
    use HasFactory;
    protected $table = 'dokumen';
    protected $primaryKey = 'id_dokumen';

    protected $fillable = [
        'id_pelamar', 'nama_dokumen', 'path_dokumen', 'status_validasi'
    ];

    // Relasi ke model Pelamar
    public function pelamar()
    {
        return $this->belongsTo(Pelamar::class, 'id_pelamar');
    }
}