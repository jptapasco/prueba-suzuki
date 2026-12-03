<?php

namespace Database\Seeders;

use App\Models\Solicitud;
use Illuminate\Database\Seeder;

class SolicitudSeeder extends Seeder
{
    public function run(): void
    {
        $solicitudes = [
            ['asunto' => 'Equipo no enciende', 'descripcion' => 'El computador del puesto 12 no enciende desde esta mañana.', 'categoria' => 'Soporte', 'prioridad' => 'Alta', 'estado' => 'Abierta', 'fecha_creacion' => now()->subDays(1)],
            ['asunto' => 'Acceso al sistema de nómina', 'descripcion' => 'Usuario nuevo del área contable requiere acceso de consulta al módulo de nómina.', 'categoria' => 'Acceso', 'prioridad' => 'Media', 'estado' => 'En proceso', 'fecha_creacion' => now()->subDays(3)],
            ['asunto' => 'Cambio de contraseña', 'descripcion' => 'Solicito restablecer la contraseña del correo corporativo por bloqueo.', 'categoria' => 'Acceso', 'prioridad' => 'Alta', 'estado' => 'Cerrada', 'fecha_creacion' => now()->subDays(7)],
            ['asunto' => 'Impresora sin tóner', 'descripcion' => 'La impresora del segundo piso muestra alerta de tóner agotado.', 'categoria' => 'Soporte', 'prioridad' => 'Baja', 'estado' => 'Abierta', 'fecha_creacion' => now()->subDays(2)],
            ['asunto' => 'Solicitud de monitor adicional', 'descripcion' => 'Se requiere un segundo monitor para el puesto de diseño gráfico.', 'categoria' => 'Otro', 'prioridad' => 'Baja', 'estado' => 'En proceso', 'fecha_creacion' => now()->subDays(5)],
            ['asunto' => 'VPN no conecta', 'descripcion' => 'Desde trabajo remoto la VPN rechaza la conexión con error de autenticación.', 'categoria' => 'Soporte', 'prioridad' => 'Media', 'estado' => 'Abierta', 'fecha_creacion' => now()->subHours(6)],
        ];

        foreach ($solicitudes as $solicitud) {
            Solicitud::forceCreate($solicitud);
        }
    }
}