<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsMahasiswa
{
    /**
     * Handle an incoming request.
     * Memastikan user yang terautentikasi memiliki role mahasiswa.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || $request->user()->role !== 'mahasiswa') {
            return response()->json([
                'message' => 'Akses ditolak. Endpoint ini hanya untuk mahasiswa.',
            ], 403);
        }

        return $next($request);
    }
}
