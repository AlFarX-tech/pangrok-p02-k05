<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model transaksi pencatatan harga harian (dikerjakan lebih lanjut oleh Huzaifah).
 */
class PencatatanHarga extends Model
{
    use HasFactory;

    protected $table = 'pencatatan_hargas';

    protected $fillable = [
        'pasar_id',
        'komoditas_id',
        'user_id',
        'tanggal',
        'harga',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date:Y-m-d',
            'harga' => 'integer',
        ];
    }

    /**
     * Relasi ke pasar tradisional.
     */
    public function pasar(): BelongsTo
    {
        return $this->belongsTo(Pasar::class);
    }

    /**
     * Relasi ke komoditas pangan.
     */
    public function komoditas(): BelongsTo
    {
        return $this->belongsTo(Komoditas::class);
    }

    /**
     * Relasi ke user petugas yang mencatat harga.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
