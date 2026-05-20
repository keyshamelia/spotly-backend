<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;

class ApiMessage
{
    public static function success(string $message, mixed $data, int $status = 200): JsonResponse
    {
        return response()->json([
            'status'  => 'success',
            'message' => $message,
            'data'    => $data,
        ], $status);
    }

    public static function error(string $message, mixed $errors, int $status = 400): JsonResponse
    {
        return response()->json([
            'status'  => 'error',
            'message' => $message,
            'errors'  => $errors,
        ], $status);
    }
}