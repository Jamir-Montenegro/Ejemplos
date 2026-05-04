<?php
use App\Http\Controllers\PagoController;
use Illuminate\Support\Facades\Route;

Route::get('/pagos', [PagoController::class, 'index'])->name('pagos.index');
Route::post('/pagos', [PagoController::class, 'procesar'])->name('pagos.procesar');

// Redirigir raíz para probar rápido
Route::get('/', function () {
    return redirect('/pagos');
});