<?php

namespace App\Services;

use App\Models\Department;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class DepartmentService
{
    public function paginate(): LengthAwarePaginator
    {
        return Department::withCount('employees')->latest()->paginate(10);
    }

    public function create(array $data): Department
    {
        return Department::create($data);
    }

    public function update(Department $department, array $data): Department
    {
        $department->update($data);
        return $department->refresh();
    }

    public function delete(Department $department): bool
    {
        if ($department->employees()->exists()) {
            return false;
        }
        $department->delete();
        return true;
    }
}
