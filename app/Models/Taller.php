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
}
