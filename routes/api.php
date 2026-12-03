<?php

use App\Http\Controllers\SolicitudController;
use Illuminate\Support\Facades\Route;

Route::get('/solicitudes', [SolicitudController::class, 'index']);