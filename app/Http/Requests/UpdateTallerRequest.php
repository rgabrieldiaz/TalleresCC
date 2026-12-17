<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateTallerRequest extends FormRequest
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

    /**
     * RN-03: Al editar un taller, el cupo no puede quedar por debajo de la cantidad de inscriptos actuales.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $taller = $this->route('taller');
            if ($taller && $this->filled('cupo')) {
                $inscriptosActuales = $taller->inscripciones()->count();
                if ((int) $this->input('cupo') < $inscriptosActuales) {
                    $validator->errors()->add(
                        'cupo',
                        "El cupo no puede ser menor a la cantidad de inscriptos actuales ({$inscriptosActuales})."
                    );
                }
            }
        });
    }
}
