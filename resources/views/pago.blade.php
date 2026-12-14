<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagar tarjeta - FinanFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-100 text-slate-900 antialiased" x-data="{
    deuda: 3400,
    monto: 2210,
    pagado: false,
    realizarPago() {
        if (this.monto <= 0 || this.monto > this.deuda) return;
        this.deuda -= Number(this.monto);
        this.pagado = true;
    },
    formato(n) {
        return new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN', maximumFractionDigits: 0 }).format(n);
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
        <h1 class="text-2xl font-extrabold text-slate-900">Pagar tarjeta de crédito</h1>
        <p class="mt-1 text-sm text-slate-600">Abona a tu deuda actual para liberar crédito disponible y evitar intereses.</p>

        <div class="mt-5 rounded-2xl border border-blue-200 bg-blue-50 p-4">
            <p class="text-xs font-bold text-blue-900">Saldo utilizado (Deuda actual)</p>
            <p class="mt-1 text-3xl font-extrabold text-blue-800" x-text="formato(deuda)"></p>
        </div>

        <div class="mt-6 space-y-4">
            <p class="text-sm font-bold text-slate-800">Selecciona una opción rápida o escribe el monto:</p>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                <button type="button" @click="monto = 340; pagado = false" class="rounded-xl border-2 border-slate-300 p-3 text-left hover:border-blue-700">
                    <span class="block text-xs font-bold text-slate-500">Pago mínimo</span>
                    <span class="text-base font-extrabold text-slate-900">$340</span>
                </button>
                <button type="button" @click="monto = 2210; pagado = false" class="rounded-xl border-2 border-emerald-600 bg-emerald-50/50 p-3 text-left">
                    <span class="block text-xs font-bold text-emerald-800">Sin intereses</span>
                    <span class="text-base font-extrabold text-emerald-700">$2,210</span>
                </button>
                <button type="button" @click="monto = deuda; pagado = false" class="rounded-xl border-2 border-slate-300 p-3 text-left hover:border-blue-700">
                    <span class="block text-xs font-bold text-slate-500">Liquidar total</span>
                    <span class="text-base font-extrabold text-slate-900" x-text="formato(deuda)"></span>
                </button>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-900">Monto a pagar (MXN)</label>
                <input type="number" x-model="monto" min="1" :max="deuda" class="mt-1.5 w-full rounded-xl border-2 border-slate-300 px-4 py-3 text-lg font-bold">
            </div>

            <button type="button" @click="realizarPago()" class="w-full rounded-xl bg-emerald-700 py-3.5 text-base font-bold text-white hover:bg-emerald-800">
                Confirmar abono a tarjeta
            </button>

            <div x-show="pagado" style="display: none;" class="rounded-xl border border-emerald-600 bg-emerald-50 p-4 text-sm font-bold text-emerald-900">
                ¡Abono simulado con éxito! Tu deuda restante ahora es de <span x-text="formato(deuda)"></span>.
            </div>
        </div>
    </div>
</main>
<x-security-footer />
</body>
</html>
