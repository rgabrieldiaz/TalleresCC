<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTallerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'docente_id' => ['required', 'exists:docentes,id'],
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string', 'max:2000'],
            'categoria' => ['required', 'string', 'max:100'],
            'dia_semana' => ['required', 'in:Lunes,Martes,Miércoles,Jueves,Viernes,Sábado'],
            'hora_inicio' => ['required', 'string'],
            'duracion_minutos' => ['required', 'integer', 'between:30,240'],
            'cupo' => ['required', 'integer', 'between:1,30'],
            'precio' => ['required', 'numeric', 'min:0'],
            'fecha_inicio' => ['required', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'docente_id.required' => 'Debe seleccionar un docente.',
            'docente_id.exists' => 'El docente seleccionado no existe.',
            'nombre.required' => 'El nombre del taller es obligatorio.',
            'categoria.required' => 'La categoría es obligatoria.',
            'dia_semana.required' => 'El día de la semana es obligatorio.',
            'dia_semana.in' => 'El día debe estar entre Lunes y Sábado.',
            'hora_inicio.required' => 'La hora de inicio es obligatoria.',
            'duracion_minutos.between' => 'La duración debe estar entre 30 y 240 minutos.',
            'cupo.between' => 'El cupo debe estar entre 1 y 30 alumnos.',
            'precio.min' => 'El precio no puede ser negativo.',
            'fecha_inicio.required' => 'La fecha de inicio es obligatoria.',
        ];
    }
}
