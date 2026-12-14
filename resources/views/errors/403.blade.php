<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Acceso Restringido | FinanFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen flex flex-col items-center justify-center p-6 text-slate-800">
    <div class="max-w-lg w-full bg-white rounded-2xl shadow-lg border border-red-200 p-8 text-center">

        {{-- [INICIO BLOQUE GENERADO CON IA: Ilustración de alerta y estructura Tailwind] --}}
        <div class="mx-auto w-32 h-32 mb-4 bg-red-50 rounded-full flex items-center justify-center">
            <span class="text-6xl select-none" role="img" aria-label="Gatito guardia">🐱</span>
        </div>
        {{-- [FIN BLOQUE GENERADO CON IA] --}}

        <!-- Autoría propia: Reglas de restricción de acceso y textos de seguridad bancaria -->
        <span class="inline-block px-3 py-1 text-xs font-bold tracking-wider text-red-700 uppercase bg-red-100 rounded-full mb-2">
            Error 403 • Acceso Denegado
        </span>
        <h1 class="text-2xl font-extrabold text-slate-900 mb-2">No podemos acceder a esta sección</h1>
        <p class="text-slate-600 text-sm mb-6">
            <strong>Solo personal autorizado</strong> o cuentas con sesión activa y permisos verificados pueden ingresar a esta ruta. Por seguridad bancaria, tu acceso fue bloqueado.
        </p>

        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ url('/') }}" class="px-6 py-3 bg-slate-900 hover:bg-slate-800 text-white font-semibold rounded-xl transition">
                Ir al inicio
            </a>
        </div>
    </div>
</body>
</html>
