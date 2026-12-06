<?php

namespace App\Helpers;

class ResponseHelper
{
    public static function jsonResponse($status = true, $message = null, $data = null, $code = 200)
    {
        return response()->json([
            'status' => $status,
            'message' => $message,
            'data' => $data
        ], $code);
    }
}