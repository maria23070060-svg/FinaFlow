<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compras diferidas - FinanFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-100 text-slate-900 antialiased" x-data="{
    plazo: 6,
    compraMonto: 2400,
    diferido: false,
    formato(n) {
        return new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN', maximumFractionDigits: 2 }).format(n);
    }
}">
<header class="border-b border-slate-200 bg-white shadow-sm">
    <div class="mx-auto flex max-w-4xl items-center justify-between px-4 py-4">
        <span class="text-xl font-extrabold text-slate-900">Banco Finan<span class="text-blue-700">Flow</span></span>
        <a href="{{ route('credito') }}" class="rounded-xl border-2 border-slate-300 bg-slate-100 px-4 py-2 text-sm font-bold text-slate-900 hover:bg-slate-200">
            &larr; Volver a tarjeta de crédito
        </a>
    </div>
</header>

<main class="mx-auto max-w-2xl px-4 py-10">
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-md sm:p-8">
        <h1 class="text-2xl font-extrabold text-slate-900">Diferir compras a plazos</h1>
        <p class="mt-1 text-sm text-slate-600">Divide una compra grande de contado en mensualidades fijas para reducir tu pago este mes.</p>

        <div class="mt-6 rounded-2xl border-2 border-blue-200 bg-blue-50/60 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="font-extrabold text-slate-900">Compra elegible: Audífonos inalámbricos</p>
                    <p class="text-xs text-slate-600">Compra de contado elegible para diferir</p>
                </div>
                <span class="text-lg font-extrabold text-blue-800">$2,400</span>
            </div>
        </div>

        <div class="mt-6">
            <label class="block text-sm font-bold text-slate-900">Elige el plazo en meses:</label>
            <div class="mt-2 grid grid-cols-3 gap-3">
                <button type="button" @click="plazo = 3; diferido = false" :class="plazo === 3 ? 'border-blue-700 bg-blue-50' : 'border-slate-300'" class="rounded-xl border-2 p-3 text-center font-extrabold">3 meses</button>
                <button type="button" @click="plazo = 6; diferido = false" :class="plazo === 6 ? 'border-blue-700 bg-blue-50' : 'border-slate-300'" class="rounded-xl border-2 p-3 text-center font-extrabold">6 meses</button>
                <button type="button" @click="plazo = 12; diferido = false" :class="plazo === 12 ? 'border-blue-700 bg-blue-50' : 'border-slate-300'" class="rounded-xl border-2 p-3 text-center font-extrabold">12 meses</button>
            </div>

            <div class="mt-5 rounded-xl bg-slate-100 p-4">
                <p class="text-xs font-bold text-slate-600">Mensualidad estimada (Tasa preferencial 1.5% mensual):</p>
                <p class="mt-1 text-2xl font-extrabold text-slate-900" x-text="formato((compraMonto * (1 + 0.015 * plazo)) / plazo) + ' / mes'"></p>
            </div>

            <button type="button" @click="diferido = true" class="mt-5 w-full rounded-xl bg-blue-700 py-3.5 text-base font-bold text-white hover:bg-blue-800">
                Diferir compra a <span x-text="plazo"></span> meses
            </button>

            <div x-show="diferido" style="display: none;" class="mt-4 rounded-xl border border-emerald-600 bg-emerald-50 p-4 text-sm font-bold text-emerald-900">
                ¡Listo! Tu compra fue diferida a <span x-text="plazo"></span> mensualidades fijas.
            </div>
        </div>
    </div>
</main>
<x-security-footer />
</body>
</html>
