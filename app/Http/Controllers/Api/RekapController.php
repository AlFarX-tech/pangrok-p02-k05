<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Komoditas;
use App\Models\Pasar;
use App\Models\PencatatanHarga;
use Illuminate\Http\JsonResponse;

/**
 * Placeholder Rekap & Perbandingan Harga Pasar.
 * PIC: Fahri (branch: feat/rekap)
 */
class RekapController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'message' => 'Placeholder ringkasan awal. Fitur rekap & perbandingan harga akan dikerjakan oleh Fahri.',
            'ringkasan' => [
                'total_komoditas' => Komoditas::count(),
                'total_pasar' => Pasar::count(),
                'total_pencatatan' => PencatatanHarga::count(),
            ],
        ]);
    }
}
