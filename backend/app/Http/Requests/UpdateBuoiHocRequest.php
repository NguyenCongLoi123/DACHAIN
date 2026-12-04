<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBuoiHocRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ngay_hoc'     => 'required|date',
            'gio_bat_dau'  => 'required|string',
            'gio_ket_thuc' => 'required|string',
            'trang_thai'   => 'required|integer|in:0,1',
        ];
    }

    public function messages(): array
    {
        return [
            'ngay_hoc.required'     => 'Ngày học không được để trống.',
            'ngay_hoc.date'         => 'Ngày học không đúng định dạng.',
            'gio_bat_dau.required'  => 'Giờ bắt đầu không được để trống.',
            'gio_ket_thuc.required' => 'Giờ kết thúc không được để trống.',
            'trang_thai.required'   => 'Trạng thái không được để trống.',
            'trang_thai.in'         => 'Trạng thái không hợp lệ.',
        ];
    }
}
