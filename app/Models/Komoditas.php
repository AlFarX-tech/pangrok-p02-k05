<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model master komoditas pangan (dikerjakan lebih lanjut oleh Sarina).
 */
class Komoditas extends Model
{
    use HasFactory;

    // Nama tabel tidak memakai bentuk jamak otomatis Laravel
    protected $table = 'komoditas';

    protected $fillable = [
        'nama_komoditas',
        'satuan',
        'kategori',
    ];

    /**
     * Relasi: satu komoditas memiliki banyak pencatatan harga.
     */
    public function pencatatanHargas(): HasMany
    {
        return $this->hasMany(PencatatanHarga::class);
    }
}
