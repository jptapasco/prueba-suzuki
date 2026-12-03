<?php

namespace App\Http\Controllers;

use App\Enums\EstadoSolicitud;
use App\Models\Solicitud;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Requests\StoreSolicitudRequest;
use App\Http\Requests\CambiarEstadoSolicitudRequest;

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

    public function cambiarEstado(CambiarEstadoSolicitudRequest $request, Solicitud $solicitud): JsonResponse
    {
        $estadoActual = $solicitud->estado;
        $estadoNuevo = $request->enum('estado', EstadoSolicitud::class);

        if (! $estadoActual->puedeCambiarA($estadoNuevo)) {
            $mensaje = $estadoActual->siguiente() === null
                ? "La solicitud está {$estadoActual->value} y no admite cambios de estado."
                : "No se permite cambiar de '{$estadoActual->value}' a '{$estadoNuevo->value}'. Solo puede pasar a '{$estadoActual->siguiente()->value}'.";

            return response()->json(['message' => $mensaje], 409);
        }

        $actualizadas = Solicitud::query()
            ->whereKey($solicitud->getKey())
            ->where('estado', $estadoActual)
            ->update(['estado' => $estadoNuevo]);

        if ($actualizadas === 0) {
            return response()->json([
                'message' => 'La solicitud fue modificada por otro usuario. Consulte su estado actual e intente de nuevo.',
            ], 409);
        }

        return response()->json($solicitud->refresh());
    }
}
