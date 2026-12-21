<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Komoditas;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Placeholder CRUD Master Komoditas.
 * PIC: Sarina (branch: feat/komoditas)
 */
class KomoditasController extends Controller
{
    public function index(): JsonResponse
    {
        $data = Komoditas::orderBy('nama_komoditas')->get();

        return response()->json([
            'message' => 'Data komoditas berhasil diambil.',
            'data' => $data,
        ]);
    }

    public function show(Komoditas $komoditas): JsonResponse
    {
        return response()->json([
            'data' => $komoditas,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        return response()->json([
            'message' => 'Placeholder: endpoint tambah komoditas akan dikerjakan oleh Sarina.',
        ], 501);
    }

    public function update(Request $request, Komoditas $komoditas): JsonResponse
    {
        return response()->json([
            'message' => 'Placeholder: endpoint ubah komoditas akan dikerjakan oleh Sarina.',
        ], 501);
    }

    public function destroy(Komoditas $komoditas): JsonResponse
    {
        return response()->json([
            'message' => 'Placeholder: endpoint hapus komoditas akan dikerjakan oleh Sarina.',
        ], 501);
    }
}
