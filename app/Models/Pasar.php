<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model master pasar tradisional (dikerjakan lebih lanjut oleh Hilda).
 */
class Pasar extends Model
{
    use HasFactory;

    protected $table = 'pasars';

    protected $fillable = [
        'nama_pasar',
        'alamat',
        'kecamatan',
    ];

    /**
     * Relasi: satu pasar memiliki banyak pencatatan harga.
     */
    public function pencatatanHargas(): HasMany
    {
        return $this->hasMany(PencatatanHarga::class);
    }
}
