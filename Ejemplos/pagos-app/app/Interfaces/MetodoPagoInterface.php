<?php

namespace App\Interfaces;

interface MetodoPagoInterface
{
    public function procesar(float $monto): string;
    public function getNombreMetodo(): string;
}