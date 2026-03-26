<?php

namespace App\Services;

use App\Models\Employee;
use Illuminate\Pagination\LengthAwarePaginator;

class EmployeeService
{
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = Employee::with('schedule');

        if (isset($filters['search']) && $filters['search']) {
            $query->where('name', 'like', '%'.$filters['search'].'%')
                ->orWhere('document', 'like', '%'.$filters['search'].'%')
                ->orWhere('department', 'like', '%'.$filters['search'].'%');
        }

        if (isset($filters['department']) && $filters['department']) {
            $query->where('department', $filters['department']);
        }

        if (isset($filters['status']) && $filters['status']) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['schedule_id']) && $filters['schedule_id']) {
            $query->where('schedule_id', $filters['schedule_id']);
        }

        return $query->orderBy('name')->paginate(10);
    }

    public function getById(int $id): ?Employee
    {
        return Employee::with('schedule')->find($id);
    }

    public function create(array $data): Employee
    {
        return Employee::create($data);
    }

    public function update(int $id, array $data): ?Employee
    {
        $employee = Employee::find($id);

        if (! $employee) {
            return null;
        }

        $employee->update($data);

        return $employee->fresh();
    }

    public function delete(int $id): bool
    {
        $employee = Employee::find($id);

        if (! $employee) {
            return false;
        }

        return $employee->delete();
    }

    public function getDepartments(): array
    {
        return Employee::distinct()
            ->pluck('department')
            ->sort()
            ->toArray();
    }
}
