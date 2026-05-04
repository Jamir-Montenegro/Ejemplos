<?php

namespace App\Http\Controllers;

use App\Interfaces\MetodoPagoInterface;
use App\Services\PagoEfectivo;
use App\Services\PagoTarjeta;
use Illuminate\Http\Request;

class PagoController extends Controller
{
    
    public function index()
    {
        return view('pagos');
    }

    // Método para procesar el pago (POST)
    public function procesar(Request $request)
    {
        $monto = $request->input('monto');
        $tipo = $request->input('tipo_pago'); 

        
        $metodoPago = $this->obtenerMetodoPago($tipo);

        // Ejecutamos el contrato
        $resultado = $metodoPago->procesar((float)$monto);
        $nombreMetodo = $metodoPago->getNombreMetodo();

       
        return view('pagos', compact('resultado', 'nombreMetodo', 'monto'));
    }

    
    private function obtenerMetodoPago(string $tipo): MetodoPagoInterface
    {
        return match ($tipo) {
            'efectivo' => new PagoEfectivo(),
            'tarjeta'  => new PagoTarjeta(),
            default    => throw new \Exception('Método no soportado'),
        };
    }
}