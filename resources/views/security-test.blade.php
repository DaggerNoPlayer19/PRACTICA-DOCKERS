<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Prueba de Seguridad (XSS y CSRF)</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style> body { font-family: Arial; padding: 20px; } .box { border: 1px solid #ccc; padding: 15px; margin-bottom: 20px; } </style>
</head>
<body>

    <h2>Formulario de Comentarios (Prueba CSRF)</h2>
    
    @if(session('success'))
        <div style="color: green; margin-bottom: 15px;">{{ session('success') }}</div>
    @endif

    <div class="box">
        <h3>1. Formulario Seguro (Con token)</h3>
        <form method="POST" action="{{ route('security.store') }}">
            @csrf
            <textarea name="comentario" rows="3" cols="50" placeholder="Escribe un comentario malicioso aquí..."></textarea><br>
            <button type="submit">Guardar Seguro</button>
        </form>
    </div>

    <div class="box" style="border-color: red;">
        <h3>2. Formulario Vulnerable (Sin token) para probar Error 419</h3>
        <form method="POST" action="{{ route('security.store') }}">
            <textarea name="comentario" rows="3" cols="50" placeholder="Intenta guardar sin token..."></textarea><br>
            <button type="submit" style="color: red;">Guardar sin Token CSRF</button>
        </form>
    </div>

    <hr>

    <h2>Visualización de Comentarios (Prueba XSS)</h2>
    <div class="box">
        <h3>A) Peligroso: Renderizado sin escape (Vulnerable a XSS)</h3>
        <p><i>Lo que renderiza Laravel sin protección:</i></p>
        <div style="background-color: #ffe6e6; padding: 10px;">
            {!! $comentario !!}
        </div>
    </div>

    <div class="box">
        <h3>B) Seguro: Escape automático de Blade (Neutraliza XSS)</h3>
        <p><i>Lo que renderiza Laravel de forma segura:</i></p>
        <div style="background-color: #e6ffe6; padding: 10px;">
            {{ $comentario }}
        </div>
    </div>

</body>
</html>