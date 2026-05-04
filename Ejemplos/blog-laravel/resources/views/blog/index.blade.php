<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Blog Laravel - Ejemplo 2</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #f8fafc; margin: 0; padding: 2rem; }
        .container { max-width: 800px; margin: 0 auto; }
        h1 { color: #0f172a; border-bottom: 2px solid #3b82f6; padding-bottom: 0.5rem; }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 1.5rem; margin-bottom: 1rem; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .meta { color: #64748b; font-size: 0.9rem; margin: 0.5rem 0; }
        .badge { background: #dbeafe; color: #1e40af; padding: 0.2rem 0.6rem; border-radius: 999px; font-size: 0.8rem; font-weight: 600; }
        a { color: #2563eb; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1> Blog con Eloquent</h1>
        
        @foreach($articulos as $articulo)
            <article class="card">
                <h2>{{ $articulo->titulo }}</h2>
                <p class="meta">
                     Por: <strong>{{ $articulo->usuario->nombre }}</strong> | 
                     Comentarios: <span class="badge">{{ $articulo->comentarios->count() }}</span>
                </p>
                <p>{{ Str::limit($articulo->contenido, 150) }}</p>
                <a href="{{ route('blog.show', $articulo) }}">Leer artículo completo →</a>
            </article>
        @endforeach
    </div>
</body>
</html>