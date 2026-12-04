<?php

namespace App\Repositories;

use App\Models\GiangVien;

class GiangVienRepository
{
    /**
     * Get all instructors.
     */
    public function all()
    {
        return GiangVien::orderBy('id', 'desc')->get();
    }

    /**
     * Find an instructor by ID.
     */
    public function find(int $id)
    {
        return GiangVien::findOrFail($id);
    }

    /**
     * Create a new instructor.
     */
    public function create(array $data): GiangVien
    {
        return GiangVien::create($data);
    }

    /**
     * Update instructor record.
     */
    public function update(int $id, array $data): GiangVien
    {
        $giangVien = GiangVien::findOrFail($id);
        $giangVien->update($data);
        return $giangVien;
    }

    /**
     * Hard delete instructor record.
     */
    public function delete(int $id): bool
    {
        $giangVien = GiangVien::findOrFail($id);
        return $giangVien->forceDelete();
    }
}
