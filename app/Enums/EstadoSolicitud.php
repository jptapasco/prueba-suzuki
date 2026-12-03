<?php

namespace App\Enums;

enum EstadoSolicitud: string
{
    case Abierta = 'Abierta';
    case EnProceso = 'En proceso';
    case Cerrada = 'Cerrada';

    public function siguiente(): ?self
    {
        return match ($this) {
            self::Abierta => self::EnProceso,
            self::EnProceso => self::Cerrada,
            self::Cerrada => null,
        };
    }

    public function puedeCambiarA(self $nuevo): bool
    {
        return $this->siguiente() === $nuevo;
    }
}