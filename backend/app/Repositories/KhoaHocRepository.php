<?php

namespace App\Repositories;

use App\Models\KhoaHoc;
use App\Models\LoTrinhHoc;

class KhoaHocRepository
{
    /**
     * Get all courses with their instructor.
     */
    public function all()
    {
        return KhoaHoc::with(['giangVien'])
            ->orderBy('id', 'desc')
            ->get();
    }

    /**
     * Find a course by ID.
     */
    public function find(int $id)
    {
        return KhoaHoc::with(['giangVien'])->findOrFail($id);
    }

    /**
     * Create a new course record.
     */
    public function create(array $data): KhoaHoc
    {
        return KhoaHoc::create($data);
    }

    /**
     * Update an existing course record.
     */
    public function update(int $id, array $data): KhoaHoc
    {
        $khoaHoc = KhoaHoc::findOrFail($id);
        $khoaHoc->update($data);
        return $khoaHoc;
    }

    /**
     * Hard delete a course record.
     */
    public function delete(int $id): bool
    {
        $khoaHoc = KhoaHoc::findOrFail($id);
        \App\Models\BuoiHoc::where('id_khoa_hoc', $khoaHoc->id_khoa)->forceDelete();
        LoTrinhHoc::where('id_khoa_hoc', $khoaHoc->id_khoa)->forceDelete();
        return $khoaHoc->forceDelete();
    }

    /**
     * Sync roadmaps for a course.
     */
    public function syncLoTrinh(string $idKhoa, array $loTrinhData): void
    {
        // Xóa lộ trình cũ của khóa học (xóa mềm/cứng tùy cấu hình model, soft deletes được dùng ở model này)
        LoTrinhHoc::where('id_khoa_hoc', $idKhoa)->delete();

        // Tạo lộ trình mới
        foreach ($loTrinhData as $step) {
            LoTrinhHoc::create([
                'id_khoa_hoc'        => $idKhoa,
                'ten_lo_trinh'       => $step['ten_lo_trinh'],
                'so_thu_tu_lo_trinh' => $step['so_thu_tu_lo_trinh'],
                'mo_ta'              => $step['mo_ta'] ?? null,
            ]);
        }
    }
}
