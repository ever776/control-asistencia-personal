<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $employees = [
            [
                'name' => 'Juan Pérez',
                'document' => '12345678',
                'department' => 'Administración',
                'position' => 'Asistente administrativo',
                'schedule_id' => 1,
                'status' => 'active',
            ],
            [
                'name' => 'María García',
                'document' => '87654321',
                'department' => 'Contabilidad',
                'position' => 'Contadora',
                'schedule_id' => 1,
                'status' => 'active',
            ],
            [
                'name' => 'Carlos López',
                'document' => '11223344',
                'department' => 'TI',
                'position' => 'Desarrollador',
                'schedule_id' => 2,
                'status' => 'active',
            ],
            [
                'name' => 'Ana Martínez',
                'document' => '55667788',
                'department' => 'Recursos Humanos',
                'position' => 'Encargada de RRHH',
                'schedule_id' => 1,
                'status' => 'active',
            ],
            [
                'name' => 'Pedro Sánchez',
                'document' => '99887766',
                'department' => 'Ventas',
                'position' => 'Vendedor',
                'schedule_id' => 3,
                'status' => 'active',
            ],
        ];

        foreach ($employees as $employee) {
            Employee::create($employee);
        }
    }
}
