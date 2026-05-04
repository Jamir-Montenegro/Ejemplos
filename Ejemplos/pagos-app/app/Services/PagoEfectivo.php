<?php

namespace App\Services;

use App\Interfaces\MetodoPagoInterface;

class PagoEfectivo implements MetodoPagoInterface
{
    public function procesar(float $monto): string
    {
       
        sleep(1); 
        return " Éxito: Pago en efectivo recibido por $ " . number_format($monto, 2);
    }

    public function getNombreMetodo(): string {
        return "Efectivo";
    }
}