<?php
// app/Models/Lowongan.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Lowongan
 *
 * @property int $id_lowongan
 * @property int $id_hr
 * @property string $nama_posisi
 * @property string $deskripsi_posisi
 * @property \Illuminate\Support\Carbon $tanggal_dibuka
 * @property \Illuminate\Support\Carbon $tanggal_ditutup
 * @property string $kualifikasi
 * @property string|null $min_pendidikan_tingkat
 * @property array|null $jurusan_relevan
 * @property int $min_pengalaman_tahun
 * @property array|null $keahlian_dibutuhkan
 * @property string|null $lokasi_kerja
 * @property int|null $min_usia
 * @property int|null $max_usia
 * @property string|null $persyaratan_jenis_kelamin
 * @property string|null $rentang_gaji_min
 * @property string|null $rentang_gaji_max
 * @property int $kuotaPendaftaran
 * @property int $jumlahPendaftaranSaatIni
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Hrd $hr
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Lamaran> $lamaran
 * @property-read int|null $lamaran_count
 * @method static \Illuminate\Database\Eloquent\Builder|Lowongan newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Lowongan newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Lowongan query()
 * @method static \Illuminate\Database\Eloquent\Builder|Lowongan whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lowongan whereDeskripsiPosisi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lowongan whereIdHr($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lowongan whereIdLowongan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lowongan whereJumlahPendaftaranSaatIni($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lowongan whereJurusanRelevan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lowongan whereKeahlianDibutuhkan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lowongan whereKualifikasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lowongan whereKuotaPendaftaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lowongan whereLokasiKerja($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lowongan whereMaxUsia($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lowongan whereMinPendidikanTingkat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lowongan whereMinPengalamanTahun($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lowongan whereMinUsia($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lowongan whereNamaPosisi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lowongan wherePersyaratanJenisKelamin($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lowongan whereRentangGajiMax($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lowongan whereRentangGajiMin($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lowongan whereTanggalDibuka($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lowongan whereTanggalDitutup($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lowongan whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Lowongan extends Model
{
    use HasFactory;
    protected $table = 'lowongan';
    protected $primaryKey = 'id_lowongan';

    protected $fillable = [
        'id_hr',
        'nama_posisi',
        'deskripsi_posisi',
        'tanggal_dibuka',
        'tanggal_ditutup',
        'kualifikasi',
        'kuotaPendaftaran',
        'min_pendidikan_tingkat',
        'jurusan_relevan', 
        'min_pengalaman_tahun',
        'keahlian_dibutuhkan', 
        'lokasi_kerja',
        'min_usia',
        'max_usia',
        'persyaratan_jenis_kelamin',
        'rentang_gaji_min',
        'rentang_gaji_max',
    ];

    protected $casts = [
        // ... kolom yang sudah ada
        'jurusan_relevan' => 'array', // <-- Penting untuk kolom JSON
        'keahlian_dibutuhkan' => 'array', // <-- Penting untuk kolom JSON
        'tanggal_dibuka' => 'date',
        'tanggal_ditutup' => 'date',
    ];
    // 
    // Relasi ke model HR
    public function hr()
    {
        return $this->belongsTo(Hrd::class, 'id_hr');
    }

    // Relasi ke model Lamaran
    public function lamaran()
    {
        return $this->hasMany(Lamaran::class, 'id_lowongan');
    }
}