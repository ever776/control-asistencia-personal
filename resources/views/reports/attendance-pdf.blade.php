<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Asistencia</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 18px; }
        .header p { margin: 5px 0; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f5f5f5; font-weight: bold; }
        .stats { display: flex; justify-content: space-around; margin: 20px 0; }
        .stat-box { text-align: center; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .stat-box .value { font-size: 20px; font-weight: bold; }
        .stat-box .label { font-size: 10px; color: #666; }
        .present { color: green; }
        .absent { color: red; }
        .late { color: orange; }
        .permission { color: blue; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Reporte de Asistencia</h1>
        <p>Período: {{ $filters['date_from'] ?? 'Inicio' }} - {{ $filters['date_to'] ?? 'Fin' }}</p>
    </div>

    <div class="stats">
        <div class="stat-box">
            <div class="value">{{ $stats['total'] }}</div>
            <div class="label">Total</div>
        </div>
        <div class="stat-box">
            <div class="value present">{{ $stats['present'] }}</div>
            <div class="label">Presentes</div>
        </div>
        <div class="stat-box">
            <div class="value absent">{{ $stats['absent'] }}</div>
            <div class="label">Ausentes</div>
        </div>
        <div class="stat-box">
            <div class="value late">{{ $stats['late'] }}</div>
            <div class="label">Tardanzas</div>
        </div>
        <div class="stat-box">
            <div class="value permission">{{ $stats['permission'] }}</div>
            <div class="label">Permisos</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Empleado</th>
                <th>Departamento</th>
                <th>Entrada</th>
                <th>Salida</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($records as $record)
                <tr>
                    <td>{{ $record->date->format('d/m/Y') }}</td>
                    <td>{{ $record->employee->name }}</td>
                    <td>{{ $record->employee->department }}</td>
                    <td>{{ $record->entry_time ?? '-' }}</td>
                    <td>{{ $record->exit_time ?? '-' }}</td>
                    <td>{{ ucfirst($record->status ?? 'Sin registrar') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p style="margin-top: 20px; font-size: 10px; color: #666;">
        Generado el: {{ now()->format('d/m/Y H:i:s') }}
    </p>
</body>
</html>