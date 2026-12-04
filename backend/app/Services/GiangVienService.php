<?php

namespace App\Services;

use App\Repositories\GiangVienRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class GiangVienService
{
    protected $giangVienRepository;

    public function __construct(GiangVienRepository $giangVienRepository)
    {
        $this->giangVienRepository = $giangVienRepository;
    }

    /**
     * Get all instructors.
     */
    public function getAllInstructors()
    {
        return $this->giangVienRepository->all();
    }

    /**
     * Create a new instructor.
     */
    public function createInstructor(array $data)
    {
        return DB::transaction(function () use ($data) {
            if (!empty($data['mat_khau'])) {
                $data['mat_khau'] = Hash::make($data['mat_khau']);
            }
            return $this->giangVienRepository->create($data);
        });
    }

    /**
     * Update an instructor.
     */
    public function updateInstructor(int $id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            if (!empty($data['mat_khau'])) {
                $data['mat_khau'] = Hash::make($data['mat_khau']);
            } else {
                unset($data['mat_khau']);
            }
            return $this->giangVienRepository->update($id, $data);
        });
    }

    /**
     * Delete an instructor.
     */
    public function deleteInstructor(int $id)
    {
        return DB::transaction(function () use ($id) {
            return $this->giangVienRepository->delete($id);
        });
    }
}
