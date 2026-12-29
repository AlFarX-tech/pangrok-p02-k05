<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PencatatanHarga;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PencatatanHargaController extends Controller
{
    /**
     * Tampilkan daftar transaksi pencatatan harga beserta filter & ringkasan cepat.
     */
    public function index(Request $request): JsonResponse
    {
        $query = PencatatanHarga::with(['pasar', 'komoditas', 'user:id,name,email,role']);

        if ($request->filled('pasar_id')) {
            $query->where('pasar_id', $request->integer('pasar_id'));
        }

        if ($request->filled('komoditas_id')) {
            $query->where('komoditas_id', $request->integer('komoditas_id'));
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->string('tanggal'));
        }

        $sort = $request->get('sort', 'desc');
        if ($sort === 'harga_asc') {
            $query->orderBy('harga', 'asc');
        } elseif ($sort === 'harga_desc') {
            $query->orderBy('harga', 'desc');
        } else {
            $query->orderBy('tanggal', 'desc')->orderBy('id', 'desc');
        }

        $data = $query->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Data pencatatan harga berhasil dimuat.',
            'summary' => [
                'total_transaksi' => $data->count(),
                'harga_terendah' => $data->min('harga'),
                'harga_tertinggi' => $data->max('harga'),
                'rata_rata' => $data->count() > 0 ? round($data->avg('harga')) : 0,
            ],
            'data' => $data,
        ], 200);
    }

    /**
     * Tampilkan detail 1 transaksi harga.
     */
    public function show(int $id): JsonResponse
    {
        $record = PencatatanHarga::with(['pasar', 'komoditas', 'user:id,name,email,role'])->find($id);

        if (!$record) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data transaksi harga tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $record,
        ], 200);
    }

    /**
     * Simpan transaksi pencatatan harga baru (khusus role petugas).
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'pasar_id' => ['required', 'integer', 'exists:pasars,id'],
            'komoditas_id' => ['required', 'integer', 'exists:komoditas,id'],
            'tanggal' => [
                'required',
                'date',
                Rule::unique('pencatatan_hargas')->where(function ($query) use ($request) {
                    return $query->where('pasar_id', $request->input('pasar_id'))
                        ->where('komoditas_id', $request->input('komoditas_id'));
                }),
            ],
            'harga' => ['required', 'integer', 'min:1'],
        ], [
            'pasar_id.required' => 'Pasar wajib dipilih.',
            'pasar_id.exists' => 'Pasar yang dipilih tidak valid di database.',
            'komoditas_id.required' => 'Komoditas wajib dipilih.',
            'komoditas_id.exists' => 'Komoditas yang dipilih tidak valid di database.',
            'tanggal.required' => 'Tanggal pencatatan wajib diisi.',
            'tanggal.unique' => 'Transaksi ditolak: harga untuk pasar, komoditas, dan tanggal tersebut sudah tercatat. Data lama tetap utuh.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.integer' => 'Harga harus berupa angka bulat (Rupiah).',
            'harga.min' => 'Transaksi ditolak: harga harus lebih besar dari Rp0.',
        ]);

        $record = PencatatanHarga::create([
            'pasar_id' => $validated['pasar_id'],
            'komoditas_id' => $validated['komoditas_id'],
            'user_id' => $request->user()->id,
            'tanggal' => $validated['tanggal'],
            'harga' => $validated['harga'],
        ]);

        $record->load(['pasar', 'komoditas', 'user:id,name,email,role']);

        return response()->json([
            'status' => 'success',
            'message' => 'Transaksi pencatatan harga berhasil disimpan.',
            'data' => $record,
        ], 201);
    }

    /**
     * Perbarui transaksi pencatatan harga (khusus role petugas).
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $record = PencatatanHarga::find($id);

        if (!$record) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data transaksi harga tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'pasar_id' => ['required', 'integer', 'exists:pasars,id'],
            'komoditas_id' => ['required', 'integer', 'exists:komoditas,id'],
            'tanggal' => [
                'required',
                'date',
                Rule::unique('pencatatan_hargas')
                    ->ignore($record->id)
                    ->where(function ($query) use ($request) {
                        return $query->where('pasar_id', $request->input('pasar_id'))
                            ->where('komoditas_id', $request->input('komoditas_id'));
                    }),
            ],
            'harga' => ['required', 'integer', 'min:1'],
        ], [
            'tanggal.unique' => 'Perubahan ditolak: kombinasi pasar, komoditas, dan tanggal sudah ada pada data lain. Data lama tetap utuh.',
            'harga.min' => 'Perubahan ditolak: harga harus lebih besar dari Rp0.',
        ]);

        $record->update([
            'pasar_id' => $validated['pasar_id'],
            'komoditas_id' => $validated['komoditas_id'],
            'tanggal' => $validated['tanggal'],
            'harga' => $validated['harga'],
        ]);

        $record->load(['pasar', 'komoditas', 'user:id,name,email,role']);

        return response()->json([
            'status' => 'success',
            'message' => 'Transaksi pencatatan harga berhasil diperbarui.',
            'data' => $record,
        ], 200);
    }

    /**
     * Hapus transaksi pencatatan harga (khusus role petugas).
     */
    public function destroy(int $id): JsonResponse
    {
        $record = PencatatanHarga::find($id);

        if (!$record) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data transaksi harga tidak ditemukan.',
            ], 404);
        }

        $record->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Transaksi pencatatan harga berhasil dihapus.',
            'deleted_id' => $id,
        ], 200);
    }
}