<?php

namespace Database\Seeders;

use App\Models\Docente;
use Illuminate\Database\Seeder;

class DocenteSeeder extends Seeder
{
    /**
     * Crea 6 docentes con especialidades reales del centro cultural.
     */
    public function run(): void
    {
        $docentes = [
            [
                'nombre' => 'Lucía Fernández',
                'email' => 'lucia.fernandez@casasur.org.ar',
                'especialidad' => 'Artes Plásticas',
            ],
            [
                'nombre' => 'Martín Echeverría',
                'email' => 'martin.echeverria@casasur.org.ar',
                'especialidad' => 'Música',
            ],
            [
                'nombre' => 'Valeria Quiroga',
                'email' => 'valeria.quiroga@casasur.org.ar',
                'especialidad' => 'Fotografía',
            ],
            [
                'nombre' => 'Santiago Morales',
                'email' => 'santiago.morales@casasur.org.ar',
                'especialidad' => 'Artes Escénicas',
            ],
            [
                'nombre' => 'Clara Benítez',
                'email' => 'clara.benitez@casasur.org.ar',
                'especialidad' => 'Artes Plásticas',
            ],
            [
                'nombre' => 'Julián Roldán',
                'email' => 'julian.roldan@casasur.org.ar',
                'especialidad' => 'Música',
            ],
        ];

        foreach ($docentes as $docente) {
            Docente::create($docente);
        }
    }
}
