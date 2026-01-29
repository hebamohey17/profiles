<?php

namespace App\Http;

use Illuminate\Http\JsonResponse;

class ApiResponse
{
    /**
     * Standard success response.
     * Shape: { "success": true, "data": ... }
     */
    public static function success(mixed $data = null, int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $data,
        ], $status);
    }

    /**
     * Standard error response.
     * Shape: { "success": false, "message": ... }
     */
    public static function error(string $message, int $status = 400): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
        ], $status);
    }
}
