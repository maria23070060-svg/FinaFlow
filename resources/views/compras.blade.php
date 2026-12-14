<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tienda simulada - FinanFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-100 text-slate-900 antialiased selection:bg-amber-600 selection:text-white">

<div x-data="tiendaSimulada()"
     x-init="initStore()"
     @keydown.window.escape="if (tourActive) closeTour()"
     class="min-h-screen flex flex-col">

    <a href="#contenido-principal"
       class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:rounded-xl focus:bg-slate-900 focus:px-4 focus:py-3 focus:text-base focus:font-bold focus:text-white focus:shadow-lg">
        Saltar al catálogo de productos
    </a>

    <!-- BARRA DE ARRIBA -->
    <header class="sticky top-0 z-30 border-b border-slate-200 bg-white shadow-sm">
        <nav class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8" aria-label="Navegación de la tienda">
            <div class="flex min-h-[4.5rem] flex-wrap items-center justify-between gap-3 py-3">

                <a :href="returnUrl"
                   class="inline-flex items-center gap-2.5 rounded-xl p-1 focus:outline-none focus:ring-4 focus:ring-amber-600">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-700 text-xl font-extrabold text-white" aria-hidden="true">
                        FF
                    </span>
                    <div>
                        <span class="block text-xl font-extrabold leading-none tracking-tight text-slate-900">
                            Finan<span class="text-blue-700">Flow</span> Store
                        </span>
                        <span class="mt-0.5 block text-xs font-semibold text-slate-500">
                            Tienda de práctica financiera
                        </span>
                    </div>
                </a>

                <div class="flex flex-wrap items-center gap-2.5">
                    <button
                        type="button"
                        @click="startTour()"
                        class="inline-flex items-center justify-center rounded-xl bg-amber-600 px-4 py-2 text-sm font-bold text-white shadow-sm hover:bg-amber-700 focus:outline-none focus:ring-4 focus:ring-amber-600 sm:text-base">
                        <span>Iniciar guía</span>
                    </button>

                    <a :href="returnUrl"
                       class="inline-flex items-center justify-center rounded-xl border-2 border-slate-300 bg-slate-100 px-3.5 py-2 text-sm font-bold text-slate-900 hover:bg-slate-200 focus:outline-none focus:ring-4 focus:ring-amber-600 sm:text-base">
                        <span x-text="paymentMode === 'credito' ? 'Volver a tarjeta de crédito' : 'Volver a tarjeta de débito'"></span>
                    </a>
                </div>

            </div>
        </nav>
    </header>

    <!-- CONTENIDO PRINCIPAL -->
    <main id="contenido-principal" class="flex-1 py-8 sm:py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <!-- ENCABEZADO + SELECTOR DE TARJETA -->
            <div class="mb-8 flex flex-col justify-between gap-4 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm lg:flex-row lg:items-center">
                <div>
                    <span :class="paymentMode === 'credito' ? 'border-blue-200 bg-blue-50 text-blue-900' : 'border-emerald-200 bg-emerald-50 text-emerald-900'"
                          class="inline-block rounded-full border px-3 py-1 text-xs font-bold"
                          x-text="paymentMode === 'credito' ? 'Pagando con tarjeta de crédito' : 'Pagando con tarjeta de débito'">
                    </span>
                    <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                        Catálogo de compras simuladas
                    </h1>
                    <p class="mt-1 text-base text-slate-600">
                        Agrega artículos a tu carrito y practica cómo se realiza el cobro según el tipo de tarjeta que estás utilizando.
                    </p>
                </div>

                <div :class="isHighlighted('mode-switcher') ? 'relative z-40 rounded-2xl bg-slate-50 p-2 ring-4 ring-amber-400' : ''"
                     class="shrink-0">
                    <p class="mb-1.5 text-xs font-bold text-slate-500">Tarjeta activa para pagar:</p>
                    <div class="inline-flex rounded-xl border-2 border-slate-200 bg-slate-100 p-1" role="group" aria-label="Seleccionar tipo de tarjeta">
                        <button
                            type="button"
                            @click="setMode('debito')"
                            :aria-pressed="(paymentMode === 'debito').toString()"
                            :class="paymentMode === 'debito'
                                ? 'bg-emerald-700 text-white shadow-sm'
                                : 'text-slate-700 hover:text-slate-900'"
                            class="rounded-lg px-4 py-2 text-sm font-bold transition-colors focus:outline-none focus:ring-4 focus:ring-emerald-600">
                            Tarjeta de débito
                        </button>
                        <button
                            type="button"
                            @click="setMode('credito')"
                            :aria-pressed="(paymentMode === 'credito').toString()"
                            :class="paymentMode === 'credito'
                                ? 'bg-blue-700 text-white shadow-sm'
                                : 'text-slate-700 hover:text-slate-900'"
                            class="rounded-lg px-4 py-2 text-sm font-bold transition-colors focus:outline-none focus:ring-4 focus:ring-blue-600">
                            Tarjeta de crédito
                        </button>
                    </div>
                </div>
            </div>

            <!-- CUADRÍCULA DE DOS COLUMNAS -->
            <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12">

                <!-- COLUMNA IZQUIERDA: CATÁLOGO -->
                <section aria-labelledby="titulo-catalogo"
                         :class="isHighlighted('catalog-panel') ? 'relative z-40 rounded-3xl ring-4 ring-amber-400' : ''"
                         class="space-y-5 lg:col-span-7">

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h2 id="titulo-catalogo" class="text-xl font-extrabold text-slate-900">
                            Artículos disponibles
                        </h2>

                        <div class="flex flex-wrap gap-1.5" role="group" aria-label="Filtrar por categoría">
                            <template x-for="cat in categories" :key="cat">
                                <button
                                    type="button"
                                    @click="selectedCategory = cat"
                                    :class="selectedCategory === cat
                                        ? 'bg-slate-900 text-white'
                                        : 'border border-slate-300 bg-white text-slate-700 hover:bg-slate-100'"
                                    class="rounded-lg px-3 py-1.5 text-xs font-bold transition-colors focus:outline-none focus:ring-4 focus:ring-amber-600"
                                    x-text="cat">
                                </button>
                            </template>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <template x-for="product in filteredProducts" :key="product.id">
                            <article class="flex flex-col justify-between rounded-3xl border border-slate-200 bg-white p-5 shadow-sm transition-colors hover:border-slate-400">
                                <div>
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="rounded-md bg-slate-100 px-2.5 py-0.5 text-xs font-bold text-slate-700"
                                              x-text="product.category"></span>
                                        <span x-show="product.msiEligible && paymentMode === 'credito'"
                                              class="rounded-md bg-blue-50 px-2 py-0.5 text-xs font-bold text-blue-800">
                                            Aplica MSI
                                        </span>
                                    </div>

                                    <h3 class="mt-3 text-lg font-extrabold text-slate-900" x-text="product.name"></h3>
                                    <p class="mt-1 text-sm leading-relaxed text-slate-600" x-text="product.description"></p>
                                </div>

                                <div class="mt-5 border-t border-slate-100 pt-4">
                                    <div class="flex items-baseline justify-between">
                                        <span class="text-xs font-semibold text-slate-500">Precio total</span>
                                        <span class="text-2xl font-extrabold text-slate-900" x-text="formatMoney(product.price)"></span>
                                    </div>

                                    <button
                                        type="button"
                                        @click="addToCart(product)"
                                        class="mt-3 flex w-full items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white hover:bg-slate-800 focus:outline-none focus:ring-4 focus:ring-amber-600">
                                        <span>Agregar al carrito</span>
                                    </button>
                                </div>
                            </article>
                        </template>
                    </div>

                </section>

                <!-- COLUMNA DERECHA: CARRITO Y PAGO -->
                <aside aria-label="Carrito y terminal de pago" class="space-y-6 lg:col-span-5">

                    <!-- MÉTODO DE PAGO ACTIVO -->
                    <section aria-labelledby="titulo-tarjeta-pago"
                             :class="isHighlighted('active-card-box') ? 'relative z-40 ring-4 ring-amber-400' : ''"
                             class="rounded-3xl border border-slate-200 bg-white p-6 shadow-md">

                        <div class="flex items-center justify-between gap-2">
                            <h2 id="titulo-tarjeta-pago" class="text-lg font-extrabold text-slate-900">
                                Método de pago activo
                            </h2>
                            <span :class="paymentMode === 'credito' ? 'bg-blue-100 text-blue-900' : 'bg-emerald-100 text-emerald-900'"
                                  class="rounded-full px-3 py-0.5 text-xs font-extrabold"
                                  x-text="paymentMode === 'credito' ? 'Crédito' : 'Débito'">
                            </span>
                        </div>

                        <div x-show="paymentMode === 'debito'"
                             class="mt-4 rounded-2xl bg-gradient-to-br from-slate-900 via-emerald-950 to-slate-900 p-5 text-white shadow-md">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-bold text-emerald-300">Banco FinanFlow • Débito</span>
                                <span class="font-mono">•••• 9104</span>
                            </div>
                            <p class="mt-3 text-xs text-slate-300">Saldo disponible en cuenta</p>
                            <p class="mt-0.5 text-2xl font-extrabold text-white" x-text="formatMoney(debitBalance)"></p>
                            <p class="mt-2 text-xs text-emerald-200">
                                Se descuenta al instante en 1 sola exhibición.
                            </p>
                        </div>

                        <div x-show="paymentMode === 'credito'"
                             style="display: none;"
                             class="mt-4 rounded-2xl bg-gradient-to-br from-slate-900 via-blue-950 to-slate-900 p-5 text-white shadow-md">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-bold text-blue-300">Banco FinanFlow • Crédito</span>
                                <span class="font-mono">•••• 4821</span>
                            </div>
                            <p class="mt-3 text-xs text-slate-300">Crédito disponible para compras</p>
                            <p class="mt-0.5 text-2xl font-extrabold text-white" x-text="formatMoney(creditAvailable)"></p>
                            <p class="mt-2 text-xs text-blue-200">
                                Permite pagar de contado o diferir a meses sin intereses.
                            </p>
                        </div>

                    </section>

                    <!-- CARRITO -->
                    <section aria-labelledby="titulo-carrito"
                             :class="isHighlighted('cart-panel') ? 'relative z-40 ring-4 ring-amber-400' : ''"
                             class="rounded-3xl border border-slate-200 bg-white p-6 shadow-md">

                        <div class="flex items-center justify-between gap-2">
                            <h2 id="titulo-carrito" class="text-lg font-extrabold text-slate-900">
                                Tu carrito (<span x-text="totalItems"></span>)
                            </h2>
                            <button
                                x-show="cart.length > 0"
                                type="button"
                                @click="clearCart()"
                                class="text-xs font-bold text-red-700 underline hover:text-red-900 focus:outline-none focus:ring-4 focus:ring-red-600">
                                Vaciar carrito
                            </button>
                        </div>

                        <div x-show="cart.length === 0"
                             class="mt-4 rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center">
                            <p class="text-sm font-bold text-slate-700">Tu carrito está vacío</p>
                            <p class="mt-1 text-xs text-slate-500">
                                Selecciona uno o varios artículos del catálogo para simular tu compra.
                            </p>
                        </div>

                        <div x-show="cart.length > 0" class="mt-4 space-y-4">
                            <ul class="divide-y divide-slate-200 rounded-2xl border border-slate-200 bg-slate-50/60 px-4">
                                <template x-for="item in cart" :key="item.id">
                                    <li class="flex items-center justify-between gap-3 py-3">
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-bold text-slate-900" x-text="item.name"></p>
                                            <p class="text-xs text-slate-500" x-text="formatMoney(item.price) + ' c/u'"></p>
                                        </div>

                                        <div class="flex items-center gap-2">
                                            <button type="button" @click="decreaseQty(item.id)"
                                                    aria-label="Quitar uno"
                                                    class="flex h-7 w-7 items-center justify-center rounded-lg border border-slate-300 bg-white text-sm font-extrabold text-slate-800 hover:bg-slate-100 focus:outline-none focus:ring-4 focus:ring-amber-600">
                                                -
                                            </button>
                                            <span class="w-5 text-center text-sm font-extrabold text-slate-900" x-text="item.qty"></span>
                                            <button type="button" @click="increaseQty(item.id)"
                                                    aria-label="Agregar uno"
                                                    class="flex h-7 w-7 items-center justify-center rounded-lg border border-slate-300 bg-white text-sm font-extrabold text-slate-800 hover:bg-slate-100 focus:outline-none focus:ring-4 focus:ring-amber-600">
                                                +
                                            </button>
                                        </div>
                                    </li>
                                </template>
                            </ul>

                            <div x-show="paymentMode === 'credito'"
                                 class="rounded-2xl border border-blue-200 bg-blue-50/70 p-4">
                                <p class="text-xs font-extrabold text-blue-950">Plazo de pago con tarjeta de crédito</p>
                                <div class="mt-2.5 grid grid-cols-2 gap-2 sm:grid-cols-4">
                                    <template x-for="plan in installmentOptions" :key="plan.months">
                                        <button
                                            type="button"
                                            @click="selectedMonths = plan.months"
                                            :class="selectedMonths === plan.months
                                                ? 'border-blue-700 bg-blue-700 text-white'
                                                : 'border-slate-300 bg-white text-slate-900 hover:bg-slate-50'"
                                            class="rounded-xl border-2 px-2 py-2 text-center text-xs font-bold transition-colors focus:outline-none focus:ring-4 focus:ring-blue-600"
                                            x-text="plan.label">
                                        </button>
                                    </template>
                                </div>
                                <p class="mt-2.5 text-xs font-semibold text-slate-700">
                                    Pago mensual estimado: <strong class="text-blue-900" x-text="formatMoney(monthlyPayment)"></strong>
                                    <span x-show="selectedMonths > 1"> durante <span x-text="selectedMonths"></span> meses</span>.
                                </p>
                            </div>

                            <div x-show="paymentMode === 'debito'"
                                 class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-3.5 text-xs font-semibold text-emerald-950">
                                Pago en <strong>1 sola exhibición</strong>. El total se restará inmediatamente de tu saldo disponible y se guardará en tu historial.
                            </div>

                            <div class="flex items-center justify-between border-t border-slate-200 pt-3">
                                <span class="text-base font-bold text-slate-700">Total a pagar</span>
                                <span class="text-2xl font-extrabold text-slate-900" x-text="formatMoney(cartTotal)"></span>
                            </div>

                            <button
                                type="button"
                                @click="checkout()"
                                :disabled="!canAfford || isProcessing"
                                :class="paymentMode === 'credito'
                                    ? 'bg-blue-700 hover:bg-blue-800 focus:ring-blue-600'
                                    : 'bg-emerald-700 hover:bg-emerald-800 focus:ring-emerald-600'"
                                class="flex w-full items-center justify-center rounded-xl px-5 py-4 text-base font-bold text-white shadow-md disabled:cursor-not-allowed disabled:bg-slate-400 focus:outline-none focus:ring-4">
                                <span x-text="isProcessing
                                    ? 'Guardando compra...'
                                    : (!canAfford
                                        ? (paymentMode === 'credito' ? 'Línea de crédito insuficiente' : 'Saldo disponible insuficiente')
                                        : (paymentMode === 'credito' ? 'Pagar con tarjeta de crédito' : 'Pagar con tarjeta de débito'))"></span>
                            </button>
                        </div>

                        <div x-show="purchaseReceipt"
                             style="display: none;"
                             role="status"
                             class="mt-5 rounded-2xl border-2 border-emerald-600 bg-emerald-50 p-4 text-xs text-slate-800">
                            <p class="text-sm font-extrabold text-emerald-950">Compra aprobada y guardada</p>
                            <p class="mt-1" x-text="purchaseReceipt"></p>
                        </div>

                    </section>

                    <p class="rounded-2xl border border-slate-200 bg-white p-4 text-xs leading-relaxed text-slate-600">
                        <strong>Nota importante:</strong> FinanFlow es un simulador educativo y no es un banco real. Los precios, saldos, líneas de crédito y promociones a meses sin intereses son ficticios para fines de práctica.
                    </p>

                </aside>

            </div>
        </div>
    </main>

    <!-- PIE DE PÁGINA -->
    <footer class="border-t border-slate-200 bg-white py-6">
        <div class="mx-auto max-w-7xl px-4 text-center sm:px-6 lg:px-8">
            <p class="text-sm font-medium text-slate-600">
                FinanFlow Store — Simulador educativo de compras con tarjeta de crédito y débito.
            </p>
        </div>
    </footer>

    <!-- FONDO OSCURO DE LA GUÍA -->
    <div x-show="tourActive"
         style="display: none;"
         class="fixed inset-0 z-30 bg-slate-950/75"
         aria-hidden="true">
    </div>

    <!-- VENTANA FLOTANTE DE LA GUÍA -->
    <div x-show="tourActive"
         style="display: none;"
         class="fixed bottom-4 left-4 right-4 z-50 mx-auto max-w-lg rounded-2xl border-2 border-amber-600 bg-white p-6 shadow-2xl sm:bottom-6 sm:left-auto sm:right-6"
         role="dialog"
         aria-modal="true"
         aria-labelledby="tour-title">

        <div class="flex items-center justify-between gap-2">
            <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-extrabold text-amber-950"
                  x-text="'Paso ' + (stepIndex + 1) + ' de ' + steps.length"></span>
            <button
                type="button"
                @click="closeTour()"
                class="rounded-lg px-2.5 py-1 text-sm font-bold text-slate-700 underline hover:bg-slate-100 focus:outline-none focus:ring-4 focus:ring-amber-600">
                Cerrar guía
            </button>
        </div>

        <h2 id="tour-title" class="mt-3 text-xl font-extrabold text-slate-900" x-text="currentStep.title"></h2>
        <p class="mt-2 text-sm leading-relaxed text-slate-700" x-text="currentStep.description"></p>
        <p class="mt-3 rounded-xl border border-amber-300 bg-amber-50 p-3 text-xs font-bold text-slate-900" x-text="currentStep.tip"></p>

        <div class="mt-5 flex items-center justify-between gap-3">
            <button
                type="button"
                @click="prevStep()"
                :disabled="stepIndex === 0"
                class="rounded-xl border-2 border-slate-300 bg-white px-4 py-2 text-sm font-bold text-slate-900 hover:bg-slate-100 disabled:opacity-40 focus:outline-none focus:ring-4 focus:ring-amber-600">
                Anterior
            </button>

            <button
                type="button"
                @click="nextStep()"
                class="rounded-xl bg-amber-600 px-5 py-2 text-sm font-bold text-white hover:bg-amber-700 focus:outline-none focus:ring-4 focus:ring-amber-600"
                x-text="stepIndex === steps.length - 1 ? 'Finalizar guía' : 'Siguiente paso'">
            </button>
        </div>
    </div>

</div>

<script>
function tiendaSimulada() {
    return {
        paymentMode: 'debito',
        isProcessing: false,

        // Saldos reales traídos desde la base de datos
        debitBalance: {{ $cuenta->saldo_debito ?? 12500 }},
        creditAvailable: {{ ($cuenta->limite_credito ?? 15000) - ($cuenta->deuda_credito ?? 3400) }},

        selectedMonths: 1,
        installmentOptions: [
            { months: 1, label: 'Contado' },
            { months: 3, label: '3 MSI' },
            { months: 6, label: '6 MSI' },
            { months: 12, label: '12 MSI' }
        ],

        selectedCategory: 'Todos',
        categories: ['Todos', 'Supermercado', 'Tecnología', 'Hogar', 'Educación'],
        products: [
            {
                id: 1,
                category: 'Supermercado',
                name: 'Despensa semanal completa',
                description: 'Frutas, verduras, lácteos y artículos básicos para la semana.',
                price: 1350,
                msiEligible: false
            },
            {
                id: 2,
                category: 'Tecnología',
                name: 'Audífonos inalámbricos',
                description: 'Cancelación de ruido y estuche de carga rápida.',
                price: 2400,
                msiEligible: true
            },
            {
                id: 3,
                category: 'Hogar',
                name: 'Cafetera programable',
                description: 'Capacidad de 12 tazas con filtro reutilizable.',
                price: 1800,
                msiEligible: true
            },
            {
                id: 4,
                category: 'Educación',
                name: 'Curso anual de idiomas',
                description: 'Acceso completo a clases en vivo y certificados.',
                price: 3600,
                msiEligible: true
            },
            {
                id: 5,
                category: 'Tecnología',
                name: 'Laptop para estudio y trabajo',
                description: 'Procesador rápido, 16 GB de memoria y pantalla Full HD.',
                price: 11400,
                msiEligible: true
            },
            {
                id: 6,
                category: 'Hogar',
                name: 'Pago de recibos del hogar',
                description: 'Luz, agua e internet del mes en curso.',
                price: 1100,
                msiEligible: false
            }
        ],

        cart: [],
        purchaseReceipt: '',

        tourActive: false,
        stepIndex: 0,

        steps: [
            {
                target: 'mode-switcher',
                title: '1. Tipo de tarjeta activa (Débito o Crédito)',
                description: 'La tienda detecta automáticamente desde qué tarjeta entraste, pero aquí puedes cambiar entre débito y crédito cuando quieras para comparar cómo funciona el cobro en cada una.',
                tip: 'En débito usas tu propio dinero; en crédito usas la línea prestada por el banco.'
            },
            {
                target: 'catalog-panel',
                title: '2. Catálogo de artículos',
                description: 'Explora los productos por categoría y agrega uno o varios al carrito. Observa que los artículos mayores suelen aplicar a meses sin intereses cuando pagas con crédito.',
                tip: 'Evita diferir gastos diarios como el súper a muchos meses; resérvalo para bienes duraderos.'
            },
            {
                target: 'active-card-box',
                title: '3. Saldo o crédito disponible',
                description: 'Aquí ves cuánto dinero tienes disponible en tu tarjeta antes de pagar. Si el total de tu carrito supera este monto, la compra será rechazada.',
                tip: 'En crédito, aunque compres a meses sin intereses, el banco bloquea el monto total de tu línea de crédito desde el primer día.'
            },
            {
                target: 'cart-panel',
                title: '4. Carrito y confirmación de pago',
                description: 'Revisa las cantidades de tus artículos, elige el plazo si pagas con crédito y confirma la compra para ver el descuento inmediato en tu saldo o línea disponible.',
                tip: 'Siempre revisa el total antes de autorizar cualquier pago en tiendas físicas o digitales.'
            }
        ],

        initStore() {
            const params = new URLSearchParams(window.location.search);
            const origin = params.get('origen');
            if (origin === 'credito' || origin === 'debito') {
                this.paymentMode = origin;
            }
        },

        get returnUrl() {
            if (this.paymentMode === 'credito') {
                return "{{ Route::has('credito') ? route('credito') : url('/credito') }}";
            }
            return "{{ Route::has('debito') ? route('debito') : url('/debito') }}";
        },

        get filteredProducts() {
            if (this.selectedCategory === 'Todos') return this.products;
            return this.products.filter(p => p.category === this.selectedCategory);
        },

        get totalItems() {
            return this.cart.reduce((sum, item) => sum + item.qty, 0);
        },

        get cartTotal() {
            return this.cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
        },

        // ====== INICIO PARTE ASISTIDA CON IA (Cálculo de mensualidad MSI y validación de saldo disponible) ======
        get monthlyPayment() {
            if (this.paymentMode !== 'credito' || this.selectedMonths <= 1) {
                return this.cartTotal;
            }
            return Math.ceil(this.cartTotal / this.selectedMonths);
        },

        get canAfford() {
            if (this.cartTotal <= 0) return false;
            if (this.paymentMode === 'credito') {
                return this.cartTotal <= this.creditAvailable;
            }
            return this.cartTotal <= this.debitBalance;
        },
        // ====== FIN PARTE ASISTIDA CON IA ======

        get currentStep() {
            return this.steps[this.stepIndex] || this.steps[0];
        },

        isHighlighted(targetName) {
            return this.tourActive && this.currentStep.target === targetName;
        },

        startTour() {
            this.stepIndex = 0;
            this.tourActive = true;
        },

        nextStep() {
            if (this.stepIndex < this.steps.length - 1) {
                this.stepIndex++;
            } else {
                this.closeTour();
            }
        },

        prevStep() {
            if (this.stepIndex > 0) {
                this.stepIndex--;
            }
        },

        closeTour() {
            this.tourActive = false;
        },

        setMode(mode) {
            this.paymentMode = mode;
            this.selectedMonths = 1;
            this.purchaseReceipt = '';
        },

        addToCart(product) {
            this.purchaseReceipt = '';
            const existing = this.cart.find(item => item.id === product.id);
            if (existing) {
                existing.qty++;
            } else {
                this.cart.push({
                    id: product.id,
                    name: product.name,
                    price: product.price,
                    qty: 1
                });
            }
        },

        increaseQty(id) {
            const item = this.cart.find(i => i.id === id);
            if (item) item.qty++;
        },

        decreaseQty(id) {
            const index = this.cart.findIndex(i => i.id === id);
            if (index === -1) return;
            if (this.cart[index].qty > 1) {
                this.cart[index].qty--;
            } else {
                this.cart.splice(index, 1);
            }
        },

        clearCart() {
            this.cart = [];
            this.selectedMonths = 1;
        },

        // ====== INICIO PARTE ASISTIDA CON IA (Petición Fetch asíncrona con token CSRF hacia Laravel) ======
        async checkout() {
            if (!this.canAfford || this.isProcessing) return;

            this.isProcessing = true;
            const paidAmount = this.cartTotal;
            const resumen = this.cart.map(item => `${item.name} (x${item.qty})`).join(', ');

            try {
                const response = await fetch("{{ route('compras.pagar') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        tipo_tarjeta: this.paymentMode,
                        total: paidAmount,
                        resumen_articulos: resumen,
                        meses: this.selectedMonths
                    })
                });

                const data = await response.json();

                if (!response.ok) {
                    this.purchaseReceipt = data.error || 'No se pudo procesar la compra.';
                    this.isProcessing = false;
                    return;
                }

                if (this.paymentMode === 'credito') {
                    this.creditAvailable = Number(data.nuevo_credito_disponible);
                    const planText = this.selectedMonths > 1
                        ? `a ${this.selectedMonths} meses sin intereses (${this.formatMoney(this.monthlyPayment)} al mes)`
                        : 'en 1 sola exhibición';

                    this.purchaseReceipt = `Pagaste ${this.formatMoney(paidAmount)} con tu tarjeta de crédito ${planText}. Tu crédito disponible restante es ${this.formatMoney(this.creditAvailable)}.`;
                } else {
                    this.debitBalance = Number(data.nuevo_saldo_debito);
                    this.purchaseReceipt = `Pagaste ${this.formatMoney(paidAmount)} con tu tarjeta de débito en 1 sola exhibición. Tu saldo disponible restante es ${this.formatMoney(this.debitBalance)}.`;
                }

                this.cart = [];
                this.selectedMonths = 1;
            } catch (error) {
                this.purchaseReceipt = 'Ocurrió un error de conexión al guardar la compra.';
            } finally {
                this.isProcessing = false;
            }
        },
        // ====== FIN PARTE ASISTIDA CON IA ======

        formatMoney(amount) {
            return new Intl.NumberFormat('es-MX', {
                style: 'currency',
                currency: 'MXN',
                maximumFractionDigits: 0
            }).format(amount);
        }
    };
}
</script>
<x-security-footer />
</body>
</html>
