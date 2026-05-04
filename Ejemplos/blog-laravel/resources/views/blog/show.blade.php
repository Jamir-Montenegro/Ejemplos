<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $articulo->titulo }}</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #f8fafc; margin: 0; padding: 2rem; }
        .container { max-width: 800px; margin: 0 auto; }
        .back { display: inline-block; margin-bottom: 1rem; color: #2563eb; text-decoration: none; }
        .comment { border-left: 3px solid #cbd5e1; padding-left: 1rem; margin: 1rem 0; background: #fff; padding: 1rem; border-radius: 6px; }
        h1 { color: #0f172a; }
        .author { color: #64748b; margin-bottom: 1.5rem; }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('blog.index') }}" class="back">← Volver al blog</a>
        
        <h1>{{ $articulo->titulo }}</h1>
        <p class="author">Por: {{ $articulo->usuario->nombre }}</p>
        
        <div style="line-height: 1.7; margin-bottom: 2rem;">
            {{ $articulo->contenido }}
        </div>

        <h3> Comentarios ({{ $articulo->comentarios->count() }})</h3>
        @forelse($articulo->comentarios as $comentario)
            <div class="comment">
                <strong>{{ $comentario->usuario->nombre }}</strong>
                <p>{{ $comentario->contenido }}</p>
            </div>
        @empty
            <p style="color: #94a3b8;">Aún no hay comentarios en este artículo.</p>
        @endforelse
    </div>
</body>
</html>