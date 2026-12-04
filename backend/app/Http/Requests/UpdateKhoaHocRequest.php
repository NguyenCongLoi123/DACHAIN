<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKhoaHocRequest extends FormRequest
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
            'id_danh_muc'        => 'required|string|exists:danh_mucs,id_danh_muc',
            'ten_khoa'           => 'required|string|max:255',
            'id_giang_vien'      => 'required|integer|exists:giang_viens,id',
            'ngay_bat_dau'       => 'required|date',
            'ngay_ket_thuc'      => 'nullable|date',
            'thoi_luong'         => 'required|integer|min:1',
            'so_buoi'            => 'required|integer|min:1',
            'so_cho_toi_da'      => 'required|integer|min:1',
            'gia_goc'            => 'required|numeric|min:0',
            'phan_tram_uu_dai'   => 'nullable|numeric|between:0,100',
            'mo_ta'              => 'nullable|string',
            'gioi_thieu_khoa_hoc'=> 'nullable|string',
            'hinh_anh'           => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'trang_thai'         => 'required|integer|in:0,1,2,3',
            'thu_trong_tuan'     => 'required|array',
            'thu_trong_tuan.*'   => 'integer|between:2,8',
            'gio_bat_dau'        => 'required|string',
            'gio_ket_thuc'       => 'required|string',
            'lo_trinh_hocs'      => 'nullable|array',
            'lo_trinh_hocs.*.ten_lo_trinh'       => 'required|string|max:255',
            'lo_trinh_hocs.*.so_thu_tu_lo_trinh' => 'required|integer|min:1',
            'lo_trinh_hocs.*.mo_ta'              => 'nullable|string',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'id_danh_muc.required'        => 'Danh mục không được để trống.',
            'id_danh_muc.exists'          => 'Danh mục không tồn tại.',
            'ten_khoa.required'           => 'Tên khóa học không được để trống.',
            'ten_khoa.max'                => 'Tên khóa học không vượt quá 255 ký tự.',
            'id_giang_vien.required'      => 'Giảng viên không được để trống.',
            'id_giang_vien.exists'        => 'Giảng viên không tồn tại.',
            'ngay_bat_dau.required'       => 'Ngày bắt đầu không được để trống.',
            'ngay_bat_dau.date'           => 'Ngày bắt đầu không đúng định dạng.',
            'ngay_ket_thuc.required'      => 'Ngày kết thúc không được để trống.',
            'ngay_ket_thuc.date'          => 'Ngày kết thúc không đúng định dạng.',
            'ngay_ket_thuc.after'         => 'Ngày kết thúc phải lớn hơn ngày bắt đầu.',
            'thoi_luong.required'         => 'Thời lượng không được để trống.',
            'thoi_luong.integer'          => 'Thời lượng phải là số nguyên.',
            'thoi_luong.min'              => 'Thời lượng phải tối thiểu là 1 giờ.',
            'so_buoi.required'            => 'Số buổi không được để trống.',
            'so_buoi.integer'             => 'Số buổi phải là số nguyên.',
            'so_buoi.min'                 => 'Số buổi phải tối thiểu là 1.',
            'so_cho_toi_da.required'      => 'Số chỗ tối đa không được để trống.',
            'so_cho_toi_da.integer'       => 'Số chỗ tối đa phải là số nguyên.',
            'so_cho_toi_da.min'           => 'Số chỗ tối đa phải tối thiểu là 1.',
            'gia_goc.required'            => 'Giá gốc không được để trống.',
            'gia_goc.numeric'             => 'Giá gốc phải là số.',
            'gia_goc.min'                 => 'Giá gốc không được nhỏ hơn 0.',
            'phan_tram_uu_dai.numeric'    => 'Phần trăm ưu đãi phải là số.',
            'phan_tram_uu_dai.between'    => 'Phần trăm ưu đãi phải nằm trong khoảng 0 đến 100.',
            'trang_thai.required'         => 'Trạng thái không được để trống.',
            'trang_thai.in'               => 'Trạng thái không hợp lệ.',
            'thu_trong_tuan.required'     => 'Thứ học trong tuần không được để trống.',
            'thu_trong_tuan.array'        => 'Thứ học trong tuần phải là dạng mảng.',
            'gio_bat_dau.required'        => 'Giờ bắt đầu không được để trống.',
            'gio_ket_thuc.required'       => 'Giờ kết thúc không được để trống.',
            'lo_trinh_hocs.*.ten_lo_trinh.required'       => 'Tên chặng lộ trình không được để trống.',
            'lo_trinh_hocs.*.so_thu_tu_lo_trinh.required' => 'Số thứ tự chặng không được để trống.',
        ];
    }
}
