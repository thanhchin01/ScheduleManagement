<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as RoutingController;

class Controller extends RoutingController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * Thành công response chuẩn Senior
     */
    protected function success($data = [], $message = 'Thao tác thành công', $code = 200)
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data
        ], $code);
    }

    /**
     * Thất bại response chuẩn Senior
     */
    protected function error($message = 'Có lỗi xảy ra', $code = 400, $errors = [])
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
            'errors' => $errors
        ], $code);
    }
}
