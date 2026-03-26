<?php

namespace App\Http\Controllers;

use App\Http\Requests\AttendanceRequest;
use App\Services\AttendanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function __construct(
        private AttendanceService $attendanceService
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['employee_id', 'date_from', 'date_to', 'status']);
        $records = $this->attendanceService->getAll($filters);
        $employees = $this->attendanceService->getActiveEmployees();

        return view('attendance.index', compact('records', 'employees'));
    }

    public function create(): View
    {
        $employees = $this->attendanceService->getActiveEmployees();

        return view('attendance.create', compact('employees'));
    }

    public function store(AttendanceRequest $request): RedirectResponse
    {
        $existingRecord = $this->attendanceService->getByEmployeeAndDate(
            $request->employee_id,
            $request->date
        );

        if ($existingRecord) {
            return redirect()->back()->with('error', 'Ya existe un registro de asistencia para este empleado en la fecha seleccionada.');
        }

        $this->attendanceService->create($request->validated());

        return redirect()->route('attendance.index')->with('success', 'Registro de asistencia creado correctamente.');
    }

    public function edit(int $id): View
    {
        $record = $this->attendanceService->getById($id);
        $employees = $this->attendanceService->getActiveEmployees();

        return view('attendance.edit', compact('record', 'employees'));
    }

    public function update(AttendanceRequest $request, int $id): RedirectResponse
    {
        $record = $this->attendanceService->update($id, $request->validated());

        if (! $record) {
            return redirect()->route('attendance.index')->with('error', 'Registro no encontrado.');
        }

        return redirect()->route('attendance.index')->with('success', 'Registro de asistencia actualizado correctamente.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $deleted = $this->attendanceService->delete($id);

        if (! $deleted) {
            return redirect()->route('attendance.index')->with('error', 'Registro no encontrado.');
        }

        return redirect()->route('attendance.index')->with('success', 'Registro de asistencia eliminado correctamente.');
    }
}
