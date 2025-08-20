<?php

namespace App\Http\Middleware;

use Closure;
use App\Http\Responses\ResponseFail;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsConfirmed
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Ambil pengguna saat ini
        $user = $request->user();

        // Periksa apakah confirmed_at masih null
        if ($user && $user->confirmed_at === null) {
            // return redirect()->route('login'); // Ganti dengan rute yang sesuai
            return ResponseFail::failUnauthorized('Akun Anda belum terkonfirmasi. Silakan hubungi Admin!');
        }

        return $next($request);
    }
}
