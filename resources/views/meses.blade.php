<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compras a meses - FinanFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-900 antialiased">
<header class="border-b border-slate-200 bg-white shadow-sm">
    <div class="mx-auto flex max-w-4xl items-center justify-between px-4 py-4">
        <span class="text-xl font-extrabold text-slate-900">Banco Finan<span class="text-blue-700">Flow</span></span>
        <a href="{{ route('credito') }}" class="rounded-xl border-2 border-slate-300 bg-slate-100 px-4 py-2 text-sm font-bold text-slate-900 hover:bg-slate-200">
            &larr; Volver a tarjeta de crédito
        </a>
    </div>
</header>

<main class="mx-auto max-w-3xl px-4 py-10">
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-md sm:p-8">
        <h1 class="text-2xl font-extrabold text-slate-900">Compras a Meses Sin Intereses (MSI)</h1>
        <p class="mt-1 text-sm text-slate-600">Consulta el avance de tus parcialidades activas y cuánto se suma cada mes a tu corte.</p>

        <div class="mt-6 space-y-4">
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <span class="rounded-full bg-indigo-100 px-2.5 py-0.5 text-xs font-extrabold text-indigo-900">6 MSI • Sin intereses</span>
                        <h2 class="mt-1 text-lg font-extrabold text-slate-900">Curso anual de idiomas</h2>
                        <p class="text-xs text-slate-600">Mensualidad 2 de 6 pagada • Restan 4 mensualidades</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs font-semibold text-slate-500">Pago mensual</p>
                        <p class="text-xl font-extrabold text-indigo-700">$600 / mes</p>
                    </div>
                </div>
                <div class="mt-3 h-2.5 w-full overflow-hidden rounded-full bg-slate-200">
                    <div class="h-full w-1/3 rounded-full bg-indigo-600"></div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <span class="rounded-full bg-indigo-100 px-2.5 py-0.5 text-xs font-extrabold text-indigo-900">3 MSI • Sin intereses</span>
                        <h2 class="mt-1 text-lg font-extrabold text-slate-900">Cafetera programable</h2>
                        <p class="text-xs text-slate-600">Mensualidad 1 de 3 pagada • Restan 2 mensualidades</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs font-semibold text-slate-500">Pago mensual</p>
                        <p class="text-xl font-extrabold text-indigo-700">$600 / mes</p>
                    </div>
                </div>
                <div class="mt-3 h-2.5 w-full overflow-hidden rounded-full bg-slate-200">
                    <div class="h-full w-1/3 rounded-full bg-indigo-600"></div>
                </div>
            </div>
        </div>
    </div>
</main>
<x-security-footer />
</body>
</html>
