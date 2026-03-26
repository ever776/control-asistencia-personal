<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $today = now()->toDateString();
        $startOfWeek = now()->startOfWeek()->toDateString();
        $endOfWeek = now()->endOfWeek()->toDateString();
        $startOfMonth = now()->startOfMonth()->toDateString();
        $endOfMonth = now()->endOfMonth()->toDateString();

        $stats = [
            'today' => $this->getStats($today, $today),
            'week' => $this->getStats($startOfWeek, $endOfWeek),
            'month' => $this->getStats($startOfMonth, $endOfMonth),
        ];

        $dailyStats = $this->getDailyStats(30);

        $recentRecords = AttendanceRecord::with('employee')
            ->orderByDesc('date')
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        $totalEmployees = Employee::where('status', 'active')->count();

        return view('dashboard', compact('stats', 'dailyStats', 'recentRecords', 'totalEmployees'));
    }

    private function getStats(string $dateFrom, string $dateTo): array
    {
        $query = AttendanceRecord::where('date', '>=', $dateFrom)->where('date', '<=', $dateTo);

        return [
            'total' => (clone $query)->count(),
            'present' => (clone $query)->where('status', 'presente')->count(),
            'absent' => (clone $query)->where('status', 'ausente')->count(),
            'late' => (clone $query)->where('status', 'tardanza')->count(),
            'permission' => (clone $query)->where('status', 'permiso')->count(),
        ];
    }

    private function getDailyStats(int $days = 30): array
    {
        $stats = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $dayOfWeek = now()->subDays($i)->dayOfWeek;

            if ($dayOfWeek == 0 || $dayOfWeek == 6) {
                continue;
            }

            $present = AttendanceRecord::where('date', $date)->where('status', 'presente')->count();
            $late = AttendanceRecord::where('date', $date)->where('status', 'tardanza')->count();

            $stats['labels'][] = now()->subDays($i)->format('d/m');
            $stats['present'][] = $present;
            $stats['late'][] = $late;
        }

        return $stats;
    }
}
