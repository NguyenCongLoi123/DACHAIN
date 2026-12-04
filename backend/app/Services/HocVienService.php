<?php

namespace App\Services;

use App\Repositories\HocVienRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class HocVienService
{
    protected $hocVienRepository;

    public function __construct(HocVienRepository $hocVienRepository)
    {
        $this->hocVienRepository = $hocVienRepository;
    }

    /**
     * Get all students.
     */
    public function getAllStudents()
    {
        return $this->hocVienRepository->all();
    }

    /**
     * Create a new student (hashes password).
     */
    public function createStudent(array $data)
    {
        return DB::transaction(function () use ($data) {
            if (!empty($data['mat_khau'])) {
                $data['mat_khau'] = Hash::make($data['mat_khau']);
            }
            return $this->hocVienRepository->create($data);
        });
    }

    /**
     * Update a student (hashes password if changed).
     */
    public function updateStudent(int $id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            if (!empty($data['mat_khau'])) {
                $data['mat_khau'] = Hash::make($data['mat_khau']);
            } else {
                unset($data['mat_khau']);
            }
            return $this->hocVienRepository->update($id, $data);
        });
    }

    /**
     * Delete student.
     */
    public function deleteStudent(int $id)
    {
        return DB::transaction(function () use ($id) {
            return $this->hocVienRepository->delete($id);
        });
    }
}
