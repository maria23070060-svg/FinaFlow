<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Página no encontrada | FinanFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen flex flex-col items-center justify-center p-6 text-slate-800">
    <div class="max-w-lg w-full bg-white rounded-2xl shadow-lg border border-slate-200 p-8 text-center">

        {{-- [INICIO BLOQUE GENERADO CON IA: Ilustración de mascota y maquetación base] --}}
        <div class="mx-auto w-32 h-32 mb-4 bg-blue-50 rounded-full flex items-center justify-center">
            <span class="text-6xl select-none" role="img" aria-label="Perrito guardián">🐶</span>
        </div>
        {{-- [FIN BLOQUE GENERADO CON IA] --}}

        <!-- Autoría propia: Mensajes de experiencia de usuario (UX) y redirección segura en FinanFlow -->
        <span class="inline-block px-3 py-1 text-xs font-bold tracking-wider text-blue-700 uppercase bg-blue-100 rounded-full mb-2">
            Error 404
        </span>
        <h1 class="text-2xl font-extrabold text-slate-900 mb-2">¡Ups! Nuestro perro guardián no encontró esa ruta</h1>
        <p class="text-slate-600 text-sm mb-6">
            Parece que modificaste el enlace en la barra de direcciones o esta página ya no existe dentro de <strong>FinanFlow</strong>.
        </p>

        <a href="{{ url('/') }}" class="inline-flex items-center justify-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition shadow-sm">
            Volver a lugar seguro
        </a>
    </div>
</body>
</html>
