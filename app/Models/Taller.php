<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Taller extends Model
{
    use HasFactory;

    protected $table = 'talleres';

    protected $fillable = [
        'docente_id',
        'nombre',
        'descripcion',
        'categoria',
        'dia_semana',
        'hora_inicio',
        'duracion_minutos',
        'cupo',
        'precio',
        'fecha_inicio',
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'fecha_inicio' => 'date',
        'cupo' => 'integer',
        'duracion_minutos' => 'integer',
    ];

    protected $appends = ['cupos_disponibles'];

    /**
     * Un taller pertenece a un docente.
     */
    public function docente(): BelongsTo
    {
        return $this->belongsTo(Docente::class, 'docente_id');
    }

    /**
     * Un taller tiene muchas inscripciones (1:N).
     */
    public function inscripciones(): HasMany
    {
        return $this->hasMany(Inscripcion::class, 'taller_id');
    }

    /**
     * Accessor cuposDisponibles: calcula los lugares libres sin consultas N+1
     * si se cargó previamente withCount('inscripciones').
     */
    public function getCuposDisponiblesAttribute(): int
    {
        $inscriptos = $this->attributes['inscripciones_count']
            ?? ($this->relationLoaded('inscripciones') ? $this->inscripciones->count() : $this->inscripciones()->count());

        return max(0, (int) $this->cupo - (int) $inscriptos);
    }

    /**
     * Accessor imagen_url: devuelve una fotografía editorial acorde a la disciplina del taller.
     */
    public function getImagenUrlAttribute(): string
    {
        $nombre = mb_strtolower($this->nombre ?? '');

        $porPalabra = [
            'cerámica'     => 'https://images.unsplash.com/photo-1565193566173-7a0ee3dbe261?w=900&q=80&auto=format&fit=crop',
            'acuarela'     => 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?w=900&q=80&auto=format&fit=crop',
            'grabado'      => 'https://images.unsplash.com/photo-1460661419201-fd4cecdf8a8b?w=900&q=80&auto=format&fit=crop',
            'dibujo'       => 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?w=900&q=80&auto=format&fit=crop',
            'guitarra'     => 'https://images.unsplash.com/photo-1510915361894-db8b60106cb1?w=900&q=80&auto=format&fit=crop',
            'percusión'    => 'https://images.unsplash.com/photo-1519892300165-cb5542fb47c7?w=900&q=80&auto=format&fit=crop',
            'canto'        => 'https://images.unsplash.com/photo-1516280440614-37939bbacd81?w=900&q=80&auto=format&fit=crop',
            'composición'  => 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?w=900&q=80&auto=format&fit=crop',
            'analógica'    => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=900&q=80&auto=format&fit=crop',
            'retrato'      => 'https://images.unsplash.com/photo-1554048612-b6a482bc67e5?w=900&q=80&auto=format&fit=crop',
            'ensayo'       => 'https://images.unsplash.com/photo-1452587925148-ce544e77e70d?w=900&q=80&auto=format&fit=crop',
            'cianotipia'   => 'https://images.unsplash.com/photo-1502982720700-bfff97f2ecac?w=900&q=80&auto=format&fit=crop',
            'teatro'       => 'https://images.unsplash.com/photo-1503095396549-807759245b35?w=900&q=80&auto=format&fit=crop',
            'dramaturgia'  => 'https://images.unsplash.com/photo-1455390582262-044cdead277a?w=900&q=80&auto=format&fit=crop',
            'danza'        => 'https://images.unsplash.com/photo-1508700929628-666bc8bd84ea?w=900&q=80&auto=format&fit=crop',
            'narración'    => 'https://images.unsplash.com/photo-1519682337058-a94d519337bc?w=900&q=80&auto=format&fit=crop',
        ];

        foreach ($porPalabra as $clave => $url) {
            if (str_contains($nombre, $clave)) {
                return $url;
            }
        }

        $porCategoria = [
            'Artes Plásticas' => 'https://images.unsplash.com/photo-1565193566173-7a0ee3dbe261?w=900&q=80&auto=format&fit=crop',
            'Música'          => 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?w=900&q=80&auto=format&fit=crop',
            'Fotografía'      => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=900&q=80&auto=format&fit=crop',
            'Artes Escénicas' => 'https://images.unsplash.com/photo-1503095396549-807759245b35?w=900&q=80&auto=format&fit=crop',
        ];

        return $porCategoria[$this->categoria] ?? 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?w=900&q=80&auto=format&fit=crop';
    }

    /**
     * Accessor programa: devuelve los módulos de cursada ("Qué vas a aprender") y materiales por disciplina.
     */
    public function getProgramaAttribute(): array
    {
        $programas = [
            'Artes Plásticas' => [
                'modulos' => [
                    ['titulo' => 'Módulo 1 · Fundamentos y Materiales', 'detalle' => 'Reconocimiento de soportes, herramientas de taller y preparación de la mesa de trabajo.'],
                    ['titulo' => 'Módulo 2 · Técnica Base y Bocetado', 'detalle' => 'Ejercicios guiados de proporción, volumen, textura y control del trazo o modelado.'],
                    ['titulo' => 'Módulo 3 · Color, Acabados y Oficio', 'detalle' => 'Mezcla de pigmentos, esmaltes o tintas; resolución de piezas intermedias con seguimiento docente.'],
                    ['titulo' => 'Módulo 4 · Proyecto Final de Muestra', 'detalle' => 'Desarrollo de obra personal completa y montaje para la muestra abierta de fin de ciclo.'],
                ],
                'materiales' => 'Incluye kit inicial de taller, uso de herramientas colectivas y horneado/prensa según disciplina.',
            ],
            'Música' => [
                'modulos' => [
                    ['titulo' => 'Módulo 1 · Técnica e Instrumento', 'detalle' => 'Postura, afinación, respiración o digitación limpia y cuidado del instrumento.'],
                    ['titulo' => 'Módulo 2 · Ritmo, Pulso y Lectura', 'detalle' => 'Patrones rítmicos populares, cifrado americano y entrenamiento auditivo grupal.'],
                    ['titulo' => 'Módulo 3 · Repertorio y Arreglos', 'detalle' => 'Montaje de obras del repertorio argentino y latinoamericano a dos o más planos.'],
                    ['titulo' => 'Módulo 4 · Ensamble y Presentación', 'detalle' => 'Práctica de conjunto en vivo y cierre en el ciclo acústico de Casa Sur.'],
                ],
                'materiales' => 'El centro dispone de atriles, amplificación e instrumentos de percusión para uso en clase.',
            ],
            'Fotografía' => [
                'modulos' => [
                    ['titulo' => 'Módulo 1 · Luz, Exposición y Cámara', 'detalle' => 'Dominio del triángulo de exposición (diafragma, obturador e ISO) y lectura de luz natural.'],
                    ['titulo' => 'Módulo 2 · Composición y Lenguaje Visual', 'detalle' => 'Encuadre, punto de vista, narrativa en serie y análisis de autores contemporáneos.'],
                    ['titulo' => 'Módulo 3 · Práctica en Campo / Laboratorio', 'detalle' => 'Salidas fotográficas por San Telmo o prácticas en cuarto oscuro según el taller.'],
                    ['titulo' => 'Módulo 4 · Edición y Serie Final', 'detalle' => 'Curaduría de 8 a 12 imágenes, devolución grupal y proyección final.'],
                ],
                'materiales' => 'Acceso a cuarto oscuro y ampliadoras (en talleres analógicos) y sala de proyección.',
            ],
            'Artes Escénicas' => [
                'modulos' => [
                    ['titulo' => 'Módulo 1 · Cuerpo, Voz y Disponibilidad', 'detalle' => 'Caldeamiento físico, respiración escénica, escucha grupal y desinhibición.'],
                    ['titulo' => 'Módulo 2 · Improvisación y Conflicto', 'detalle' => 'Construcción de situaciones dramáticas, objetivos, vínculos y ritmo en escena.'],
                    ['titulo' => 'Módulo 3 · Escenas, Texto y Espacio', 'detalle' => 'Abordaje de textos breves, monólogos o secuencias coreográficas con marcación.'],
                    ['titulo' => 'Módulo 4 · Muestra Abierta en Sala', 'detalle' => 'Ensayo general con luces y función abierta para invitados en el auditorio del centro.'],
                ],
                'materiales' => 'Sala equipada con piso de madera flotante, iluminación escénica y vestuario básico.',
            ],
        ];

        return $programas[$this->categoria] ?? $programas['Artes Plásticas'];
    }
}
