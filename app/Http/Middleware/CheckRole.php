<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $role
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Pastikan pengguna sudah login
        if (!auth()->check()) {
            return response()->json(['message' => 'Anda belum login.'], 401);
        }

        // Periksa apakah peran pengguna sesuai
        if (auth()->user()->role !== $role) {
            return response()->json(['message' => 'Akses ditolak. Anda bukan ' . $role . '.'], 403);
        }

        // Lanjutkan ke route berikutnya
        return $next($request);
    }
}