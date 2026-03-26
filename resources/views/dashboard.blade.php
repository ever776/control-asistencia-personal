<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stats Cards - Hoy -->
            <div class="mb-8">
                <h3 class="text-lg font-medium text-gray-700 dark:text-gray-300 mb-4">Hoy</h3>
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg p-4">
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Registros</div>
                        <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $stats['today']['total'] }}</div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg p-4">
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Presentes</div>
                        <div class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $stats['today']['present'] }}</div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg p-4">
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Ausentes</div>
                        <div class="text-2xl font-bold text-red-600 dark:text-red-400">{{ $stats['today']['absent'] }}</div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg p-4">
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Tardanzas</div>
                        <div class="text-2xl font-bold text-yellow-600 dark:text-yellow-400">{{ $stats['today']['late'] }}</div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg p-4">
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Permisos</div>
                        <div class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $stats['today']['permission'] }}</div>
                    </div>
                </div>
            </div>

            <!-- Stats Cards - Esta Semana -->
            <div class="mb-8">
                <h3 class="text-lg font-medium text-gray-700 dark:text-gray-300 mb-4">Esta Semana</h3>
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg p-4">
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Registros</div>
                        <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $stats['week']['total'] }}</div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg p-4">
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Presentes</div>
                        <div class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $stats['week']['present'] }}</div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg p-4">
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Ausentes</div>
                        <div class="text-2xl font-bold text-red-600 dark:text-red-400">{{ $stats['week']['absent'] }}</div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg p-4">
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Tardanzas</div>
                        <div class="text-2xl font-bold text-yellow-600 dark:text-yellow-400">{{ $stats['week']['late'] }}</div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg p-4">
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Permisos</div>
                        <div class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $stats['week']['permission'] }}</div>
                    </div>
                </div>
            </div>

            <!-- Stats Cards - Este Mes -->
            <div class="mb-8">
                <h3 class="text-lg font-medium text-gray-700 dark:text-gray-300 mb-4">Este Mes</h3>
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg p-4">
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Registros</div>
                        <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ $stats['month']['total'] }}</div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg p-4">
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Presentes</div>
                        <div class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $stats['month']['present'] }}</div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg p-4">
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Ausentes</div>
                        <div class="text-2xl font-bold text-red-600 dark:text-red-400">{{ $stats['month']['absent'] }}</div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg p-4">
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Tardanzas</div>
                        <div class="text-2xl font-bold text-yellow-600 dark:text-yellow-400">{{ $stats['month']['late'] }}</div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg p-4">
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Permisos</div>
                        <div class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $stats['month']['permission'] }}</div>
                    </div>
                </div>
            </div>

            <!-- Chart -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg mb-8">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-700 dark:text-gray-300 mb-4">Últimos 30 días - Tendencia de Asistencia</h3>
                    <div style="height: 300px; position: relative;">
                        <canvas id="attendanceChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                <a href="{{ route('employees.index') }}" class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg p-4 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-indigo-100 dark:bg-indigo-900 rounded-lg">
                            <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Empleados</div>
                            <div class="text-xl font-bold text-gray-900 dark:text-gray-100">{{ $totalEmployees }}</div>
                        </div>
                    </div>
                </a>
                <a href="{{ route('attendance.index') }}" class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg p-4 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-green-100 dark:bg-green-900 rounded-lg">
                            <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Registrar Asistencia</div>
                            <div class="text-lg font-bold text-gray-900 dark:text-gray-100">Ir →</div>
                        </div>
                    </div>
                </a>
                <a href="{{ route('reports.index') }}" class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg p-4 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-yellow-100 dark:bg-yellow-900 rounded-lg">
                            <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Ver Reportes</div>
                            <div class="text-lg font-bold text-gray-900 dark:text-gray-100">Ir →</div>
                        </div>
                    </div>
                </a>
                <a href="{{ route('schedules.index') }}" class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg p-4 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-blue-100 dark:bg-blue-900 rounded-lg">
                            <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Administrar Horarios</div>
                            <div class="text-lg font-bold text-gray-900 dark:text-gray-100">Ir →</div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Recent Records -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-700 dark:text-gray-300 mb-4">Registros Recientes</h3>
                    <table class="w-full">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Fecha</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Empleado</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Entrada</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Salida</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Estado</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($recentRecords as $record)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                    <td class="px-4 py-4 text-sm text-gray-900 dark:text-gray-100">{{ $record->date->format('d/m/Y') }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $record->employee->name }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $record->entry_time ?? '-' }}</td>
                                    <td class="px-4 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $record->exit_time ?? '-' }}</td>
                                    <td class="px-4 py-4">
                                        @switch($record->status)
                                            @case('presente')
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300">Presente</span>
                                                @break
                                            @case('ausente')
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300">Ausente</span>
                                                @break
                                            @case('tardanza')
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300">Tardanza</span>
                                                @break
                                            @case('permiso')
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300">Permiso</span>
                                                @break
                                            @default
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300">-</span>
                                        @endswitch
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                        No hay registros recientes.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('attendanceChart');
            if (!ctx) return;
            
            const chartCtx = ctx.getContext('2d');
            const isDark = document.documentElement.classList.contains('dark');
            const textColor = isDark ? '#9ca3af' : '#374151';
            const gridColor = isDark ? '#374151' : '#e5e7eb';
            
            const chart = new Chart(chartCtx, {
                type: 'line',
                data: {
                    labels: @json($dailyStats['labels'] ?? []),
                    datasets: [
                        {
                            label: 'Presentes',
                            data: @json($dailyStats['present'] ?? []),
                            borderColor: '#16a34a',
                            backgroundColor: 'rgba(22, 163, 74, 0.1)',
                            tension: 0.4,
                            fill: true
                        },
                        {
                            label: 'Tardanzas',
                            data: @json($dailyStats['late'] ?? []),
                            borderColor: '#eab308',
                            backgroundColor: 'rgba(234, 179, 8, 0.1)',
                            tension: 0.4,
                            fill: true
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                color: textColor
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1,
                                color: textColor
                            },
                            grid: {
                                color: gridColor
                            }
                        },
                        x: {
                            ticks: {
                                color: textColor
                            },
                            grid: {
                                color: gridColor
                            }
                        }
                    }
                }
            });
        });
    </script>
    @endpush
</x-app-layout>