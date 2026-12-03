<?php

use App\Http\Controllers\SolicitudController;
use Illuminate\Support\Facades\Route;

Route::get('/solicitudes', [SolicitudController::class, 'index']);
Route::post('/solicitudes', [SolicitudController::class, 'store']);