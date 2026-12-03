<?php

use App\Enums\Categoria;
use App\Enums\EstadoSolicitud;
use App\Enums\Prioridad;
use Illuminate\Support\Facades\Route;

Route::view('/', 'solicitudes', [
    'categorias' => Categoria::cases(),
    'prioridades' => Prioridad::cases(),
    'estados' => EstadoSolicitud::cases(),
]);