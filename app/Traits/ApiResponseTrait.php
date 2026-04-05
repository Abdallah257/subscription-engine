<?php
namespace App\Traits;

trait ApiResponseTrait
{
    public function apiResponse($data = null, $message = null, $status = 200)
    {
        return response()->json([
            'data'    => $data,
            'message' => $message,
            'status'  => $status,
        ], $status);
    }

    public function notFoundResponse($message = '! لا توجد بيانات', $status = 404)
    {
        return response()->json([
            'data'    => null,
            'message' => $message,
            'status'  => $status,
        ], $status);
    }

    public function apiResponseError($data = null, $message = 'Error', $status = 400)
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'data'    => $data,
        ], $status);
    }
}
