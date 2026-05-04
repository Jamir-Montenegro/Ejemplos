<?php

namespace App\Services;

use App\Interfaces\MetodoPagoInterface;

class PagoTarjeta implements MetodoPagoInterface
{
    public function procesar(float $monto): string
    {
        sleep(1);
        return " Éxito: Tarjeta procesada correctamente por $ " . number_format($monto, 2);
    }

    public function getNombreMetodo(): string {
        return "Tarjeta";
    }
}