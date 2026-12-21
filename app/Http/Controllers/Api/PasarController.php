<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pasar;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Placeholder CRUD Master Pasar Tradisional.
 * PIC: Hilda (branch: feat/pasar)
 */
class PasarController extends Controller
{
    public function index(): JsonResponse
    {
        $data = Pasar::orderBy('nama_pasar')->get();

        return response()->json([
            'message' => 'Data pasar berhasil diambil.',
            'data' => $data,
        ]);
    }

    public function show(Pasar $pasar): JsonResponse
    {
        return response()->json([
            'data' => $pasar,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        return response()->json([
            'message' => 'Placeholder: endpoint tambah pasar akan dikerjakan oleh Hilda.',
        ], 501);
    }

    public function update(Request $request, Pasar $pasar): JsonResponse
    {
        return response()->json([
            'message' => 'Placeholder: endpoint ubah pasar akan dikerjakan oleh Hilda.',
        ], 501);
    }

    public function destroy(Pasar $pasar): JsonResponse
    {
        return response()->json([
            'message' => 'Placeholder: endpoint hapus pasar akan dikerjakan oleh Hilda.',
        ], 501);
    }
}
