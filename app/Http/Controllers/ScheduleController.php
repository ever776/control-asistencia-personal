<?php

namespace App\Http\Controllers;

use App\Http\Requests\ScheduleRequest;
use App\Services\ScheduleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function __construct(
        private ScheduleService $scheduleService
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['type', 'is_active']);
        $schedules = $this->scheduleService->getAll($filters);

        return view('schedules.index', compact('schedules'));
    }

    public function create(): View
    {
        return view('schedules.create');
    }

    public function store(ScheduleRequest $request): RedirectResponse
    {
        $this->scheduleService->create($request->validated());

        return redirect()->route('schedules.index')->with('success', 'Horario creado correctamente.');
    }

    public function show(int $id): View
    {
        $schedule = $this->scheduleService->getById($id);

        return view('schedules.show', compact('schedule'));
    }

    public function edit(int $id): View
    {
        $schedule = $this->scheduleService->getById($id);

        return view('schedules.edit', compact('schedule'));
    }

    public function update(ScheduleRequest $request, int $id): RedirectResponse
    {
        $schedule = $this->scheduleService->update($id, $request->validated());

        if (! $schedule) {
            return redirect()->route('schedules.index')->with('error', 'Horario no encontrado.');
        }

        return redirect()->route('schedules.index')->with('success', 'Horario actualizado correctamente.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $deleted = $this->scheduleService->delete($id);

        if (! $deleted) {
            return redirect()->route('schedules.index')->with('error', 'Horario no encontrado.');
        }

        return redirect()->route('schedules.index')->with('success', 'Horario eliminado correctamente.');
    }
}
