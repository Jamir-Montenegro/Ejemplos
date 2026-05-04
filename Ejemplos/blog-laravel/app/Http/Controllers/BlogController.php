<?php
namespace App\Http\Controllers;
use App\Models\Articulo;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    // Eager Loading 
    public function index()
    {
        $articulos = Articulo::with(['usuario', 'comentarios'])
            ->latest()
            ->get();

        return view('blog.index', compact('articulos'));
    }

    // Detalle del artículo
    public function show(Articulo $articulo)
    {
        $articulo->load(['usuario', 'comentarios.usuario']);
        return view('blog.show', compact('articulo'));
    }
}