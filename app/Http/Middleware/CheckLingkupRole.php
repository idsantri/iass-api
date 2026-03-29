<?php

namespace App\Http\Middleware;

use App\Http\Responses\ResponseFail;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Summary of CheckLingkupRole
 * 
 * @deprecated use Policy instead
 */
class CheckLingkupRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $lingkup = $request->get('lingkup');
        $normalized = ucfirst(strtolower($lingkup ?? ''));

        $roleMap = [
            'Wilayah' => 'Pengurus Wilayah',
            'Komisariat' => 'Pengurus Komisariat',
            'Bansus' => 'Bansus',
        ];

        $requiredRole = $roleMap[$normalized] ?? null;

        if (!$requiredRole) {
            return ResponseFail::failNotFound("lingkup $lingkup tidak ditemukan");
        }

        if (!$request->user()->hasRole($requiredRole)) {
            return ResponseFail::failUnauthorized("Anda tidak memiliki akses untuk lingkup ini.");
        }

        return $next($request);
    }
}
