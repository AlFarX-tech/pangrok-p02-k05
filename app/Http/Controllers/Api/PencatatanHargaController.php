<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PencatatanHarga;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Placeholder Transaksi Pencatatan Harga Harian.
 * PIC: Huzaifah (branch: feat/pencatatan-harga)
 */
class PencatatanHargaController extends Controller
{
    public function index(): JsonResponse
    {
        $data = PencatatanHarga::with(['pasar', 'komoditas', 'user:id,name,role'])
            ->orderByDesc('tanggal')
            ->orderBy('pasar_id')
            ->get();

        return response()->json([
            'message' => 'Data pencatatan harga berhasil diambil.',
            'data' => $data,
        ]);
    }

    public function show(PencatatanHarga $pencatatanHarga): JsonResponse
    {
        $pencatatanHarga->load(['pasar', 'komoditas', 'user:id,name,role']);

        return response()->json([
            'data' => $pencatatanHarga,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        return response()->json([
            'message' => 'Placeholder: endpoint tambah pencatatan harga akan dikerjakan oleh Huzaifah.',
        ], 501);
    }

    public function update(Request $request, PencatatanHarga $pencatatanHarga): JsonResponse
    {
        return response()->json([
            'message' => 'Placeholder: endpoint ubah pencatatan harga akan dikerjakan oleh Huzaifah.',
        ], 501);
    }

    public function destroy(PencatatanHarga $pencatatanHarga): JsonResponse
    {
        return response()->json([
            'message' => 'Placeholder: endpoint hapus pencatatan harga akan dikerjakan oleh Huzaifah.',
        ], 501);
    }
}
