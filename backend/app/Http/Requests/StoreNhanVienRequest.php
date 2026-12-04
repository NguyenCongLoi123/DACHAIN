<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNhanVienRequest extends FormRequest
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
            'ho_va_ten'  => 'required|string|max:100',
            'id_chuc_vu' => 'required|integer|exists:chuc_vus,id',
            'email'      => 'required|string|email|max:255|unique:nhan_viens,email',
            'mat_khau'   => 'nullable|string|min:6',
            'sdt'        => 'required|string|size:10',
            'dia_chi'    => 'required|string|max:255',
            'hinh_anh'   => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'trang_thai' => 'required|integer|in:0,1',
        ];
    }

    /**
     * Get custom validation messages.
     */
    public function messages(): array
    {
        return [
            'ho_va_ten.required'  => 'Họ và tên không được để trống.',
            'ho_va_ten.max'       => 'Họ và tên không quá 100 ký tự.',
            'id_chuc_vu.required' => 'Chức vụ không được để trống.',
            'id_chuc_vu.integer'  => 'Chức vụ phải là số nguyên.',
            'id_chuc_vu.exists'   => 'Chức vụ không tồn tại trong hệ thống.',
            'email.required'      => 'Email không được để trống.',
            'email.email'         => 'Email không đúng định dạng.',
            'email.unique'        => 'Email này đã được sử dụng.',
            'mat_khau.required'   => 'Mật khẩu không được để trống.',
            'mat_khau.min'        => 'Mật khẩu phải từ 6 ký tự trở lên.',
            'sdt.required'        => 'Số điện thoại không được để trống.',
            'sdt.size'            => 'Số điện thoại phải có đúng 10 số.',
            'dia_chi.required'    => 'Địa chỉ không được để trống.',
            'dia_chi.max'         => 'Địa chỉ không quá 255 ký tự.',
            'trang_thai.required' => 'Trạng thái không được để trống.',
            'trang_thai.in'       => 'Trạng thái không hợp lệ.',
        ];
    }
}
