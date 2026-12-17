<?php

namespace Database\Seeders;

use App\Models\Docente;
use App\Models\Taller;
use Illuminate\Database\Seeder;

class TallerSeeder extends Seeder
{
    /**
     * Crea 16 talleres reales distribuidos entre las 4 categorías y 6 docentes.
     */
    public function run(): void
    {
        $docentes = Docente::all()->keyBy('email');

        $talleres = [
            // Artes Plásticas
            [
                'docente_id' => $docentes['lucia.fernandez@casasur.org.ar']->id,
                'nombre' => 'Cerámica Artesanal y Torno Alfarero',
                'descripcion' => 'Introducción al modelado en arcilla, uso de torno eléctrico y esmaltado de piezas utilitarias.',
                'categoria' => 'Artes Plásticas',
                'dia_semana' => 'Martes',
                'hora_inicio' => '18:00',
                'duracion_minutos' => 120,
                'cupo' => 8, // Este taller quedará 100% completo en InscripcionSeeder
                'precio' => 32000.00,
                'fecha_inicio' => now()->addDays(10)->format('Y-m-d'),
            ],
            [
                'docente_id' => $docentes['clara.benitez@casasur.org.ar']->id,
                'nombre' => 'Acuarela Botánica y Cuaderno de Campo',
                'descripcion' => 'Técnicas de aguada, mezcla de pigmentos naturales y observación de flora urbana.',
                'categoria' => 'Artes Plásticas',
                'dia_semana' => 'Jueves',
                'hora_inicio' => '16:00',
                'duracion_minutos' => 90,
                'cupo' => 12,
                'precio' => 24000.00,
                'fecha_inicio' => now()->addDays(12)->format('Y-m-d'),
            ],
            [
                'docente_id' => $docentes['lucia.fernandez@casasur.org.ar']->id,
                'nombre' => 'Grabado en Linóleo y Xilografía',
                'descripcion' => 'Tallado de matrices, entintado artesanal y estampación sobre papel de algodón.',
                'categoria' => 'Artes Plásticas',
                'dia_semana' => 'Sábado',
                'hora_inicio' => '10:30',
                'duracion_minutos' => 150,
                'cupo' => 10,
                'precio' => 28500.00,
                'fecha_inicio' => now()->addDays(14)->format('Y-m-d'),
            ],
            [
                'docente_id' => $docentes['clara.benitez@casasur.org.ar']->id,
                'nombre' => 'Dibujo de Figura Humana con Modelo Vivo',
                'descripcion' => 'Estudio de proporciones, gesto, carbonilla y pastel tiza sobre papel Kraft.',
                'categoria' => 'Artes Plásticas',
                'dia_semana' => 'Miércoles',
                'hora_inicio' => '19:00',
                'duracion_minutos' => 120,
                'cupo' => 15,
                'precio' => 26000.00,
                'fecha_inicio' => now()->addDays(15)->format('Y-m-d'),
            ],

            // Música
            [
                'docente_id' => $docentes['martin.echeverria@casasur.org.ar']->id,
                'nombre' => 'Guitarra Criolla y Folclore Argentino',
                'descripcion' => 'Rasgueos tradicionales de zamba, chacarera y armonía aplicada para principiantes e intermedios.',
                'categoria' => 'Música',
                'dia_semana' => 'Lunes',
                'hora_inicio' => '18:30',
                'duracion_minutos' => 90,
                'cupo' => 12,
                'precio' => 22000.00,
                'fecha_inicio' => now()->addDays(8)->format('Y-m-d'),
            ],
            [
                'docente_id' => $docentes['julian.roldan@casasur.org.ar']->id,
                'nombre' => 'Ensamble de Percusión Rioplatense',
                'descripcion' => 'Candombe, murga y ritmos latinoamericanos en práctica grupal con tambores propios del centro.',
                'categoria' => 'Música',
                'dia_semana' => 'Viernes',
                'hora_inicio' => '19:00',
                'duracion_minutos' => 120,
                'cupo' => 16,
                'precio' => 21000.00,
                'fecha_inicio' => now()->addDays(11)->format('Y-m-d'),
            ],
            [
                'docente_id' => $docentes['martin.echeverria@casasur.org.ar']->id,
                'nombre' => 'Canto Colectivo y Técnica Vocal',
                'descripcion' => 'Respiración diafragmática, afinación, arreglo a dos y tres voces sobre repertorio popular.',
                'categoria' => 'Música',
                'dia_semana' => 'Miércoles',
                'hora_inicio' => '17:30',
                'duracion_minutos' => 90,
                'cupo' => 18,
                'precio' => 19500.00,
                'fecha_inicio' => now()->addDays(16)->format('Y-m-d'),
            ],
            [
                'docente_id' => $docentes['julian.roldan@casasur.org.ar']->id,
                'nombre' => 'Composición de Canciones y Armonía Moderna',
                'descripcion' => 'Laboratorio creativo de letras, progresiones armónicas y maquetado acústico.',
                'categoria' => 'Música',
                'dia_semana' => 'Sábado',
                'hora_inicio' => '15:00',
                'duracion_minutos' => 120,
                'cupo' => 10,
                'precio' => 27000.00,
                'fecha_inicio' => now()->addDays(18)->format('Y-m-d'),
            ],

            // Fotografía
            [
                'docente_id' => $docentes['valeria.quiroga@casasur.org.ar']->id,
                'nombre' => 'Fotografía Analógica y Revelado Blanco y Negro',
                'descripcion' => 'Uso de cámara 35mm, exposición manual y revelado químico en cuarto oscuro.',
                'categoria' => 'Fotografía',
                'dia_semana' => 'Jueves',
                'hora_inicio' => '18:30',
                'duracion_minutos' => 150,
                'cupo' => 8,
                'precio' => 35000.00,
                'fecha_inicio' => now()->addDays(9)->format('Y-m-d'),
            ],
            [
                'docente_id' => $docentes['valeria.quiroga@casasur.org.ar']->id,
                'nombre' => 'Retrato Documental con Luz Natural',
                'descripcion' => 'Composición, dirección de retratados y lectura de luz en exteriores urbanos.',
                'categoria' => 'Fotografía',
                'dia_semana' => 'Sábado',
                'hora_inicio' => '11:00',
                'duracion_minutos' => 120,
                'cupo' => 12,
                'precio' => 28000.00,
                'fecha_inicio' => now()->addDays(13)->format('Y-m-d'),
            ],
            [
                'docente_id' => $docentes['valeria.quiroga@casasur.org.ar']->id,
                'nombre' => 'Ensayo Fotográfico y Edición Narrativa',
                'descripcion' => 'Construcción de series documentales, secuenciación y preparación para fotolibro.',
                'categoria' => 'Fotografía',
                'dia_semana' => 'Martes',
                'hora_inicio' => '19:30',
                'duracion_minutos' => 120,
                'cupo' => 10,
                'precio' => 29500.00,
                'fecha_inicio' => now()->addDays(20)->format('Y-m-d'),
            ],
            [
                'docente_id' => $docentes['valeria.quiroga@casasur.org.ar']->id,
                'nombre' => 'Cianotipia y Procesos Fotográficos Históricos',
                'descripcion' => 'Impresión solar artesanal sobre papel y tela con emulsiones fotosensibles.',
                'categoria' => 'Fotografía',
                'dia_semana' => 'Viernes',
                'hora_inicio' => '16:30',
                'duracion_minutos' => 120,
                'cupo' => 10, // Este taller quedará 100% vacío (0 inscriptos)
                'precio' => 31000.00,
                'fecha_inicio' => now()->addDays(25)->format('Y-m-d'),
            ],

            // Artes Escénicas
            [
                'docente_id' => $docentes['santiago.morales@casasur.org.ar']->id,
                'nombre' => 'Teatro e Improvisación Escénica',
                'descripcion' => 'Desinhibición, escucha grupal, construcción de escenas y juego dramático.',
                'categoria' => 'Artes Escénicas',
                'dia_semana' => 'Lunes',
                'hora_inicio' => '20:00',
                'duracion_minutos' => 120,
                'cupo' => 14,
                'precio' => 23000.00,
                'fecha_inicio' => now()->addDays(7)->format('Y-m-d'),
            ],
            [
                'docente_id' => $docentes['santiago.morales@casasur.org.ar']->id,
                'nombre' => 'Dramaturgia Breve y Monólogos',
                'descripcion' => 'Escritura para la escena, conflicto dramático y puesta en voz de textos propios.',
                'categoria' => 'Artes Escénicas',
                'dia_semana' => 'Miércoles',
                'hora_inicio' => '18:00',
                'duracion_minutos' => 90,
                'cupo' => 12,
                'precio' => 21500.00,
                'fecha_inicio' => now()->addDays(17)->format('Y-m-d'),
            ],
            [
                'docente_id' => $docentes['santiago.morales@casasur.org.ar']->id,
                'nombre' => 'Expresión Corporal y Danza Contemporánea',
                'descripcion' => 'Exploración del movimiento, peso, ritmo y conciencia espacial.',
                'categoria' => 'Artes Escénicas',
                'dia_semana' => 'Jueves',
                'hora_inicio' => '17:00',
                'duracion_minutos' => 90,
                'cupo' => 15,
                'precio' => 20000.00,
                'fecha_inicio' => now()->addDays(19)->format('Y-m-d'),
            ],
            [
                'docente_id' => $docentes['santiago.morales@casasur.org.ar']->id,
                'nombre' => 'Narración Oral y Cuentacuentos',
                'descripcion' => 'Técnicas de relato escénico, manejo de pausas y adaptación de cuentos literarios.',
                'categoria' => 'Artes Escénicas',
                'dia_semana' => 'Sábado',
                'hora_inicio' => '17:00',
                'duracion_minutos' => 90,
                'cupo' => 12,
                'precio' => 18500.00,
                'fecha_inicio' => now()->addDays(22)->format('Y-m-d'),
            ],
        ];

        foreach ($talleres as $taller) {
            Taller::create($taller);
        }
    }
}
