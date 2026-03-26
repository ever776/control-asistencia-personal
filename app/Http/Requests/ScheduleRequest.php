<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $scheduleId = $this->route('schedule');

        return [
            'name' => ['required', 'string', 'max:100'],
            'entry_time' => ['required', 'date_format:H:i'],
            'exit_time' => ['required', 'date_format:H:i', 'after:entry_time'],
            'type' => ['required', 'in:fijo,rotativo'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre es obligatorio.',
            'entry_time.required' => 'La hora de entrada es obligatoria.',
            'entry_time.date_format' => 'El formato de hora debe ser HH:MM.',
            'exit_time.required' => 'La hora de salida es obligatoria.',
            'exit_time.date_format' => 'El formato de hora debe ser HH:MM.',
            'exit_time.after' => 'La hora de salida debe ser posterior a la hora de entrada.',
            'type.required' => 'El tipo de horario es obligatorio.',
        ];
    }
}
