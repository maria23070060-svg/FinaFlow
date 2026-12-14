<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Retirar efectivo - FinanFlow</title>
    <!-- Jalamos Tailwind para darle el diseño de banca real sin escribir CSS eterno -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Jalamos Alpine.js para generar códigos sin tarjeta, calcular comisiones y correr la guía -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-100 text-slate-900 antialiased selection:bg-emerald-700 selection:text-white">

<!-- Contenedor general: la guía arranca apagada hasta que el usuario le dé clic a "Iniciar guía" -->
<div x-data="bancaRetiro()"
     @keydown.window.escape="if (tourActive) closeTour()"
     class="min-h-screen flex flex-col">

    <!-- Atajo invisible para quienes navegan con la tecla Tab: brinca directo al contenido -->
    <a href="#contenido-principal"
       class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:rounded-xl focus:bg-emerald-800 focus:px-4 focus:py-3 focus:text-base focus:font-bold focus:text-white focus:shadow-lg">
        Saltar al contenido principal
    </a>

    <!-- BARRA DE ARRIBA -->
    <header class="sticky top-0 z-30 border-b border-slate-200 bg-white shadow-sm">
        <nav class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8" aria-label="Navegación de retiros">
            <div class="flex min-h-[4.5rem] flex-wrap items-center justify-between gap-3 py-3">

                <!-- Logo y nombre del banco -->
                <a href="{{ Route::has('debito') ? route('debito') : url('/debito') }}"
                   class="inline-flex items-center gap-2.5 rounded-xl p-1 focus:outline-none focus:ring-4 focus:ring-emerald-600">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-700 text-xl font-extrabold text-white" aria-hidden="true">
                        FF
                    </span>
                    <div>
                        <span class="block text-xl font-extrabold leading-none tracking-tight text-slate-900">
                            Banco Finan<span class="text-blue-700">Flow</span>
                        </span>
                        <span class="mt-0.5 block text-xs font-semibold text-slate-500">
                            Retiro de efectivo
                        </span>
                    </div>
                </a>

                <!-- Botón para iniciar la guía y regresar a la tarjeta -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <button
                        type="button"
                        @click="startTour()"
                        class="inline-flex items-center justify-center rounded-xl bg-emerald-700 px-4 py-2 text-sm font-bold text-white shadow-sm hover:bg-emerald-800 focus:outline-none focus:ring-4 focus:ring-emerald-600 sm:text-base">
                        <span>Iniciar guía</span>
                    </button>

                    <a href="{{ Route::has('debito') ? route('debito') : url('/debito') }}"
                       class="inline-flex items-center justify-center rounded-xl border-2 border-slate-300 bg-slate-100 px-3.5 py-2 text-sm font-bold text-slate-900 hover:bg-slate-200 focus:outline-none focus:ring-4 focus:ring-emerald-600 sm:text-base">
                        <span>Volver a mi tarjeta</span>
                    </a>
                </div>

            </div>
        </nav>
    </header>

    <!-- CONTENIDO PRINCIPAL -->
    <main id="contenido-principal" class="flex-1 py-8 sm:py-10">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

            <!-- Encabezado de sección -->
            <div class="mb-6">
                <p class="text-sm font-bold text-emerald-800">
                    Banco FinanFlow • Disposición de efectivo en cajero automático
                </p>
                <h1 class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                    Retirar efectivo
                </h1>
                <p class="mt-1 text-base text-slate-600">
                    Genera un código para retirar sin tarjeta o practica cómo funcionan las comisiones en cajeros automáticos.
                </p>
            </div>

            <!-- CUADRÍCULA DE DOS COLUMNAS: CONFIGURACIÓN DEL RETIRO (IZQUIERDA) + CÓDIGO GENERADO E HISTORIAL (DERECHA) -->
            <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12">

                <!-- COLUMNA IZQUIERDA (7 COLUMNAS): FORMULARIO DE RETIRO -->
                <section aria-labelledby="titulo-retiro" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-md sm:p-8 lg:col-span-7">

                    <h2 id="titulo-retiro" class="text-xl font-extrabold text-slate-900">
                        Configura tu retiro
                    </h2>

                    <!-- 1. SALDO DISPONIBLE Y LÍMITE DIARIO -->
                    <div :class="isHighlighted('balance-limit') ? 'relative z-40 ring-4 ring-amber-400' : ''"
                         class="mt-5 grid grid-cols-1 gap-3 rounded-2xl border border-emerald-200 bg-emerald-50/70 p-4 sm:grid-cols-2 transition-all">
                        <div>
                            <p class="text-xs font-bold text-emerald-950">Saldo disponible en cuenta</p>
                            <p class="mt-0.5 text-2xl font-extrabold text-emerald-800" x-text="formatMoney(balance)"></p>
                        </div>
                        <div class="sm:border-l sm:border-emerald-200 sm:pl-4">
                            <p class="text-xs font-bold text-emerald-950">Límite diario en cajero</p>
                            <p class="mt-0.5 text-xl font-extrabold text-slate-900" x-text="formatMoney(dailyLimitRemaining) + ' restantes'"></p>
                        </div>
                    </div>

                    <!-- 2. MODALIDAD DE RETIRO (SIN TARJETA VS. CON TARJETA FÍSICA) -->
                    <div :class="isHighlighted('withdraw-mode') ? 'relative z-40 rounded-2xl bg-white p-3 ring-4 ring-amber-400' : ''"
                         class="mt-6 transition-all">
                        <p class="text-sm font-bold text-slate-900">1. Elige cómo quieres retirar</p>

                        <div class="mt-2.5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <button
                                type="button"
                                @click="setMode('sin_tarjeta')"
                                :aria-pressed="(mode === 'sin_tarjeta').toString()"
                                :class="mode === 'sin_tarjeta'
                                    ? 'border-emerald-700 bg-emerald-50 ring-2 ring-emerald-700'
                                    : 'border-slate-200 bg-slate-50 hover:border-slate-400'"
                                class="rounded-2xl border-2 p-4 text-left transition-colors focus:outline-none focus:ring-4 focus:ring-emerald-600">
                                <span class="inline-block rounded-md bg-emerald-700 px-2 py-0.5 text-xs font-bold text-white">
                                    Recomendado
                                </span>
                                <p class="mt-2 text-base font-extrabold text-slate-900">Retiro sin tarjeta</p>
                                <p class="mt-1 text-xs text-slate-600">
                                    Genera una clave temporal de 12 dígitos y retira sin insertar tu plástico.
                                </p>
                            </button>

                            <button
                                type="button"
                                @click="setMode('con_tarjeta')"
                                :aria-pressed="(mode === 'con_tarjeta').toString()"
                                :class="mode === 'con_tarjeta'
                                    ? 'border-blue-700 bg-blue-50 ring-2 ring-blue-700'
                                    : 'border-slate-200 bg-slate-50 hover:border-slate-400'"
                                class="rounded-2xl border-2 p-4 text-left transition-colors focus:outline-none focus:ring-4 focus:ring-blue-600">
                                <span class="inline-block rounded-md bg-slate-200 px-2 py-0.5 text-xs font-bold text-slate-800">
                                    Cajero automático
                                </span>
                                <p class="mt-2 text-base font-extrabold text-slate-900">Con tarjeta física</p>
                                <p class="mt-1 text-xs text-slate-600">
                                    Simula el retiro insertando tu tarjeta y digitando tu NIP de 4 números.
                                </p>
                            </button>
                        </div>
                    </div>

                    <!-- 3. SELECCIÓN DE CAJERO (SOLO CUANDO ES CON TARJETA FÍSICA) -->
                    <div x-show="mode === 'con_tarjeta'"
                         style="display: none;"
                         :class="isHighlighted('atm-network') ? 'relative z-40 rounded-2xl bg-white p-3 ring-4 ring-amber-400' : ''"
                         class="mt-6 transition-all">
                        <p class="text-sm font-bold text-slate-900">2. Selecciona el cajero automático</p>

                        <div class="mt-2.5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <button
                                type="button"
                                @click="atmType = 'propio'"
                                :class="atmType === 'propio'
                                    ? 'border-emerald-700 bg-emerald-50 ring-2 ring-emerald-700'
                                    : 'border-slate-200 bg-white hover:bg-slate-50'"
                                class="rounded-xl border-2 p-3.5 text-left focus:outline-none focus:ring-4 focus:ring-emerald-600">
                                <p class="text-sm font-extrabold text-slate-900">Cajero Banco FinanFlow</p>
                                <p class="mt-0.5 text-xs font-bold text-emerald-700">Comisión: $0 MXN</p>
                            </button>

                            <button
                                type="button"
                                @click="atmType = 'externo'"
                                :class="atmType === 'externo'
                                    ? 'border-amber-600 bg-amber-50 ring-2 ring-amber-600'
                                    : 'border-slate-200 bg-white hover:bg-slate-50'"
                                class="rounded-xl border-2 p-3.5 text-left focus:outline-none focus:ring-4 focus:ring-amber-600">
                                <p class="text-sm font-extrabold text-slate-900">Cajero de otro banco</p>
                                <p class="mt-0.5 text-xs font-bold text-amber-800">Comisión simulada: $30 MXN</p>
                            </button>
                        </div>
                    </div>

                    <!-- 4. MONTO A RETIRAR (MÚLTIPLOS DE $100 COMO EN CAJEROS REALES) -->
                    <div :class="isHighlighted('amount-selection') ? 'relative z-40 rounded-2xl bg-white p-3 ring-4 ring-amber-400' : ''"
                         class="mt-6 transition-all">
                        <label for="monto-retiro" class="block text-sm font-bold text-slate-900">
                            <span x-text="mode === 'con_tarjeta' ? '3. Monto a retirar (Múltiplos de $100)' : '2. Monto a retirar (Múltiplos de $100)'"></span>
                        </label>

                        <!-- Botones de montos rápidos -->
                        <div class="mt-2.5 grid grid-cols-3 gap-2.5 sm:grid-cols-5">
                            <template x-for="preset in [100, 200, 500, 1000, 2000]" :key="preset">
                                <button
                                    type="button"
                                    @click="amount = preset; errorMessage = ''"
                                    :class="amount === preset
                                        ? 'border-emerald-700 bg-emerald-700 text-white'
                                        : 'border-slate-300 bg-slate-50 text-slate-900 hover:bg-slate-100'"
                                    class="rounded-xl border-2 py-2.5 text-sm font-extrabold transition-colors focus:outline-none focus:ring-4 focus:ring-emerald-600"
                                    x-text="formatMoney(preset)">
                                </button>
                            </template>
                        </div>

                        <div class="relative mt-3">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-lg font-extrabold text-slate-500">$</span>
                            <input
                                id="monto-retiro"
                                type="number"
                                min="100"
                                step="100"
                                x-model.number="amount"
                                placeholder="Otro monto (ej. 300, 800)"
                                class="block w-full rounded-xl border-2 border-slate-300 bg-white py-3 pl-9 pr-4 text-lg font-extrabold text-slate-900 placeholder:font-normal placeholder:text-slate-400 focus:border-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-600/20">
                        </div>
                        <p class="mt-1 text-xs text-slate-500">
                            Los cajeros automáticos entregan billetes en múltiplos de $100 MXN.
                        </p>
                    </div>

                    <!-- RESUMEN DE DESCUENTO TOTAL (MONTO + COMISIÓN SI APLICA) -->
                    <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                        <div class="flex items-center justify-between text-xs font-semibold text-slate-600">
                            <span>Efectivo a recibir</span>
                            <span class="font-bold text-slate-900" x-text="formatMoney(Number(amount) || 0)"></span>
                        </div>
                        <div class="mt-1.5 flex items-center justify-between text-xs font-semibold text-slate-600">
                            <span>Comisión por uso de cajero</span>
                            <span :class="commissionFee > 0 ? 'font-bold text-amber-800' : 'font-bold text-emerald-700'"
                                  x-text="formatMoney(commissionFee)"></span>
                        </div>
                        <div class="mt-2.5 flex items-center justify-between border-t border-slate-200 pt-2.5">
                            <span class="text-sm font-extrabold text-slate-900">Total a descontar de tu cuenta</span>
                            <span class="text-xl font-extrabold text-slate-900" x-text="formatMoney(totalDeduction)"></span>
                        </div>
                    </div>

                    <!-- Mensaje de error si falta algo o no es múltiplo de $100 -->
                    <div x-show="errorMessage"
                         style="display: none;"
                         role="alert"
                         class="mt-4 rounded-xl border-2 border-red-300 bg-red-50 p-4 text-sm font-bold text-red-900"
                         x-text="errorMessage">
                    </div>

                    <!-- BOTÓN PRINCIPAL PARA EJECUTAR EL RETIRO -->
                    <div class="mt-6">
                        <button
                            type="button"
                            @click="processWithdraw()"
                            :class="isHighlighted('btn-confirm-withdraw') ? 'relative z-40 ring-4 ring-amber-400' : ''"
                            class="flex w-full items-center justify-center rounded-xl bg-emerald-700 px-6 py-4 text-lg font-bold text-white shadow-md hover:bg-emerald-800 focus:outline-none focus:ring-4 focus:ring-emerald-600">
                            <span x-text="mode === 'sin_tarjeta' ? 'Generar código de retiro sin tarjeta' : 'Simular retiro en cajero'"></span>
                        </button>
                    </div>

                    <!-- Nota educativa -->
                    <p class="mt-6 rounded-xl border border-slate-200 bg-slate-50 p-3.5 text-xs leading-relaxed text-slate-600">
                        <strong>Nota importante:</strong> FinanFlow es una plataforma educativa y no es un banco real. Los códigos generados son ficticios y las comisiones de cajeros externos varían según cada banco real.
                    </p>

                </section>

                <!-- COLUMNA DERECHA (5 COLUMNAS): CÓDIGO DE RETIRO GENERADO E HISTORIAL -->
                <aside aria-label="Código de retiro e historial" class="space-y-6 lg:col-span-5">

                    <!-- COMPROBANTE / CÓDIGO DE RETIRO SIN TARJETA -->
                    <section aria-labelledby="titulo-codigo-retiro"
                             :class="isHighlighted('code-panel') ? 'relative z-40 ring-4 ring-amber-400' : ''"
                             class="rounded-3xl border border-slate-200 bg-white p-6 shadow-md">

                        <div class="flex items-center justify-between gap-2">
                            <h2 id="titulo-codigo-retiro" class="text-lg font-extrabold text-slate-900">
                                Comprobante de retiro
                            </h2>
                            <span class="rounded-md bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-900">
                                Vigencia 24 h
                            </span>
                        </div>

                        <!-- Cuando aún no se realiza un retiro -->
                        <div x-show="!lastWithdraw"
                             class="mt-4 rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center">
                            <p class="text-sm font-bold text-slate-700">Sin retiros en esta sesión</p>
                            <p class="mt-1 text-xs leading-relaxed text-slate-500">
                                Selecciona un monto y genera tu código de retiro sin tarjeta o simula tu disposición en cajero.
                            </p>
                        </div>

                        <!-- Detalle del retiro generado -->
                        <div x-show="lastWithdraw"
                             style="display: none;"
                             class="mt-4 rounded-2xl border-2 border-emerald-600 bg-emerald-50/60 p-5">

                            <div class="border-b border-emerald-200 pb-3 text-center">
                                <span class="inline-block rounded-full bg-emerald-700 px-3 py-1 text-xs font-bold text-white"
                                      x-text="lastWithdraw ? lastWithdraw.badge : ''"></span>
                                <p class="mt-2 text-3xl font-extrabold text-slate-900"
                                   x-text="lastWithdraw ? formatMoney(lastWithdraw.amount) : ''"></p>
                                <p class="mt-0.5 text-xs font-semibold text-slate-600"
                                   x-text="lastWithdraw ? lastWithdraw.subtitle : ''"></p>
                            </div>

                            <!-- Si fue retiro sin tarjeta, muestra los 12 dígitos + clave de seguridad de 4 dígitos -->
                            <div x-show="lastWithdraw && lastWithdraw.isCardless" class="mt-4 space-y-3">
                                <div class="rounded-xl border border-emerald-200 bg-white p-3 text-center">
                                    <p class="text-xs font-semibold text-slate-500">Referencia de retiro (12 dígitos)</p>
                                    <p class="mt-1 font-mono text-lg font-extrabold tracking-wider text-slate-900"
                                       x-text="lastWithdraw ? lastWithdraw.referenceCode : ''"></p>
                                </div>

                                <div class="rounded-xl border border-emerald-200 bg-white p-3 text-center">
                                    <p class="text-xs font-semibold text-slate-500">Clave de seguridad (4 dígitos)</p>
                                    <p class="mt-1 font-mono text-xl font-extrabold tracking-widest text-emerald-800"
                                       x-text="lastWithdraw ? lastWithdraw.securityPin : ''"></p>
                                </div>
                            </div>

                            <!-- Si fue retiro con tarjeta física -->
                            <div x-show="lastWithdraw && !lastWithdraw.isCardless" class="mt-4 space-y-2 text-xs">
                                <div class="flex justify-between">
                                    <span class="font-semibold text-slate-500">Cajero utilizado</span>
                                    <span class="font-bold text-slate-900" x-text="lastWithdraw ? lastWithdraw.atmLabel : ''"></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="font-semibold text-slate-500">Comisión cobrada</span>
                                    <span class="font-bold text-slate-900" x-text="lastWithdraw ? formatMoney(lastWithdraw.fee) : ''"></span>
                                </div>
                            </div>

                        </div>

                    </section>

                    <!-- HISTORIAL DE RETIROS RECIENTES -->
                    <section aria-labelledby="titulo-historial-retiros" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-md">
                        <h2 id="titulo-historial-retiros" class="text-lg font-extrabold text-slate-900">
                            Retiros recientes
                        </h2>
                        <p class="mt-1 text-xs text-slate-600">
                            Disposiciones de efectivo realizadas desde tu cuenta.
                        </p>

                        <ul class="mt-4 divide-y divide-slate-200 rounded-2xl border border-slate-200 bg-slate-50/60 px-4">
                            <template x-for="item in history" :key="item.id">
                                <li class="flex items-center justify-between gap-3 py-3">
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-bold text-slate-900" x-text="item.title"></p>
                                        <p class="truncate text-xs text-slate-500" x-text="item.detail"></p>
                                    </div>
                                    <p class="shrink-0 text-sm font-extrabold text-slate-900" x-text="'-' + formatMoney(item.total)"></p>
                                </li>
                            </template>
                        </ul>
                    </section>

                    <!-- Consejos de seguridad en el cajero -->
                    <section aria-label="Seguridad en cajeros" class="rounded-3xl border border-blue-200 bg-blue-50/70 p-6">
                        <h3 class="text-sm font-extrabold text-blue-950">
                            Seguridad al retirar efectivo
                        </h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-slate-800">
                            Cubre siempre el teclado con tu mano al escribir tu NIP o clave de retiro, nunca aceptes ayuda de desconocidos en el cajero y guarda tu efectivo antes de salir de la cabina.
                        </p>
                    </section>

                </aside>

            </div>
        </div>
    </main>

    <!-- PIE DE PÁGINA -->
    <footer class="border-t border-slate-200 bg-white py-6">
        <div class="mx-auto max-w-7xl px-4 text-center sm:px-6 lg:px-8">
            <p class="text-sm font-medium text-slate-600">
                Banco FinanFlow — Simulador educativo de retiro de efectivo en cajero automático.
            </p>
        </div>
    </footer>

    <!-- FONDO OSCURO CUANDO SE PRENDE LA GUÍA -->
    <div x-show="tourActive"
         style="display: none;"
         class="fixed inset-0 z-30 bg-slate-950/75"
         aria-hidden="true">
    </div>

    <!-- VENTANA FLOTANTE DE LA GUÍA EXPLICATIVA -->
    <div x-show="tourActive"
         style="display: none;"
         class="fixed bottom-4 left-4 right-4 z-50 mx-auto max-w-lg rounded-2xl border-2 border-emerald-700 bg-white p-6 shadow-2xl sm:bottom-6 sm:left-auto sm:right-6"
         role="dialog"
         aria-modal="true"
         aria-labelledby="tour-title">

        <div class="flex items-center justify-between gap-2">
            <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-extrabold text-emerald-900"
                  x-text="'Paso ' + (stepIndex + 1) + ' de ' + steps.length"></span>
            <button
                type="button"
                @click="closeTour()"
                class="rounded-lg px-2.5 py-1 text-sm font-bold text-slate-700 underline hover:bg-slate-100 focus:outline-none focus:ring-4 focus:ring-emerald-600">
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
                class="rounded-xl border-2 border-slate-300 bg-white px-4 py-2 text-sm font-bold text-slate-900 hover:bg-slate-100 disabled:opacity-40 focus:outline-none focus:ring-4 focus:ring-emerald-600">
                Anterior
            </button>

            <button
                type="button"
                @click="nextStep()"
                class="rounded-xl bg-emerald-700 px-5 py-2 text-sm font-bold text-white hover:bg-emerald-800 focus:outline-none focus:ring-4 focus:ring-emerald-600"
                x-text="stepIndex === steps.length - 1 ? 'Finalizar guía' : 'Siguiente paso'">
            </button>
        </div>
    </div>

</div>

<script>
function bancaRetiro() {
    return {
        // Estado inicial de la cuenta y límites diarios
        balance: 12500,
        dailyLimit: 9000,
        withdrawnToday: 0,

        // Modalidad y configuración
        mode: 'sin_tarjeta',
        atmType: 'propio',
        amount: 500,
        errorMessage: '',
        lastWithdraw: null,

        // Estado de la guía
        tourActive: false,
        stepIndex: 0,

        // Historial inicial de ejemplo
        history: [
            {
                id: 1,
                title: 'Retiro sin tarjeta',
                detail: 'Cajero automático • Hace 2 días',
                total: 600
            },
            {
                id: 2,
                title: 'Retiro en cajero propio',
                detail: 'Sin comisión • Hace 5 días',
                total: 1000
            }
        ],

        // Guía completa de 6 pasos explicando todo sobre los retiros en cajero
        steps: [
            {
                target: 'balance-limit',
                title: '1. Saldo disponible y límite diario de retiro',
                description: 'Además de tener saldo suficiente en tu cuenta, los bancos establecen un límite máximo diario para sacar efectivo en cajeros por tu propia seguridad en caso de robo o extravío.',
                tip: 'En muchas aplicaciones bancarias reales puedes modificar tu límite diario de retiro.'
            },
            {
                target: 'withdraw-mode',
                title: '2. Retiro sin tarjeta frente a tarjeta física',
                description: 'El retiro sin tarjeta te permite sacar efectivo usando solo una clave temporal desde tu celular, evitando meter tu plástico en el cajero y protegiéndote contra clonadores.',
                tip: 'También sirve si algún familiar necesita efectivo urgente y le compartes el código temporal.'
            },
            {
                target: 'amount-selection',
                title: '3. Montos en múltiplos de $100 MXN',
                description: 'Los cajeros automáticos solo dispensan billetes (normalmente de $100, $200 y $500), por lo que siempre debes pedir cantidades cerradas en múltiplos de $100.',
                tip: 'Si usas un cajero de otro banco, te cobrarán una comisión adicional por usar su red.'
            },
            {
                target: 'btn-confirm-withdraw',
                title: '4. Generar código o confirmar retiro',
                description: 'Al confirmar, el dinero se descuenta de tu saldo disponible y se genera tu referencia de retiro.',
                tip: 'Si generas un código sin tarjeta y no lo usas antes de 24 horas, el código vence y el dinero regresa intacto a tu cuenta.'
            },
            {
                target: 'code-panel',
                title: '5. Referencia y clave de seguridad en el cajero',
                description: 'En el cajero automático debes tocar la opción "Retiro sin tarjeta", escribir la referencia de 12 dígitos y confirmar con la clave de seguridad de 4 dígitos para recibir tus billetes.',
                tip: 'Nunca compartas esta clave con personas desconocidas ni la publiques en internet.'
            }
        ],

        get dailyLimitRemaining() {
            return Math.max(this.dailyLimit - this.withdrawnToday, 0);
        },

        get commissionFee() {
            if (this.mode === 'con_tarjeta' && this.atmType === 'externo') {
                return 30;
            }
            return 0;
        },

        get totalDeduction() {
            const val = Number(this.amount) || 0;
            return val > 0 ? val + this.commissionFee : 0;
        },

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

        setMode(newMode) {
            this.mode = newMode;
            this.errorMessage = '';
            if (newMode === 'sin_tarjeta') {
                this.atmType = 'propio';
            }
        },

        // ====== INICIO PARTE ASISTIDA CON IA (Validación de múltiplos de $100, límite diario y generación de referencia/NIP) ======
        // Valida y procesa el retiro simulado
        processWithdraw() {
            this.errorMessage = '';
            const val = Number(this.amount);

            if (!val || val < 100) {
                this.errorMessage = 'El monto mínimo para retirar en cajero es de $100 MXN.';
                return;
            }

            if (val % 100 !== 0) {
                this.errorMessage = 'Ingresa un monto en múltiplos de $100 MXN (por ejemplo: $200, $500, $800).';
                return;
            }

            if (val > this.dailyLimitRemaining) {
                this.errorMessage = `Este monto supera tu límite diario restante en cajero (${this.formatMoney(this.dailyLimitRemaining)}).`;
                return;
            }

            if (this.totalDeduction > this.balance) {
                this.errorMessage = 'Saldo insuficiente en tu cuenta para cubrir el retiro y la comisión.';
                return;
            }

            const fee = this.commissionFee;
            const total = this.totalDeduction;

            this.balance -= total;
            this.withdrawnToday += val;

            if (this.mode === 'sin_tarjeta') {
                const ref = Math.floor(100000000000 + Math.random() * 900000000000).toString();
                const formattedRef = ref.replace(/(\d{4})(\d{4})(\d{4})/, '$1 $2 $3');
                const pin = Math.floor(1000 + Math.random() * 9000).toString();

                this.lastWithdraw = {
                    isCardless: true,
                    badge: 'Código sin tarjeta listo',
                    amount: val,
                    subtitle: 'Válido por 24 horas en cajeros Banco FinanFlow',
                    referenceCode: formattedRef,
                    securityPin: pin
                };

                this.history.unshift({
                    id: Date.now(),
                    title: 'Retiro sin tarjeta generado',
                    detail: 'Ref. •••• ' + ref.slice(-4) + ' • Ahora mismo',
                    total: total
                });
            } else {
                const atmName = this.atmType === 'propio' ? 'Cajero Banco FinanFlow' : 'Cajero de otro banco';

                this.lastWithdraw = {
                    isCardless: false,
                    badge: 'Efectivo entregado',
                    amount: val,
                    subtitle: 'Operación realizada con tarjeta física',
                    atmLabel: atmName,
                    fee: fee
                };

                this.history.unshift({
                    id: Date.now(),
                    title: 'Retiro con tarjeta física',
                    detail: atmName + ' • Ahora mismo',
                    total: total
                });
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
