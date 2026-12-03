<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solicitudes', function (Blueprint $table) {
            $table->id();
            $table->string('asunto', 100);
            $table->string('descripcion', 1000);
            $table->enum('categoria', ['Soporte', 'Acceso', 'Otro']);
            $table->enum('prioridad', ['Baja', 'Media', 'Alta']);
            $table->enum('estado', ['Abierta', 'En proceso', 'Cerrada'])->default('Abierta');
            $table->timestamp('fecha_creacion')->useCurrent();
            $table->timestamp('fecha_actualizacion')->useCurrent()->useCurrentOnUpdate();
            $table->index('estado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solicitudes');
    }
};