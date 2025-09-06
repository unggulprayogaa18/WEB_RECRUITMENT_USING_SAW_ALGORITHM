<?php

// app/Models/Hrd.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Hrd
 *
 * @property int $id_hr
 * @property int $id_users
 * @property string $nama_hr
 * @property string|null $nomer_tlphr
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder|Hrd newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Hrd newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Hrd query()
 * @method static \Illuminate\Database\Eloquent\Builder|Hrd whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Hrd whereIdHr($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Hrd whereIdUsers($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Hrd whereNamaHr($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Hrd whereNomerTlphr($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Hrd whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Hrd extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'hr';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id_hr';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id_users',
        'nama_hr',
        'nomer_tlphr',
        'email', 
        'nama_perusahaan', 
        'alamat_perusahaan', 
    ];

    /**
     * Get the user that owns the HR profile.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'id_users', 'id_users');
    }
}