<?php
namespace App\Http\Responses;

use App\Http\Responses\ResponseApi;
use Symfony\Component\HttpFoundation\Response;

/**
 * Summary of ResponseSuccess
 */
class ResponseSuccess extends ResponseApi
{

    /**
     * Summary of success
     * @param string $message
     * @param array|null $data
     * @return \Illuminate\Http\JsonResponse
     */
    public static function success(string $message = 'Permintaan berhasil diproses', array|null $data = [], string $type = self::SUCCESS)
    {
        return self::build(message: $message, error: false, type: $type, data: $data)
            ->setStatusCode(Response::HTTP_OK);
    }

    /**
     * Summary of successFound
     * @param array $data
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    public static function successFound(array $data, string $message = 'Berhasil menampilkan data')
    {
        return self::success(message: $message, data: $data)
            ->setStatusCode(Response::HTTP_OK);
    }

    /**
     * Summary of successCreated
     * @param array $data
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    public static function successCreated(array $data, string $message = "Data berhasil disimpan", $type = self::SUCCESS)
    {
        return self::success(message: $message, data: $data, type: $type)
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Summary of successUpdated
     * @param array $data
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    public static function successUpdated(array $data, string $message = "Data berhasil diupdate")
    {
        return self::success(message: $message, data: $data)
            ->setStatusCode(Response::HTTP_OK);
    }

    /**
     * Summary of successDeleted
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    public static function successDeleted(string $message = 'Data berhasil dihapus')
    {
        return self::success($message, null)
            ->setStatusCode(Response::HTTP_OK);
    }
}
