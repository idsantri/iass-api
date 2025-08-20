<?php

namespace App\Http\Middleware;

use App\Http\Responses\ResponseFail;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForcePasswordChange
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if ($user && $user->must_change_password) {
            return ResponseFail::fail('Kata sandi Anda perlu diganti.')
                ->setStatusCode(Response::HTTP_FORBIDDEN);
        }
        return $next($request);
    }
}
