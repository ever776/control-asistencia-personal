<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function __construct(
        private ReportService $reportService
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['employee_id', 'department', 'date_from', 'date_to', 'status']);

        $records = $this->reportService->getAttendanceReport($filters);
        $stats = $this->reportService->getSummaryStats($filters);
        $employees = $this->reportService->getActiveEmployees();
        $departments = $this->reportService->getDepartments();

        return view('reports.index', compact('records', 'stats', 'employees', 'departments', 'filters'));
    }

    public function exportExcel(Request $request)
    {
        $filters = $request->only(['employee_id', 'department', 'date_from', 'date_to', 'status']);

        $export = $this->reportService->exportToExcel($filters);

        return Excel::download($export, 'reporte-asistencia-'.now()->format('Y-m-d').'.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $filters = $request->only(['employee_id', 'department', 'date_from', 'date_to', 'status']);

        return $this->reportService->exportToPdf($filters);
    }
}
