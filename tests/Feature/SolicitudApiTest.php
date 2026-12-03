<?php

namespace Tests\Feature;

use App\Models\Solicitud;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SolicitudApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_no_permite_retroceder_el_estado_de_una_solicitud(): void
    {
        $solicitud = Solicitud::forceCreate([
            'asunto' => 'Equipo no enciende',
            'descripcion' => 'El computador del puesto 12 no enciende.',
            'categoria' => 'Soporte',
            'prioridad' => 'Alta',
            'estado' => 'En proceso',
        ]);

        $this->patchJson("/api/solicitudes/{$solicitud->id}/estado", ['estado' => 'Abierta'])
            ->assertStatus(409);

        $this->assertDatabaseHas('solicitudes', [
            'id' => $solicitud->id,
            'estado' => 'En proceso',
        ]);
    }
}