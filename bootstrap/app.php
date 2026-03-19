<?php

use Illuminate\Foundation\Application;
use Illuminate\Database\QueryException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Spatie\Permission\Exceptions\UnauthorizedException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        apiPrefix: '',

    )
    ->withMiddleware(function (Middleware $middleware): void {
        // $middleware->api(prepend: [
        //     \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        // ]);
    
        $middleware->alias([
            'confirmed' => \App\Http\Middleware\EnsureUserIsConfirmed::class,
            'verified' => \App\Http\Middleware\EnsureEmailIsVerified::class,
            'force.password.change' => \App\Http\Middleware\ForcePasswordChange::class,
            'check.lingkup.role' => \App\Http\Middleware\CheckLingkupRole::class,

            // spatie
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->renderable(function (AuthenticationException $e, $request) {
            return response()->json([
                'error' => true,
                'message' => 'Autentikasi gagal. Silakan login kembali!',
                'code' => $e->getCode(),
                'type' => 'Global exception'
            ], Response::HTTP_FORBIDDEN);
        });
        $exceptions->renderable(function (UnauthorizedException $e, $request) {
            return response()->json([
                'error' => true,
                'message' => [
                    "Anda tidak memiliki akses untuk melakukan tindakan ini",
                    "Hubungi Admin!",
                ],
                'code' => $e->getCode(),
                'type' => 'Global exception'
            ], Response::HTTP_UNAUTHORIZED);
        });
        $exceptions->renderable(function (NotFoundHttpException $e, $request) {
            return response()->json([
                'error' => true,
                'message' => "Rute tidak dikenal!",
                'exception_message' => $e->getMessage(),
                'code' => $e->getCode(),
                'type' => 'Global exception'
            ], Response::HTTP_NOT_FOUND);
        });
        $exceptions->renderable(function (MethodNotAllowedHttpException $e, $request) {
            return response()->json([
                'error' => true,
                'message' => "Metode belum disupport",
                'code' => $e->getCode(),
                'type' => 'Global exception'
            ], Response::HTTP_METHOD_NOT_ALLOWED);
        });
        $exceptions->renderable(function (QueryException $e, $request) {
            return response()->json([
                'error' => true,
                'message' => "Query gagal dieksekusi",
                'code' => $e->errorInfo[1],
                'query' => $e->errorInfo[2],
                'type' => 'Global exception'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        });
        $exceptions->renderable(function (ValidationException $e, $request) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
                'errors' => $e->errors(),
                'type' => 'Global exception',
            ], $e->status);
        });
    })->create();
