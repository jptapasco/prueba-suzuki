<?php

namespace App\Http\Controllers;

use App\Enums\EstadoSolicitud;
use App\Models\Solicitud;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Requests\StoreSolicitudRequest;

class SolicitudController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $filtros = $request->validate(
            ['estado' => ['nullable', Rule::enum(EstadoSolicitud::class)]],
            ['estado.enum' => 'El estado indicado no es válido. Valores permitidos: Abierta, En proceso, Cerrada.']
        );

        $solicitudes = Solicitud::query()
            ->when(
                $filtros['estado'] ?? null,
                fn(Builder $consulta, string $estado) => $consulta->where('estado', $estado)
            )
            ->latest('fecha_creacion')
            ->get();

        return response()->json($solicitudes);
    }

    public function store(StoreSolicitudRequest $request): JsonResponse
    {
        $solicitud = Solicitud::create($request->validated());

        return response()->json($solicitud, 201);
    }
}
