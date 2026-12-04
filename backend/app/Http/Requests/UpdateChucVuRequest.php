<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateChucVuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');
        return [
            'ten_chuc_vu' => 'required|string|max:100|unique:chuc_vus,ten_chuc_vu,' . $id,
            'trang_thai'  => 'nullable|integer|in:0,1',
        ];
    }

    public function messages(): array
    {
        return [
            'ten_chuc_vu.required' => 'Tên chức vụ không được để trống.',
            'ten_chuc_vu.max'      => 'Tên chức vụ không quá 100 ký tự.',
            'ten_chuc_vu.unique'   => 'Tên chức vụ đã tồn tại trong hệ thống.',
        ];
    }
}
