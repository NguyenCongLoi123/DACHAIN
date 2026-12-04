<?php

namespace App\Repositories;

use App\Models\HocVien;

class HocVienRepository
{
    /**
     * Get all students with their blockchain wallet.
     */
    public function all()
    {
        return HocVien::with(['viHocVien'])
            ->orderBy('id', 'desc')
            ->get();
    }

    /**
     * Find a student by ID.
     */
    public function find(int $id)
    {
        return HocVien::with(['viHocVien'])->findOrFail($id);
    }

    /**
     * Create a new student.
     */
    public function create(array $data): HocVien
    {
        return HocVien::create($data);
    }

    /**
     * Update student record.
     */
    public function update(int $id, array $data): HocVien
    {
        $hocVien = HocVien::findOrFail($id);
        $hocVien->update($data);
        return $hocVien;
    }

    /**
     * Hard delete student record.
     */
    public function delete(int $id): bool
    {
        $hocVien = HocVien::findOrFail($id);
        return $hocVien->forceDelete();
    }
}
