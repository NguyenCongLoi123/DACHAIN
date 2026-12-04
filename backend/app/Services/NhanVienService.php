<?php

namespace App\Services;

use App\Repositories\NhanVienRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class NhanVienService
{
    protected $nhanVienRepository;

    public function __construct(NhanVienRepository $nhanVienRepository)
    {
        $this->nhanVienRepository = $nhanVienRepository;
    }

    /**
     * Get all staff members.
     */
    public function getAllStaff()
    {
        return $this->nhanVienRepository->all();
    }

    /**
     * Create a new staff member.
     */
    public function createStaff(array $data)
    {
        return DB::transaction(function () use ($data) {
            if (!empty($data['mat_khau'])) {
                $data['mat_khau'] = Hash::make($data['mat_khau']);
            }
            return $this->nhanVienRepository->create($data);
        });
    }

    /**
     * Update a staff member.
     */
    public function updateStaff(int $id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            if (!empty($data['mat_khau'])) {
                $data['mat_khau'] = Hash::make($data['mat_khau']);
            } else {
                unset($data['mat_khau']);
            }
            return $this->nhanVienRepository->update($id, $data);
        });
    }

    /**
     * Delete a staff member.
     */
    public function deleteStaff(int $id)
    {
        return DB::transaction(function () use ($id) {
            return $this->nhanVienRepository->delete($id);
        });
    }
}
