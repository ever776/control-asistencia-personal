<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeRequest;
use App\Models\Schedule;
use App\Services\EmployeeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function __construct(
        private EmployeeService $employeeService
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'department', 'status', 'schedule_id']);
        $employees = $this->employeeService->getAll($filters);
        $departments = $this->employeeService->getDepartments();
        $schedules = Schedule::where('is_active', true)->orderBy('name')->get();

        return view('employees.index', compact('employees', 'departments', 'schedules'));
    }

    public function create(): View
    {
        $schedules = Schedule::where('is_active', true)->orderBy('name')->get();

        return view('employees.create', compact('schedules'));
    }

    public function store(EmployeeRequest $request): RedirectResponse
    {
        $this->employeeService->create($request->validated());

        return redirect()->route('employees.index')->with('success', 'Empleado creado correctamente.');
    }

    public function show(int $id): View
    {
        $employee = $this->employeeService->getById($id);

        return view('employees.show', compact('employee'));
    }

    public function edit(int $id): View
    {
        $employee = $this->employeeService->getById($id);
        $schedules = Schedule::where('is_active', true)->orderBy('name')->get();

        return view('employees.edit', compact('employee', 'schedules'));
    }

    public function update(EmployeeRequest $request, int $id): RedirectResponse
    {
        $employee = $this->employeeService->update($id, $request->validated());

        if (! $employee) {
            return redirect()->route('employees.index')->with('error', 'Empleado no encontrado.');
        }

        return redirect()->route('employees.index')->with('success', 'Empleado actualizado correctamente.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $deleted = $this->employeeService->delete($id);

        if (! $deleted) {
            return redirect()->route('employees.index')->with('error', 'Empleado no encontrado.');
        }

        return redirect()->route('employees.index')->with('success', 'Empleado eliminado correctamente.');
    }
}
