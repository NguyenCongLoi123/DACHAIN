<?php

namespace App\Repositories;

use App\Models\NhanVien;

class NhanVienRepository
{
    /**
     * Get all staff members with position details.
     */
    public function all()
    {
        return NhanVien::with(['chucVu'])
            ->orderBy('id', 'desc')
            ->get();
    }

    /**
     * Find a staff member by ID.
     */
    public function find(int $id)
    {
        return NhanVien::with(['chucVu'])->findOrFail($id);
    }

    /**
     * Create a new staff member.
     */
    public function create(array $data): NhanVien
    {
        return NhanVien::create($data);
    }

    /**
     * Update staff record.
     */
    public function update(int $id, array $data): NhanVien
    {
        $nhanVien = NhanVien::findOrFail($id);
        $nhanVien->update($data);
        return $nhanVien;
    }

    /**
     * Hard delete staff record.
     */
    public function delete(int $id): bool
    {
        $nhanVien = NhanVien::findOrFail($id);
        return $nhanVien->forceDelete();
    }
}
