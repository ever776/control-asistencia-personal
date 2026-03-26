<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $recordId = $this->route('attendance');

        return [
            'employee_id' => ['required', 'exists:employees,id'],
            'date' => ['required', 'date'],
            'entry_time' => ['nullable', 'date_format:H:i'],
            'exit_time' => ['nullable', 'date_format:H:i', 'after:entry_time'],
            'status' => ['nullable', 'in:presente,ausente,tardanza,permiso'],
            'observations' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'employee_id.required' => 'El empleado es obligatorio.',
            'employee_id.exists' => 'El empleado no existe.',
            'date.required' => 'La fecha es obligatoria.',
            'entry_time.date_format' => 'El formato de hora debe ser HH:MM.',
            'exit_time.date_format' => 'El formato de hora debe ser HH:MM.',
            'exit_time.after' => 'La hora de salida debe ser posterior a la hora de entrada.',
            'status.in' => 'El estado debe ser: presente, ausente, tardanza o permiso.',
        ];
    }
}
