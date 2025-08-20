<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;

/**
 * Summary of ResponseApi
 * @covers created_at, created_by, updated_at, updated_by is removed
 */
abstract class ResponseApi
{
    // Enum for message types
    public const ERROR = 'error';
    public const SUCCESS = 'success';
    public const WARNING = 'warning';

    /**
     * Summary of build
     * @param array|string $message
     * @param string $type
     * @param bool $error
     * @param array|null $data
     * @param int|null $code
     * @return \Illuminate\Http\JsonResponse
     */
    protected static function build(
        string|array $message,
        string $type,
        bool $error = true,
        array|null $data = null,
        int|string|null $code = null,
    ): JsonResponse {
        // cek enum
        $arrType = [self::ERROR, self::SUCCESS, self::WARNING];
        if (!in_array($type, $arrType)) {
            throw new \InvalidArgumentException("MessageType: $type tidak sesuai! Hanya menerima: " . implode(', ', $arrType));
        }

        $response = array_filter([
            'error' => $error,
            'message' => $message,
            'type' => $type,
            'code' => $code,
            'data' => $data
        ], fn($value) => $value !== null);

        return response()->json($response);
    }
}
