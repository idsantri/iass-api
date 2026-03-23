<?php

namespace App\Http\Responses;

use Exception;
use App\Http\Responses\ResponseApi;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Spatie\Permission\Exceptions\UnauthorizedException as SpatieExceptions;

/**
 * Summary of ResponseFail
 */
class ResponseFail extends ResponseApi
{
    /**
     * Summary of fail
     * @param Exception $e
     * @return \Illuminate\Http\JsonResponse
     */
    public static function exception(Exception $e): JsonResponse
    {
        if ($e instanceof ValidationException) {
            return self::build(
                code: $e->getCode(),
                message: $e->getMessage(),
                type: 'error'
            )->setStatusCode(Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        if ($e instanceof SpatieExceptions) {
            return self::build(
                code: $e->getCode(),
                message: $e->getMessage(),
                type: 'error'
            )->setStatusCode($e->getStatusCode());
        }

        if ($e instanceof QueryException) {
            // $e->getCode() is string
            // var_dump($e->errorInfo);
            $eCode = $e->errorInfo[1];
            $eMessage = $e->errorInfo[2];
            if ($eCode == 1062) {
                return self::build(
                    code: $eCode,
                    message: 'Duplicate Entry: Input yang Anda berikan tidak unik',
                    type: 'error',
                    data: ['query' => $eMessage]
                )->setStatusCode(Response::HTTP_CONFLICT);
            }
            if ($eCode == 1451) {
                return self::build(
                    code: $eCode,
                    message: 'Tidak dapat diproses karena terhubung dengan data di tabel lain',
                    type: 'error',
                    data: ['query' => $eMessage]
                )->setStatusCode(Response::HTTP_BAD_REQUEST);
            }
            if ($eCode == 1452) {
                return self::build(
                    code: $eCode,
                    message: 'Data tidak ditemukan pada tabel induk',
                    type: 'error',
                    data: ['query' => $eMessage]
                )->setStatusCode(Response::HTTP_UNPROCESSABLE_ENTITY);
            }
            if ($eCode == 1064) {
                return self::build(
                    code: $eCode,
                    message: 'Kesalahan sintaks code',
                    type: 'error',
                    data: ['query' => $eMessage]
                )->setStatusCode(Response::HTTP_INTERNAL_SERVER_ERROR);
            }
            return self::build(
                code: $eCode,
                message: 'Kesalahan query',
                type: 'error',
                data: ['query' => $eMessage]
            )->setStatusCode(Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        // other exception
        return self::build(
            message: $e->getMessage(),
            type: 'error'
        )->setStatusCode($e->getCode() ?: Response::HTTP_BAD_REQUEST);
    }

    /**
     * Summary of fail
     * @param string|array $message
     * @param string $type
     * @return \Illuminate\Http\JsonResponse
     */
    public static function fail(string|array $message = 'Permintaan gagal diproses', string $type = self::ERROR)
    {
        return self::build(message: $message, type: $type)
            ->setStatusCode(Response::HTTP_BAD_REQUEST);
    }

    /**
     * Summary of failNotFound
     * @param string|array $message
     * @return \Illuminate\Http\JsonResponse
     */
    public static function failNotFound(string|array $message = 'Data tidak ditemukan')
    {
        return self::fail(message: $message)
            ->setStatusCode(Response::HTTP_NOT_FOUND);
    }

    /**
     * Summary of failSave
     * @param string|array $message
     * @return \Illuminate\Http\JsonResponse
     */
    public static function failSave(string|array $message = 'Terjadi kesalahan saat menyimpan data')
    {
        return self::fail(message: $message)
            ->setStatusCode(Response::HTTP_INTERNAL_SERVER_ERROR);
    }

    /**
     * Summary of failDelete
     * @param string|array $message
     * @return \Illuminate\Http\JsonResponse
     */
    public static function failDelete(string|array $message = 'Terjadi kesalahan saat menghapus data')
    {
        return self::fail(message: $message)
            ->setStatusCode(Response::HTTP_INTERNAL_SERVER_ERROR);
    }

    /**
     * Summary of failInternalError
     * @param string|array $message
     * @return \Illuminate\Http\JsonResponse
     */
    public static function failInternalError(string|array $message = 'Terjadi kesalahan internal')
    {
        return self::fail(message: $message)
            ->setStatusCode(Response::HTTP_INTERNAL_SERVER_ERROR);
    }

    /**
     * Summary of failHasForeign
     * @param string|array $message
     * @return \Illuminate\Http\JsonResponse
     */
    public static function failHasForeign(string|array $message = 'Tidak dapat diproses karena terhubung dengan data di tabel lain')
    {
        return self::fail(message: $message)
            ->setStatusCode(Response::HTTP_BAD_REQUEST);
    }

    /**
     * Summary of failValidation
     * @param string|array $message
     * @return \Illuminate\Http\JsonResponse
     */
    public static function failValidation(string|array $message = 'Validasi input gagal')
    {
        return self::fail(message: $message)
            ->setStatusCode(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    /**
     * Summary of failNotUnique
     * @param string|array $message
     * @return \Illuminate\Http\JsonResponse
     */
    public static function failNotUnique(string|array $message = 'Input yang diberikan tidak unik')
    {
        return self::fail(message: $message)
            ->setStatusCode(Response::HTTP_CONFLICT);
    }

    /**
     * Summary of failCredential
     * @param string|array $message
     * @return \Illuminate\Http\JsonResponse
     */
    public static function failCredential(string|array $message = 'Email atau password salah')
    {
        return self::fail(message: $message)
            ->setStatusCode(Response::HTTP_UNAUTHORIZED);
    }

    /**
     * Summary of failUnauthorized
     * @param string|array $message
     * @return \Illuminate\Http\JsonResponse
     */
    public static function failUnauthorized(string|array $message = 'Silakan login kembali')
    {
        return self::fail(message: $message)
            ->setStatusCode(Response::HTTP_UNAUTHORIZED);
    }

    /**
     * Summary of failForbidden
     * @param string|array $message
     * @return \Illuminate\Http\JsonResponse
     */
    public static function failForbidden(string|array $message = 'Anda tidak memiliki akses ke data ini')
    {
        return self::fail(message: $message)
            ->setStatusCode(Response::HTTP_FORBIDDEN);
    }

    /**
     * Summary of failUnprocessableEntity
     * @param string|array $message
     * @return \Illuminate\Http\JsonResponse
     */
    public static function failUnprocessableEntity(string|array $message = 'Format salah')
    {
        return self::fail(message: $message)
            ->setStatusCode(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    /**
     * Summary of failMethodNotAllowed
     * @param string|array $message
     * @return \Illuminate\Http\JsonResponse
     */
    public static function failMethodNotAllowed(string|array $message = 'Metode tidak diizinkan')
    {
        return self::fail(message: $message)
            ->setStatusCode(Response::HTTP_METHOD_NOT_ALLOWED);
    }

    /**
     * Summary of failNotFoundReference
     * @param string|array $message
     * @return \Illuminate\Http\JsonResponse
     */
    public static function failNotFoundReference(string|array $message = 'Data tidak ditemukan pada tabel induk')
    {
        return self::fail(message: $message)
            ->setStatusCode(Response::HTTP_UNPROCESSABLE_ENTITY);
    }
}
