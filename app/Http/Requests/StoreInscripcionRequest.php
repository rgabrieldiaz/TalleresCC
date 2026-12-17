<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreInscripcionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre_alumno' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre_alumno.required' => 'El nombre del alumno es obligatorio.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Debe ingresar un correo electrónico válido.',
        ];
    }

    /**
     * RN-01: No se puede inscribir a nadie en un taller sin cupo disponible.
     * RN-02: Un mismo email no puede inscribirse dos veces en el mismo taller.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $taller = $this->route('taller');
            if (!$taller) {
                return;
            }

            if ($taller->cupos_disponibles <= 0) {
                $validator->errors()->add(
                    'taller',
                    'Este taller no tiene cupos disponibles.'
                );
            }

            if ($this->filled('email')) {
                $yaInscripto = $taller->inscripciones()
                    ->where('email', $this->input('email'))
                    ->exists();

                if ($yaInscripto) {
                    $validator->errors()->add(
                        'email',
                        'Este correo electrónico ya se encuentra inscripto en este taller.'
                    );
                }
            }
        });
    }
}
