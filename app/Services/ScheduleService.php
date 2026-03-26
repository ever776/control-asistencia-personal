<?php

namespace App\Services;

use App\Models\Schedule;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ScheduleService
{
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = Schedule::query();

        if (isset($filters['type']) && $filters['type']) {
            $query->where('type', $filters['type']);
        }

        if (isset($filters['is_active']) && $filters['is_active'] !== null) {
            $query->where('is_active', $filters['is_active'] === 'true');
        }

        return $query->orderBy('name')->paginate(10);
    }

    public function getById(int $id): ?Schedule
    {
        return Schedule::with('rotations')->find($id);
    }

    public function create(array $data): Schedule
    {
        return Schedule::create($data);
    }

    public function update(int $id, array $data): ?Schedule
    {
        $schedule = Schedule::find($id);

        if (! $schedule) {
            return null;
        }

        $schedule->update($data);

        return $schedule->fresh();
    }

    public function delete(int $id): bool
    {
        $schedule = Schedule::find($id);

        if (! $schedule) {
            return false;
        }

        return $schedule->delete();
    }

    public function getActive(): Collection
    {
        return Schedule::where('is_active', true)->orderBy('name')->get();
    }
}
