<?php

namespace Tests\Feature;

use App\Models\Docente;
use App\Models\Inscripcion;
use App\Models\Taller;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TallerWebTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test obligatorio 1: El listado público de talleres responde 200.
     */
    public function test_listado_publico_de_talleres_responde_200(): void
    {
        $taller = Taller::factory()->create(['nombre' => 'Cerámica Inicial']);

        $response = $this->get(route('paginas.talleres'));

        $response->assertStatus(200);
        $response->assertSee('Cerámica Inicial');
    }

    /**
     * Test obligatorio 2: El alta de un taller válido desde la parte web lo guarda en la base de datos.
     */
    public function test_alta_de_taller_valido_desde_web_lo_guarda_en_bd(): void
    {
        $docente = Docente::factory()->create();

        $datos = [
            'docente_id' => $docente->id,
            'nombre' => 'Fotografía Nocturna',
            'descripcion' => 'Técnicas de larga exposición.',
            'categoria' => 'Fotografía',
            'dia_semana' => 'Viernes',
            'hora_inicio' => '20:00',
            'duracion_minutos' => 120,
            'cupo' => 10,
            'precio' => 29000,
            'fecha_inicio' => now()->addDays(15)->format('Y-m-d'),
        ];

        $response = $this->post(route('talleres.store'), $datos);

        $response->assertRedirect(route('talleres.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('talleres', [
            'nombre' => 'Fotografía Nocturna',
            'docente_id' => $docente->id,
        ]);
    }

    /**
     * RN-01: No se puede inscribir desde web en un taller sin cupo disponible.
     */
    public function test_rn01_no_permite_inscribir_desde_web_en_taller_sin_cupo(): void
    {
        $taller = Taller::factory()->create(['cupo' => 1]);
        Inscripcion::factory()->create(['taller_id' => $taller->id]);

        $response = $this->post(route('inscripciones.store', $taller), [
            'nombre_alumno' => 'Alumno Nuevo',
            'email' => 'nuevo@ejemplo.com',
            'telefono' => '1144556677',
        ]);

        $response->assertSessionHasErrors(['taller']);
        $this->assertEquals(1, $taller->inscripciones()->count());
    }

    /**
     * RN-04: No se puede eliminar desde web un taller que tiene inscripciones.
     */
    public function test_rn04_no_permite_eliminar_desde_web_taller_con_inscriptos(): void
    {
        $taller = Taller::factory()->create();
        Inscripcion::factory()->create(['taller_id' => $taller->id]);

        $response = $this->delete(route('talleres.destroy', $taller));

        $response->assertRedirect(route('talleres.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('talleres', ['id' => $taller->id]);
    }
}
