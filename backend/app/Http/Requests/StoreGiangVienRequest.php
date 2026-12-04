<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGiangVienRequest extends FormRequest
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
            'ho_va_ten'   => 'required|string|max:100',
            'email'       => 'required|string|email|max:255|unique:giang_viens,email',
            'mat_khau'    => 'required|string|min:6',
            'kinh_nghiem' => 'required|integer|min:0',
            'sdt'         => 'required|string|size:10',
            'dia_chi'     => 'required|string|max:255',
            'hinh_anh'    => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'trang_thai'  => 'required|integer|in:0,1',
        ];
    }

    /**
     * Get custom validation messages.
     */
    public function messages(): array
    {
        return [
            'ho_va_ten.required'   => 'Họ và tên không được để trống.',
            'ho_va_ten.max'        => 'Họ và tên không quá 100 ký tự.',
            'email.required'       => 'Email không được để trống.',
            'email.email'          => 'Email không đúng định dạng.',
            'email.unique'         => 'Email này đã được sử dụng.',
            'mat_khau.required'    => 'Mật khẩu không được để trống.',
            'mat_khau.min'         => 'Mật khẩu phải từ 6 ký tự trở lên.',
            'kinh_nghiem.required' => 'Kinh nghiệm không được để trống.',
            'kinh_nghiem.integer'  => 'Kinh nghiệm phải là số nguyên.',
            'kinh_nghiem.min'      => 'Kinh nghiệm không được nhỏ hơn 0.',
            'sdt.required'         => 'Số điện thoại không được để trống.',
            'sdt.size'             => 'Số điện thoại phải có đúng 10 số.',
            'dia_chi.required'     => 'Địa chỉ không được để trống.',
            'dia_chi.max'          => 'Địa chỉ không quá 255 ký tự.',
            'trang_thai.required'  => 'Trạng thái không được để trống.',
            'trang_thai.in'        => 'Trạng thái không hợp lệ.',
        ];
    }
}
