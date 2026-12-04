<?php

namespace App\Http\Controllers;

use App\Models\ChucNang;
use Illuminate\Http\JsonResponse;

class ChucNangController extends Controller
{
    public function getDataChucNang(): JsonResponse
    {
        $data = ChucNang::all();
        return response()->json([
            'status' => true,
            'message' => 'Lấy dữ liệu chức năng thành công',
            'data' => $data,
        ]);
    }
}
