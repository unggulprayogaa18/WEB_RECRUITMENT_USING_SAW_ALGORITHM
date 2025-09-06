<?php

// app/Models/Wawancara.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Wawancara
 *
 * @property int $id_wawancara
 * @property int $id_lamaran
 * @property string $tanggal_wawancara
 * @property string $metode_wawancara
 * @property string $lokasi
 * @property string $status_wawancara
 * @property string|null $deskripsi
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Lamaran $lamaran
 * @method static \Illuminate\Database\Eloquent\Builder|Wawancara newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Wawancara newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Wawancara query()
 * @method static \Illuminate\Database\Eloquent\Builder|Wawancara whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Wawancara whereDeskripsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Wawancara whereIdLamaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Wawancara whereIdWawancara($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Wawancara whereLokasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Wawancara whereMetodeWawancara($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Wawancara whereStatusWawancara($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Wawancara whereTanggalWawancara($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Wawancara whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Wawancara extends Model
{
    use HasFactory;
    protected $table = 'wawancara';
    protected $primaryKey = 'id_wawancara';

    protected $fillable = [
        'id_lamaran',
        'tanggal_wawancara',
        'metode_wawancara',
        'status_wawancara',
        'lokasi',      
        'deskripsi'
    ];

    // Relasi ke model Lamaran
    public function lamaran()
    {
        return $this->belongsTo(Lamaran::class, 'id_lamaran');
    }
}