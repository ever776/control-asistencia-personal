<?php

namespace App\Services;

use App\Models\AttendanceRecord;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class AttendanceService
{
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = AttendanceRecord::with('employee');

        if (isset($filters['employee_id']) && $filters['employee_id']) {
            $query->where('employee_id', $filters['employee_id']);
        }

        if (isset($filters['date_from']) && $filters['date_from']) {
            $query->where('date', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to']) && $filters['date_to']) {
            $query->where('date', '<=', $filters['date_to']);
        }

        if (isset($filters['status']) && $filters['status']) {
            $query->where('status', $filters['status']);
        }

        return $query->orderByDesc('date')->orderByDesc('created_at')->paginate(15);
    }

    public function getById(int $id): ?AttendanceRecord
    {
        return AttendanceRecord::with('employee')->find($id);
    }

    public function getByEmployeeAndDate(int $employeeId, string $date): ?AttendanceRecord
    {
        return AttendanceRecord::where('employee_id', $employeeId)
            ->where('date', $date)
            ->first();
    }

    public function create(array $data): AttendanceRecord
    {
        return AttendanceRecord::create($data);
    }

    public function update(int $id, array $data): ?AttendanceRecord
    {
        $record = AttendanceRecord::find($id);

        if (! $record) {
            return null;
        }

        $record->update($data);

        return $record->fresh();
    }

    public function delete(int $id): bool
    {
        $record = AttendanceRecord::find($id);

        if (! $record) {
            return false;
        }

        return $record->delete();
    }

    public function getTodayStats(): array
    {
        $today = now()->toDateString();

        $total = AttendanceRecord::where('date', $today)->count();
        $present = AttendanceRecord::where('date', $today)->where('status', 'presente')->count();
        $absent = AttendanceRecord::where('date', $today)->where('status', 'ausente')->count();
        $late = AttendanceRecord::where('date', $today)->where('status', 'tardanza')->count();
        $permission = AttendanceRecord::where('date', $today)->where('status', 'permiso')->count();

        return [
            'total' => $total,
            'present' => $present,
            'absent' => $absent,
            'late' => $late,
            'permission' => $permission,
        ];
    }

    public function getActiveEmployees(): Collection
    {
        return Employee::where('status', 'active')->orderBy('name')->get();
    }
}
