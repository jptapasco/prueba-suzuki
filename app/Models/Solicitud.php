<?php

namespace App\Models;

use App\Enums\Categoria;
use App\Enums\EstadoSolicitud;
use App\Enums\Prioridad;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Solicitud extends Model
{
    public const CREATED_AT = 'fecha_creacion';
    public const UPDATED_AT = 'fecha_actualizacion';

    protected $table = 'solicitudes';

    protected $fillable = ['asunto', 'descripcion', 'categoria', 'prioridad'];

    protected $attributes = [
        'estado' => EstadoSolicitud::Abierta->value,
    ];

    protected $appends = ['estado_siguiente'];

    protected function casts(): array
    {
        return [
            'categoria' => Categoria::class,
            'prioridad' => Prioridad::class,
            'estado' => EstadoSolicitud::class,
            'fecha_creacion' => 'datetime',
            'fecha_actualizacion' => 'datetime',
        ];
    }

    protected function estadoSiguiente(): Attribute
    {
        return Attribute::get(fn() => $this->estado->siguiente()?->value);
    }
}
