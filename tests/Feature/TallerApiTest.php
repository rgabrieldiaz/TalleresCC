<?php

namespace Tests\Feature;

use App\Models\Docente;
use App\Models\Inscripcion;
use App\Models\Taller;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TallerApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test obligatorio 3: GET /api/talleres responde 200.
     */
    public function test_api_get_talleres_responde_200(): void
    {
        Taller::factory()->count(2)->create();

        $response = $this->getJson('/api/talleres');

        $response->assertStatus(200)
            ->assertJsonCount(2);
    }

    /**
     * Test obligatorio 4: GET /api/talleres/{taller} con un id inexistente responde 404.
     */
    public function test_api_get_taller_inexistente_responde_404(): void
    {
        $response = $this->getJson('/api/talleres/99999');

        $response->assertStatus(404);
    }

    /**
     * Test obligatorio 5: POST /api/talleres con datos válidos responde 201.
     */
    public function test_api_post_talleres_valido_responde_201(): void
    {
        $docente = Docente::factory()->create();

        $payload = [
            'docente_id' => $docente->id,
            'nombre' => 'Teatro Experimental',
            'descripcion' => 'Laboratorio escénico.',
            'categoria' => 'Artes Escénicas',
            'dia_semana' => 'Jueves',
            'hora_inicio' => '19:00',
            'duracion_minutos' => 120,
            'cupo' => 15,
            'precio' => 24000,
            'fecha_inicio' => now()->addDays(10)->format('Y-m-d'),
        ];

        $response = $this->postJson('/api/talleres', $payload);

        $response->assertStatus(201)
            ->assertJsonFragment(['nombre' => 'Teatro Experimental']);
    }

    /**
     * Test obligatorio 6: POST /api/talleres con datos inválidos responde 422.
     */
    public function test_api_post_talleres_invalido_responde_422(): void
    {
        $response = $this->postJson('/api/talleres', [
            'nombre' => '',
            'cupo' => 99,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['docente_id', 'nombre', 'cupo']);
    }

    /**
     * RN-01: Inscribir en taller completo vía API responde 422.
     */
    public function test_rn01_api_inscribir_en_taller_sin_cupo_responde_422(): void
    {
        $taller = Taller::factory()->create(['cupo' => 1]);
        Inscripcion::factory()->create(['taller_id' => $taller->id]);

        $response = $this->postJson("/api/talleres/{$taller->id}/inscripciones", [
            'nombre_alumno' => 'Alumno Sin Lugar',
            'email' => 'sinlugar@ejemplo.com',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['taller']);
    }

    /**
     * RN-02: Inscribir email duplicado en el mismo taller vía API responde 422.
     */
    public function test_rn02_api_inscribir_email_duplicado_responde_422(): void
    {
        $taller = Taller::factory()->create(['cupo' => 10]);
        Inscripcion::factory()->create([
            'taller_id' => $taller->id,
            'email' => 'repetido@ejemplo.com',
        ]);

        $response = $this->postJson("/api/talleres/{$taller->id}/inscripciones", [
            'nombre_alumno' => 'Otro Nombre',
            'email' => 'repetido@ejemplo.com',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    /**
     * RN-03: Editar cupo por debajo de inscriptos actuales vía API responde 422.
     */
    public function test_rn03_api_editar_cupo_menor_a_inscriptos_responde_422(): void
    {
        $taller = Taller::factory()->create(['cupo' => 10]);
        Inscripcion::factory()->count(4)->create(['taller_id' => $taller->id]);

        $response = $this->putJson("/api/talleres/{$taller->id}", [
            'docente_id' => $taller->docente_id,
            'nombre' => $taller->nombre,
            'categoria' => $taller->categoria,
            'dia_semana' => $taller->dia_semana,
            'hora_inicio' => '18:00',
            'duracion_minutos' => $taller->duracion_minutos,
            'cupo' => 2,
            'precio' => $taller->precio,
            'fecha_inicio' => $taller->fecha_inicio->format('Y-m-d'),
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['cupo']);
    }

    /**
     * RN-04: Eliminar taller con inscripciones vía API responde 409 Conflict.
     */
    public function test_rn04_api_eliminar_taller_con_inscriptos_responde_409(): void
    {
        $taller = Taller::factory()->create();
        Inscripcion::factory()->create(['taller_id' => $taller->id]);

        $response = $this->deleteJson("/api/talleres/{$taller->id}");

        $response->assertStatus(409);
        $this->assertDatabaseHas('talleres', ['id' => $taller->id]);
    }
}
