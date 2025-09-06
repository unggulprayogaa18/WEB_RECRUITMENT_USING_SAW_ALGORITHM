<?php
// app/Models/Pelamar.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Pelamar
 *
 * @property int $id_pelamar
 * @property int $id_users
 * @property string $nama_lengkap
 * @property \Illuminate\Support\Carbon|null $tanggal_lahir
 * @property string|null $jenis_kelamin
 * @property string|null $nomor_tlp
 * @property string|null $alamat
 * @property string|null $kota_domisili
 * @property string|null $agama
 * @property string|null $pendidikan_terakhir
 * @property string|null $pendidikan_tingkat
 * @property string|null $jurusan
 * @property int $tahun_pengalaman
 * @property array|null $keahlian
 * @property string|null $gaji_diharapkan
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Dokumen> $dokumen
 * @property-read int|null $dokumen_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Lamaran> $lamaran
 * @property-read int|null $lamaran_count
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder|Pelamar newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Pelamar newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Pelamar query()
 * @method static \Illuminate\Database\Eloquent\Builder|Pelamar whereAgama($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pelamar whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pelamar whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pelamar whereGajiDiharapkan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pelamar whereIdPelamar($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pelamar whereIdUsers($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pelamar whereJenisKelamin($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pelamar whereJurusan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pelamar whereKeahlian($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pelamar whereKotaDomisili($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pelamar whereNamaLengkap($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pelamar whereNomorTlp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pelamar wherePendidikanTerakhir($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pelamar wherePendidikanTingkat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pelamar whereTahunPengalaman($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pelamar whereTanggalLahir($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pelamar whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Pelamar extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'pelamar';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id_pelamar';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id_users',
        'nama_lengkap',
        'tanggal_lahir',
        'nomor_tlp',
        'alamat',
        'agama',
        'pendidikan_terakhir',
        'pendidikan_tingkat',
        'jurusan',
        'tahun_pengalaman',
        'keahlian',
        'kota_domisili',
        'jenis_kelamin',
        'gaji_diharapkan',
        'nik',
        'tempat_lahir', 
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'tanggal_lahir' => 'date', // <-- DITAMBAHKAN: Untuk konversi otomatis ke Carbon
        'keahlian' => 'array',     // <-- DITAMBAHKAN: Untuk konversi otomatis dari JSON ke array
    ];

    /**
     * Get the user that owns the Pelamar profile.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'id_users', 'id_users');
    }

    public function lamaran()
    {
        return $this->hasMany(Lamaran::class, 'id_pelamar', 'id_pelamar');
    }

    public function dokumen()
    {
        return $this->hasMany(Dokumen::class, 'id_pelamar', 'id_pelamar');
    }
}