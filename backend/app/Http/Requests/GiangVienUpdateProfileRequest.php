<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GiangVienUpdateProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'ho_va_ten'    => 'required|string|max:100',
            'sdt'          => 'required|string|size:10',
            'dia_chi'      => 'required|string|max:255',
            'hinh_anh'     => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];
    }

    /**
     * Get the validation messages.
     */
    public function messages(): array
    {
        return [
            'ho_va_ten.required' => 'Họ và tên không được để trống.',
            'ho_va_ten.string'   => 'Họ và tên phải là chuỗi ký tự.',
            'ho_va_ten.max'      => 'Họ và tên không quá 100 ký tự.',
            'sdt.required'       => 'Số điện thoại không được để trống.',
            'sdt.size'           => 'Số điện thoại phải có 10 chữ số.',
            'dia_chi.required'   => 'Địa chỉ không được để trống.',
            'dia_chi.max'        => 'Địa chỉ không quá 255 ký tự.',
            'hinh_anh.image'     => 'File tải lên phải là hình ảnh.',
            'hinh_anh.mimes'     => 'Hình ảnh phải thuộc định dạng jpeg, png, jpg, gif, svg.',
            'hinh_anh.max'       => 'Hình ảnh dung lượng không được quá 2MB.',
        ];
    }
}
