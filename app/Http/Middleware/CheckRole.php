<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware pembatas akses berdasarkan role (petugas / pimpinan).
 * Dipakai untuk memblokir role pimpinan (HTTP 403) pada aksi tulis/ubah/hapus.
 */
class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'message' => 'Silakan login terlebih dahulu.',
            ], 401);
        }

        if (! in_array($user->role, $roles, true)) {
            return response()->json([
                'message' => 'Akses ditolak. Role '.$user->role.' tidak memiliki izin untuk aksi ini.',
            ], 403);
        }

        return $next($request);
    }
}
