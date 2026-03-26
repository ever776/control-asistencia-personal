<?php

namespace App\Services;

use App\Models\AttendanceRecord;
use App\Models\Employee;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ReportService
{
    public function getAttendanceReport(array $filters = [])
    {
        $query = AttendanceRecord::with('employee');

        if (isset($filters['employee_id']) && $filters['employee_id']) {
            $query->where('employee_id', $filters['employee_id']);
        }

        if (isset($filters['department']) && $filters['department']) {
            $query->whereHas('employee', function ($q) use ($filters) {
                $q->where('department', $filters['department']);
            });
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

        return $query->orderBy('date', 'desc')->orderBy('employee_id')->paginate(15);
    }

    public function getAttendanceReportForExport(array $filters = [])
    {
        $query = AttendanceRecord::with('employee');

        if (isset($filters['employee_id']) && $filters['employee_id']) {
            $query->where('employee_id', $filters['employee_id']);
        }

        if (isset($filters['department']) && $filters['department']) {
            $query->whereHas('employee', function ($q) use ($filters) {
                $q->where('department', $filters['department']);
            });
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

        return $query->orderBy('date', 'desc')->orderBy('employee_id')->get();
    }

    public function getSummaryStats(array $filters = []): array
    {
        $query = AttendanceRecord::query();

        if (isset($filters['date_from']) && $filters['date_from']) {
            $query->where('date', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to']) && $filters['date_to']) {
            $query->where('date', '<=', $filters['date_to']);
        }

        return [
            'total' => (clone $query)->count(),
            'present' => (clone $query)->where('status', 'presente')->count(),
            'absent' => (clone $query)->where('status', 'ausente')->count(),
            'late' => (clone $query)->where('status', 'tardanza')->count(),
            'permission' => (clone $query)->where('status', 'permiso')->count(),
        ];
    }

    public function getDailyStats(int $days = 30): array
    {
        $stats = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $dayOfWeek = now()->subDays($i)->dayOfWeek;

            if ($dayOfWeek == 0 || $dayOfWeek == 6) {
                continue;
            }

            $present = AttendanceRecord::where('date', $date)->where('status', 'presente')->count();
            $absent = AttendanceRecord::where('date', $date)->where('status', 'ausente')->count();
            $late = AttendanceRecord::where('date', $date)->where('status', 'tardanza')->count();
            $permission = AttendanceRecord::where('date', $date)->where('status', 'permiso')->count();

            $stats[] = [
                'date' => now()->subDays($i)->format('d/m'),
                'present' => $present,
                'absent' => $absent,
                'late' => $late,
                'permission' => $permission,
            ];
        }

        return $stats;
    }

    public function exportToExcel(array $filters = [])
    {
        $records = $this->getAttendanceReportForExport($filters);

        return new class($records) implements FromCollection, WithHeadings
        {
            private $records;

            public function __construct($records)
            {
                $this->records = $records;
            }

            public function collection()
            {
                return $this->records->map(function ($record) {
                    return [
                        'Fecha' => $record->date->format('d/m/Y'),
                        'Empleado' => $record->employee->name,
                        'Departamento' => $record->employee->department,
                        'Entrada' => $record->entry_time ?? '-',
                        'Salida' => $record->exit_time ?? '-',
                        'Estado' => ucfirst($record->status ?? 'Sin registrar'),
                        'Observaciones' => $record->observations ?? '-',
                    ];
                });
            }

            public function headings(): array
            {
                return ['Fecha', 'Empleado', 'Departamento', 'Entrada', 'Salida', 'Estado', 'Observaciones'];
            }
        };
    }

    public function exportToPdf(array $filters = [])
    {
        $records = $this->getAttendanceReportForExport($filters);
        $stats = $this->getSummaryStats($filters);

        $pdf = Pdf::loadView('reports.attendance-pdf', compact('records', 'stats', 'filters'));

        return $pdf->stream('reporte-asistencia.pdf');
    }

    public function getDepartments(): array
    {
        return Employee::distinct()
            ->pluck('department')
            ->sort()
            ->toArray();
    }

    public function getActiveEmployees(): Collection
    {
        return Employee::where('status', 'active')->orderBy('name')->get();
    }
}
