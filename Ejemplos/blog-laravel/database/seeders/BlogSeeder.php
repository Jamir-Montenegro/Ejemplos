<?php
namespace Database\Seeders;
use App\Models\Usuario;
use App\Models\Articulo;
use App\Models\Comentario;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $u1 = Usuario::create(['nombre' => 'Antonio Castillo', 'email' => 'antonio@blog.com']);
        $u2 = Usuario::create(['nombre' => 'Jamir Montenegro', 'email' => 'jamir@blog.com']);
       
        $a1 = Articulo::create([
            'titulo' => 'Cómo aprender Laravel en 2026',
            'contenido' => 'Laravel es un framework PHP progresivo que facilita el desarrollo web con MVC y Eloquent ORM. En esta guía exploraremos sus fundamentos...',
            'usuario_id' => $u1->id
        ]);

        $a2 = Articulo::create([
            'titulo' => 'Eloquent ORM: Relaciones y Eager Loading',
            'contenido' => 'Eloquent mapea tablas relacionales a objetos PHP. Usar with() evita el problema N+1 y mejora el rendimiento significativamente...',
            'usuario_id' => $u2->id
        ]);

        

        Comentario::create(['contenido' => 'Excelente artículo, muy claro.', 'articulo_id' => $a1->id, 'usuario_id' => $u2->id]);
        Comentario::create(['contenido' => 'Me ayudó a entender las relaciones.', 'articulo_id' => $a1->id, 'usuario_id' => $u2->id]);
        Comentario::create(['contenido' => 'Laravel 13 trae mejoras increíbles.', 'articulo_id' => $a2->id, 'usuario_id' => $u1->id]);
        
    }
}