<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarjeta de crédito - FinanFlow</title>
    <!-- Jalamos Tailwind para darle el aspecto de banca real sin escribir CSS eterno -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Jalamos Alpine.js para manejar los botones de la tarjeta, fechas y la guía paso a paso -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-100 text-slate-900 antialiased selection:bg-blue-700 selection:text-white">

<!-- Contenedor general: la guía empieza apagada hasta que el usuario le dé clic a "Iniciar guía" -->
<div x-data="bancaCredito()"
     @keydown.window.escape="if (tourActive) closeTour()"
     class="min-h-screen flex flex-col">

    <!-- Atajo invisible para quienes navegan con la tecla Tab: brinca directo al contenido -->
    <a href="#contenido-principal"
       class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:rounded-xl focus:bg-blue-800 focus:px-4 focus:py-3 focus:text-base focus:font-bold focus:text-white focus:shadow-lg">
        Saltar al contenido principal
    </a>

    <!-- BARRA DE ARRIBA (estilo banca digital) -->
    <header class="sticky top-0 z-30 border-b border-slate-200 bg-white shadow-sm">
        <nav class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8" aria-label="Navegación principal">
            <div class="flex min-h-[4.5rem] flex-wrap items-center justify-between gap-3 py-3">

                <!-- Logo y nombre del banco -->
                <a href="{{ Route::has('dashboard') ? route('dashboard') : url('/dashboard') }}"
                   class="inline-flex items-center gap-2.5 rounded-xl p-1 focus:outline-none focus:ring-4 focus:ring-blue-600">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-700 text-xl font-extrabold text-white" aria-hidden="true">
                        FF
                    </span>
                    <div>
                        <span class="block text-xl font-extrabold leading-none tracking-tight text-slate-900">
                            Banco Finan<span class="text-blue-700">Flow</span>
                        </span>
                        <span class="mt-0.5 block text-xs font-semibold text-slate-500">
                            Banca digital
                        </span>
                    </div>
                </a>

                <!-- Botón para iniciar la guía y botón para volver al panel -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <button
                        type="button"
                        @click="startTour()"
                        class="inline-flex items-center justify-center rounded-xl bg-blue-700 px-4 py-2 text-sm font-bold text-white shadow-sm hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-600 sm:text-base">
                        <span>Iniciar guía</span>
                    </button>

                    <a href="{{ Route::has('dashboard') ? route('dashboard') : url('/dashboard') }}"
                       class="inline-flex items-center justify-center rounded-xl border-2 border-slate-300 bg-slate-100 px-3.5 py-2 text-sm font-bold text-slate-900 hover:bg-slate-200 focus:outline-none focus:ring-4 focus:ring-blue-600 sm:text-base">
                        <span>Volver al panel</span>
                    </a>
                </div>

            </div>
        </nav>
    </header>

    <!-- CONTENIDO PRINCIPAL -->
    <main id="contenido-principal" class="flex-1 py-8 sm:py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <!-- SALUDO PERSONALIZADO AL USUARIO LOGUEADO -->
            <div class="mb-6">
                <p class="text-sm font-bold text-blue-800">
                    Banco FinanFlow • Tarjeta de crédito clásica
                </p>
                <h1 class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                    ¡Hola, {{ Auth::user()->name ?? 'María' }}!
                </h1>
                <p class="mt-1 text-base text-slate-600">
                    Controla tu línea de crédito, revisa tus fechas de corte y pago y administra tus compras a plazos.
                </p>
            </div>

            <!-- CUADRÍCULA DE DOS COLUMNAS: TARJETA A LA IZQUIERDA + DATOS Y MOVIMIENTOS A LA DERECHA -->
            <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12">

                <!-- COLUMNA IZQUIERDA (7 COLUMNAS): TARJETA DE CRÉDITO Y OPERACIONES -->
                <section aria-labelledby="titulo-tarjeta-credito"
                         :class="isHighlighted('disclaimer') ? 'relative z-40 ring-4 ring-amber-400' : ''"
                         class="rounded-3xl border border-slate-200 bg-white p-6 shadow-md sm:p-8 lg:col-span-7">

                    <!-- Encabezado superior: Banco FinanFlow y estado de la tarjeta -->
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div :class="isHighlighted('bank-name') ? 'relative z-40 rounded-xl bg-slate-100 px-3 py-1.5 ring-4 ring-amber-400' : ''">
                            <h2 id="titulo-tarjeta-credito" class="text-lg font-extrabold text-slate-900">
                                Banco FinanFlow
                            </h2>
                            <p class="text-xs font-semibold text-slate-500">
                                Línea de crédito autorizada: <strong class="text-slate-800" x-text="formatMoney(creditLimit)"></strong>
                            </p>
                        </div>

                        <span :class="cardFrozen ? 'border-red-300 bg-red-50 text-red-900' : 'border-blue-200 bg-blue-50 text-blue-900'"
                              class="rounded-full border px-3 py-1 text-xs font-bold"
                              x-text="cardFrozen ? 'Tarjeta apagada' : 'Tarjeta activa'">
                        </span>
                    </div>

                    <!-- CRÉDITO DISPONIBLE VS. SALDO UTILIZADO (DEUDA ACTUAL) -->
                    <div :class="isHighlighted('credit-balance') ? 'relative z-40 ring-4 ring-amber-400' : ''"
                         class="mt-5 grid grid-cols-1 gap-4 rounded-2xl border border-blue-200 bg-blue-50/70 p-5 transition-all sm:grid-cols-2">
                        <div>
                            <p class="text-xs font-bold text-blue-950">Crédito disponible</p>
                            <p class="mt-1 text-3xl font-extrabold tracking-tight text-blue-800" x-text="formatMoney(creditAvailable)"></p>
                            <p class="mt-1 text-xs font-semibold text-blue-900">Monto libre para comprar hoy</p>
                        </div>

                        <div class="sm:border-l sm:border-blue-200 sm:pl-5">
                            <p class="text-xs font-bold text-slate-700">Saldo utilizado (Deuda actual)</p>
                            <p class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900" x-text="formatMoney(usedBalance)"></p>
                            <p class="mt-1 text-xs font-semibold text-slate-600">Dinero utilizado de tu línea</p>
                        </div>
                    </div>

                    <!-- PLÁSTICO VISUAL DE LA TARJETA DE CRÉDITO -->
                    <div :class="cardFrozen ? 'bg-slate-700 opacity-90' : 'bg-gradient-to-br from-slate-900 via-blue-950 to-slate-900'"
                         class="mt-6 rounded-2xl p-6 text-white shadow-xl transition-colors sm:p-7">

                        <!-- Marca del banco dentro del plástico -->
                        <div class="flex items-center justify-between">
                            <span class="text-lg font-extrabold tracking-tight text-white">
                                Banco FinanFlow
                            </span>
                            <span class="rounded-md border border-blue-400/40 bg-blue-900/60 px-2.5 py-0.5 text-xs font-bold text-blue-200">
                                Crédito
                            </span>
                        </div>

                        <!-- Chip decorativo de tarjeta bancaria -->
                        <div class="mt-5 flex items-center gap-3">
                            <div class="h-8 w-11 rounded-md border border-amber-300/60 bg-amber-200/20" aria-hidden="true"></div>
                            <span class="text-xs font-semibold text-slate-300">Tarjeta digital</span>
                        </div>

                        <!-- DATO 1: NÚMERO DE TARJETA -->
                        <div :class="isHighlighted('card-number') ? 'relative z-40 rounded-xl bg-slate-800 p-2.5 ring-4 ring-amber-400' : 'p-1'"
                             class="mt-5 transition-all">
                            <p class="text-xs font-semibold text-slate-300">Número de tarjeta</p>
                            <p class="mt-0.5 font-mono text-xl font-bold tracking-wider sm:text-2xl"
                               x-text="showCardData ? card.number : '•••• •••• •••• 4821'"></p>
                        </div>

                        <!-- FILA INFERIOR: VIGENCIA, CVV DINÁMICO Y TITULAR -->
                        <div class="mt-5 grid grid-cols-12 gap-2 border-t border-slate-700/80 pt-4">

                            <!-- DATO 2: VIGENCIA -->
                            <div :class="isHighlighted('card-expiry') ? 'relative z-40 rounded-xl bg-slate-800 p-2 ring-4 ring-amber-400' : 'p-1'"
                                 class="col-span-4 transition-all">
                                <p class="text-xs font-semibold text-slate-300">Vigencia</p>
                                <p class="mt-0.5 font-mono text-sm font-bold text-white sm:text-base" x-text="card.expiry"></p>
                            </div>

                            <!-- DATO 3: CVV DINÁMICO -->
                            <div :class="isHighlighted('card-cvv') ? 'relative z-40 rounded-xl bg-slate-800 p-2 ring-4 ring-amber-400' : 'p-1'"
                                 class="col-span-4 transition-all">
                                <p class="text-xs font-semibold text-slate-300">CVV dinámico</p>
                                <p class="mt-0.5 font-mono text-sm font-bold text-white sm:text-base"
                                   x-text="showCardData ? card.cvv : '•••'"></p>
                            </div>

                            <!-- DATO 4: TITULAR -->
                            <div :class="isHighlighted('card-holder') ? 'relative z-40 rounded-xl bg-slate-800 p-2 ring-4 ring-amber-400' : 'p-1'"
                                 class="col-span-4 text-right transition-all">
                                <p class="text-xs font-semibold text-slate-300">Titular</p>
                                <p class="mt-0.5 truncate text-sm font-bold text-white">
                                    {{ Auth::user()->name ?? 'María' }}
                                </p>
                            </div>

                        </div>
                    </div>

                    <!-- CONTROLES DE SEGURIDAD: MOSTRAR/OCULTAR Y APAGAR/ENCENDER -->
                    <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2">

                        <!-- Botón para mostrar u ocultar la información sensible -->
                        <button
                            x-ref="btnHide"
                            type="button"
                            @click="toggleCardData()"
                            :aria-pressed="showCardData.toString()"
                            :class="isHighlighted('btn-hide') ? 'relative z-40 ring-4 ring-amber-400' : ''"
                            class="flex items-center justify-center rounded-xl border-2 border-slate-300 bg-slate-50 px-4 py-3 text-sm font-bold text-slate-900 hover:bg-slate-100 focus:outline-none focus:ring-4 focus:ring-blue-600">
                            <span x-text="showCardData ? 'Ocultar información' : 'Mostrar información'"></span>
                        </button>

                        <!-- Botón para apagar o encender la tarjeta -->
                        <button
                            x-ref="btnFreeze"
                            type="button"
                            @click="toggleFreezeCard()"
                            :aria-pressed="cardFrozen.toString()"
                            :class="[
                                cardFrozen
                                    ? 'border-blue-700 bg-blue-50 text-blue-950 hover:bg-blue-100'
                                    : 'border-slate-300 bg-slate-50 text-slate-900 hover:bg-slate-100',
                                isHighlighted('btn-freeze') ? 'relative z-40 ring-4 ring-amber-400' : ''
                            ]"
                            class="flex items-center justify-center rounded-xl border-2 px-4 py-3 text-sm font-bold focus:outline-none focus:ring-4 focus:ring-blue-600">
                            <span x-text="cardFrozen ? 'Encender tarjeta' : 'Apagar tarjeta'"></span>
                        </button>

                    </div>

                    <!-- Mensaje rápido cuando muestras, ocultas o apagas la tarjeta -->
                    <div x-show="statusNotice"
                         style="display: none;"
                         role="status"
                         class="mt-4 rounded-xl border border-blue-300 bg-blue-50 px-4 py-3 text-sm font-semibold text-blue-950"
                         x-text="statusNotice">
                    </div>

                    <!-- SEPARADOR -->
                    <div class="my-6 border-t border-slate-200"></div>

                    <!-- OPCIONES DE ABAJO: PAGAR, COMPRAS DIFERIDAS, COMPRAS A MESES Y SIMULAR COMPRA -->
                    <div>
                        <p class="text-sm font-bold text-slate-700">Operaciones disponibles</p>

                        <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-4">

                            <!-- Enlace hacia pago.blade.php -->
                            <a href="{{ Route::has('pago') ? route('pago') : url('/pago') }}"
                               :class="isHighlighted('btn-pay') ? 'relative z-40 ring-4 ring-amber-400' : ''"
                               class="flex flex-col items-center justify-center rounded-2xl border-2 border-slate-200 bg-slate-50 p-4 text-center transition-colors hover:border-emerald-700 hover:bg-emerald-50/60 focus:outline-none focus:ring-4 focus:ring-emerald-600">
                                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-700 text-white" aria-hidden="true">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </span>
                                <span class="mt-2.5 text-sm font-extrabold text-slate-900">Pagar tarjeta</span>
                                <span class="mt-0.5 text-xs text-slate-600">Abonar saldo</span>
                            </a>

                            <!-- Enlace hacia diferir.blade.php -->
                            <a href="{{ Route::has('diferir') ? route('diferir') : url('/diferir') }}"
                               :class="isHighlighted('btn-defer') ? 'relative z-40 ring-4 ring-amber-400' : ''"
                               class="flex flex-col items-center justify-center rounded-2xl border-2 border-slate-200 bg-slate-50 p-4 text-center transition-colors hover:border-blue-700 hover:bg-blue-50/60 focus:outline-none focus:ring-4 focus:ring-blue-600">
                                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-700 text-white" aria-hidden="true">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </span>
                                <span class="mt-2.5 text-sm font-extrabold text-slate-900">Compras diferidas</span>
                                <span class="mt-0.5 text-xs text-slate-600">Pasar a plazos</span>
                            </a>

                            <!-- Enlace hacia meses.blade.php -->
                            <a href="{{ Route::has('meses') ? route('meses') : url('/meses') }}"
                               :class="isHighlighted('btn-months') ? 'relative z-40 ring-4 ring-amber-400' : ''"
                               class="flex flex-col items-center justify-center rounded-2xl border-2 border-slate-200 bg-slate-50 p-4 text-center transition-colors hover:border-indigo-700 hover:bg-indigo-50/60 focus:outline-none focus:ring-4 focus:ring-indigo-600">
                                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-700 text-white" aria-hidden="true">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                                    </svg>
                                </span>
                                <span class="mt-2.5 text-sm font-extrabold text-slate-900">Compras a meses</span>
                                <span class="mt-0.5 text-xs text-slate-600">Ver parcialidades</span>
                            </a>

                            <!-- Enlace hacia compras.blade.php en modo crédito -->
                            <a href="{{ Route::has('compras') ? route('compras', ['origen' => 'credito']) : url('/compras?origen=credito') }}"
                               :class="isHighlighted('btn-shop') ? 'relative z-40 ring-4 ring-amber-400' : ''"
                               class="flex flex-col items-center justify-center rounded-2xl border-2 border-slate-200 bg-slate-50 p-4 text-center transition-colors hover:border-amber-600 hover:bg-amber-50/60 focus:outline-none focus:ring-4 focus:ring-amber-600">
                                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-600 text-white" aria-hidden="true">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                    </svg>
                                </span>
                                <span class="mt-2.5 text-sm font-extrabold text-slate-900">Simular compra</span>
                                <span class="mt-0.5 text-xs text-slate-600">Ir de compras</span>
                            </a>

                        </div>
                    </div>

                    <!-- Aviso educativo permanente al pie de la tarjeta -->
                    <p class="mt-6 rounded-xl border border-slate-200 bg-slate-50 p-3.5 text-xs leading-relaxed text-slate-600">
                        <strong>Nota importante:</strong> FinanFlow es una plataforma educativa y no es un banco real. La línea de crédito, tasas de interés, fechas de corte y montos mostrados son ficticios y pueden cambiar según cada banco real.
                    </p>

                </section>

                <!-- COLUMNA DERECHA (5 COLUMNAS): DATOS DE LA TARJETA, FECHAS CLAVE, ESTADO DE CUENTA Y MOVIMIENTOS -->
                <aside aria-label="Datos de la tarjeta y movimientos" class="space-y-6 lg:col-span-5">

                    <!-- BLOQUE 1: DATOS DE LA TARJETA, FECHAS CLAVE Y ESTADO DE CUENTA -->
                    <section aria-labelledby="titulo-datos-credito"
                             :class="isHighlighted('card-details-panel') ? 'relative z-40 ring-4 ring-amber-400' : ''"
                             class="rounded-3xl border border-slate-200 bg-white p-6 shadow-md">

                        <div class="flex items-center justify-between gap-2">
                            <h2 id="titulo-datos-credito" class="text-lg font-extrabold text-slate-900">
                                Datos y fechas de tu tarjeta
                            </h2>
                            <span class="rounded-md bg-blue-50 px-2.5 py-1 text-xs font-bold text-blue-900">
                                CAT sim. 38%
                            </span>
                        </div>

                        <!-- Lista ordenada con número, vencimiento, CVV, fechas de corte/pago y estado de cuenta -->
                        <dl class="mt-4 divide-y divide-slate-200 text-sm">

                            <!-- Número de tarjeta -->
                            <div class="py-3">
                                <dt class="font-semibold text-slate-500">Número de tarjeta</dt>
                                <dd class="mt-0.5 font-mono text-base font-bold text-slate-900"
                                    x-text="showCardData ? card.number : '•••• •••• •••• 4821'"></dd>
                            </div>

                            <!-- Vencimiento y CVV en dos columnas -->
                            <div class="grid grid-cols-2 gap-4 py-3">
                                <div>
                                    <dt class="font-semibold text-slate-500">Vencimiento</dt>
                                    <dd class="mt-0.5 font-mono text-base font-bold text-slate-900" x-text="card.expiry"></dd>
                                </div>
                                <div>
                                    <dt class="font-semibold text-slate-500">CVV dinámico</dt>
                                    <dd class="mt-0.5 font-mono text-base font-bold text-slate-900"
                                        x-text="showCardData ? card.cvv : '•••'"></dd>
                                </div>
                            </div>

                            <!-- Fecha de corte y fecha límite de pago -->
                            <div :class="isHighlighted('billing-dates') ? 'relative z-40 rounded-xl bg-blue-50/70 p-2.5 ring-4 ring-amber-400' : 'py-3'"
                                 class="grid grid-cols-2 gap-4">
                                <div>
                                    <dt class="font-semibold text-slate-500">Fecha de corte</dt>
                                    <dd class="mt-0.5 text-sm font-extrabold text-slate-900">Día 15 de cada mes</dd>
                                </div>
                                <div>
                                    <dt class="font-semibold text-slate-500">Fecha límite de pago</dt>
                                    <dd class="mt-0.5 text-sm font-extrabold text-red-700">Día 5 del siguiente mes</dd>
                                </div>
                            </div>

                            <!-- Pago para no generar intereses vs. pago mínimo -->
                            <div :class="isHighlighted('payment-amounts') ? 'relative z-40 rounded-xl bg-emerald-50/70 p-2.5 ring-4 ring-amber-400' : 'py-3'"
                                 class="grid grid-cols-2 gap-4">
                                <div>
                                    <dt class="font-semibold text-slate-500">Pago sin intereses</dt>
                                    <dd class="mt-0.5 text-base font-extrabold text-emerald-700" x-text="formatMoney(noInterestPayment)"></dd>
                                </div>
                                <div>
                                    <dt class="font-semibold text-slate-500">Pago mínimo</dt>
                                    <dd class="mt-0.5 text-base font-extrabold text-slate-900" x-text="formatMoney(minimumPayment)"></dd>
                                </div>
                            </div>

                            <!-- Estado de cuenta -->
                            <div :class="isHighlighted('statement') ? 'relative z-40 rounded-xl bg-slate-50 p-2.5 ring-4 ring-amber-400' : 'py-3'"
                                 class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <dt class="font-semibold text-slate-500">Estado de cuenta</dt>
                                    <dd class="mt-0.5 text-sm font-bold text-slate-900">Corte mensual (Simulado)</dd>
                                </div>
                                <button
                                    type="button"
                                    @click="toggleStatementNotice()"
                                    class="rounded-lg border border-blue-700 bg-blue-50 px-3 py-1.5 text-xs font-bold text-blue-900 hover:bg-blue-100 focus:outline-none focus:ring-4 focus:ring-blue-600">
                                    Consultar resumen
                                </button>
                            </div>

                        </dl>

                        <!-- Aviso informativo del estado de cuenta al darle clic -->
                        <div x-show="statementOpen"
                             style="display: none;"
                             class="mt-3 rounded-xl border border-blue-200 bg-blue-50/70 p-3.5 text-xs leading-relaxed text-slate-800">
                            <p class="font-bold text-blue-950">Resumen del estado de cuenta de crédito</p>
                            <p class="mt-1">
                                En tu banco real, el estado de cuenta se genera cada fecha de corte e indica el total de tus compras del mes, tus mensualidades de MSI vigentes, el pago mínimo y el pago exacto para no generar intereses.
                            </p>
                        </div>

                    </section>

                    <!-- BLOQUE 2: ÚLTIMOS MOVIMIENTOS GUARDADOS EN BASE DE DATOS -->
                    <section aria-labelledby="titulo-movimientos-credito"
                             :class="isHighlighted('movements') ? 'relative z-40 ring-4 ring-amber-400' : ''"
                             class="rounded-3xl border border-slate-200 bg-white p-6 shadow-md">

                        <div class="flex items-center justify-between gap-2">
                            <h2 id="titulo-movimientos-credito" class="text-lg font-extrabold text-slate-900">
                                Últimos movimientos
                            </h2>
                            <span class="text-xs font-semibold text-slate-500">
                                Guardados en tu cuenta
                            </span>
                        </div>
                        <p class="mt-1 text-xs text-slate-600">
                            Compras cargadas a tu línea de crédito y pagos realizados.
                        </p>

                        <!-- Si aún no hay movimientos guardados en MySQL -->
                        <div x-show="groupedMovements.length === 0"
                             style="display: none;"
                             class="mt-4 rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center">
                            <p class="text-sm font-bold text-slate-700">Aún no tienes movimientos registrados</p>
                            <p class="mt-1 text-xs text-slate-500">
                                Ve a "Simular compra" para adquirir algún artículo con tu tarjeta de crédito y verlo reflejado aquí al instante.
                            </p>
                        </div>

                        <!-- Movimientos agrupados por día (Hoy, Ayer, etc.) -->
                        <div x-show="groupedMovements.length > 0" class="mt-4 space-y-5">
                            <template x-for="group in groupedMovements" :key="group.day">
                                <div>
                                    <p class="text-xs font-extrabold uppercase tracking-wider text-slate-500" x-text="group.day"></p>
                                    <ul class="mt-2 divide-y divide-slate-100 rounded-2xl border border-slate-200 bg-slate-50/60 px-4">
                                        <template x-for="mov in group.items" :key="mov.id">
                                            <li class="flex items-center justify-between gap-3 py-3">
                                                <div class="min-w-0">
                                                    <p class="truncate text-sm font-bold text-slate-900" x-text="mov.title"></p>
                                                    <p class="text-xs text-slate-500" x-text="mov.detail"></p>
                                                </div>
                                                <p class="shrink-0 text-sm font-extrabold"
                                                   :class="mov.isPayment ? 'text-emerald-700' : 'text-slate-900'"
                                                   x-text="(mov.isPayment ? '+' : '-') + formatMoney(mov.amount)">
                                                </p>
                                            </li>
                                        </template>
                                    </ul>
                                </div>
                            </template>
                        </div>

                    </section>

                </aside>

            </div>
        </div>
    </main>

    <!-- PIE DE PÁGINA -->
    <footer class="border-t border-slate-200 bg-white py-6">
        <div class="mx-auto max-w-7xl px-4 text-center sm:px-6 lg:px-8">
            <p class="text-sm font-medium text-slate-600">
                Banco FinanFlow — Entorno educativo de simulación financiera.
            </p>
        </div>
    </footer>

    <!-- FONDO OSCURO CUANDO SE PRENDE LA GUÍA -->
    <div x-show="tourActive"
         style="display: none;"
         class="fixed inset-0 z-30 bg-slate-950/75"
         aria-hidden="true">
    </div>

    <!-- VENTANA FLOTANTE DE LA GUÍA EXPLICATIVA (recorre cada dato sin saltarse nada) -->
    <div x-show="tourActive"
         style="display: none;"
         class="fixed bottom-4 left-4 right-4 z-50 mx-auto max-w-lg rounded-2xl border-2 border-blue-700 bg-white p-6 shadow-2xl sm:bottom-6 sm:left-auto sm:right-6"
         role="dialog"
         aria-modal="true"
         aria-labelledby="tour-title">

        <div class="flex items-center justify-between gap-2">
            <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-extrabold text-blue-900"
                  x-text="'Paso ' + (stepIndex + 1) + ' de ' + steps.length"></span>
            <button
                type="button"
                @click="closeTour()"
                class="rounded-lg px-2.5 py-1 text-sm font-bold text-slate-700 underline hover:bg-slate-100 focus:outline-none focus:ring-4 focus:ring-blue-600">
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
                class="rounded-xl border-2 border-slate-300 bg-white px-4 py-2 text-sm font-bold text-slate-900 hover:bg-slate-100 disabled:opacity-40 focus:outline-none focus:ring-4 focus:ring-blue-600">
                Anterior
            </button>

            <button
                type="button"
                @click="nextStep()"
                class="rounded-xl bg-blue-700 px-5 py-2 text-sm font-bold text-white hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-600"
                x-text="stepIndex === steps.length - 1 ? 'Finalizar guía' : 'Siguiente dato'">
            </button>
        </div>
    </div>

</div>

<script>
function bancaCredito() {
    return {
        // Datos reales traídos desde MySQL
        creditLimit: {{ $cuenta->limite_credito ?? 15000 }},
        usedBalance: {{ $cuenta->deuda_credito ?? 3400 }},
        noInterestPayment: {{ round(($cuenta->deuda_credito ?? 3400) * 0.65) }},
        minimumPayment: {{ max(150, round(($cuenta->deuda_credito ?? 3400) * 0.10)) }},

        showCardData: false,
        cardFrozen: false,
        statementOpen: false,
        statusNotice: '',

        // Estado de la guía (empieza apagada hasta que el usuario le pica a "Iniciar guía")
        tourActive: false,
        stepIndex: 0,

        // Datos simulados del plástico de crédito
        card: {
            number: '4552 8910 3340 4821',
            expiry: '09/29',
            cvv: '742'
        },

        // ====== INICIO PARTE ASISTIDA CON IA (Serialización de colección Eloquent con Js::from y agrupamiento por fecha) ======
        // Movimientos reales traídos desde MySQL
        movements: {{ \Illuminate\Support\Js::from($movimientos->map(function ($m) {
            return [
                'id' => $m->id,
                'day' => $m->created_at->isToday() ? 'Hoy' : ($m->created_at->isYesterday() ? 'Ayer' : $m->created_at->format('d/m/Y')),
                'title' => $m->titulo,
                'detail' => $m->detalle,
                'amount' => (float) $m->monto,
                'isPayment' => (bool) $m->es_abono,
            ];
        })) }},
        // ====== FIN PARTE ASISTIDA CON IA ======

        // Guía completa de 15 pasos: explica cada dato de la tarjeta de crédito sin saltarse nada
        steps: [
            {
                target: 'disclaimer',
                title: '1. Aviso importante sobre esta simulación',
                description: 'FinanFlow es una plataforma educativa y no es un banco real. La línea de crédito, las fechas, comisiones y tasas de interés mostradas son ficticias y cambian según el banco real que contrates.',
                tip: 'En un banco real, la tarjeta de crédito es un préstamo revolvente que debes pagar puntualmente.'
            },
            {
                target: 'bank-name',
                title: '2. Institución y línea de crédito autorizada',
                description: 'Aquí ves el banco que otorga el crédito (Banco FinanFlow) y el límite máximo que te prestan en total. Nunca debes gastar más de tu capacidad de pago real.',
                tip: 'Mantener el uso de tu línea por debajo del 30% mejora tu historial crediticio.'
            },
            {
                target: 'credit-balance',
                title: '3. Crédito disponible frente a saldo utilizado',
                description: 'El crédito disponible es lo que aún tienes libre para comprar hoy. El saldo utilizado es lo que ya gastaste y debes pagarle al banco.',
                tip: 'Cada vez que pagas tu tarjeta, el saldo utilizado baja y tu crédito disponible vuelve a subir.'
            },
            {
                target: 'card-number',
                title: '4. Número de tarjeta (16 dígitos)',
                description: 'Identifica tu plástico de crédito para compras en tiendas físicas o por internet. A diferencia del débito, esta tarjeta no está ligada a tus ahorros sino a tu línea de crédito.',
                tip: 'Nunca compartas fotos de los 16 dígitos por redes sociales ni por mensajes abiertos.'
            },
            {
                target: 'card-expiry',
                title: '5. Vigencia o vencimiento (Mes / Año)',
                description: 'Indica hasta qué mes y año es válida tu tarjeta actual. Te la pedirán siempre en compras en línea.',
                tip: 'Antes de vencer, el banco te envía una tarjeta de reposición conservando tu misma línea de crédito.'
            },
            {
                target: 'card-cvv',
                title: '6. CVV dinámico (Código de seguridad)',
                description: 'Son 3 dígitos de seguridad que cambian periódicamente en tu tarjeta digital para autorizar compras en internet de forma segura.',
                tip: 'Jamás dictes este código por teléfono a supuestos ejecutivos bancarios.'
            },
            {
                target: 'card-holder',
                title: '7. Titular de la tarjeta',
                description: 'Es el nombre de la persona responsable legal del uso y pago de esta línea de crédito.',
                tip: 'Escribe tu nombre tal como aparece aquí al realizar compras digitales.'
            },
            {
                target: 'btn-hide',
                title: '8. Botón para mostrar u ocultar información',
                description: 'Sirve para ocultar tus 16 dígitos y tu CVV mientras revisas tu cuenta, protegiendo tus datos de miradas cercanas.',
                tip: 'Muéstralos solo al momento de escribirlos en una página de pago segura.'
            },
            {
                target: 'btn-freeze',
                title: '9. Botón para apagar o encender la tarjeta',
                description: 'Bloquea temporalmente nuevos cargos si pierdes tu tarjeta o detectas un intento de cobro extraño.',
                tip: 'Las mensualidades de compras a meses ya autorizadas se siguen cobrando aunque apagues el plástico.'
            },
            {
                target: 'btn-pay',
                title: '10. Opción Pagar tarjeta',
                description: 'Te lleva a la pantalla para abonar dinero a tu tarjeta de crédito, reducir tu deuda y liberar tu línea disponible.',
                tip: 'Pagar a tiempo evita comisiones por pago tardío e intereses moratorios.'
            },
            {
                target: 'btn-defer',
                title: '11. Opción Compras diferidas',
                description: 'Te lleva a la vista donde puedes tomar compras grandes que hiciste de contado y dividirlas en pagos mensuales.',
                tip: 'Revisa siempre si diferir una compra tiene comisión o tasa de interés preferencial antes de aceptarlo.'
            },
            {
                target: 'btn-months',
                title: '12. Opción Compras a meses (MSI)',
                description: 'Te permite consultar el calendario de tus compras a meses sin intereses, cuántas mensualidades llevas pagadas y cuánto falta por liquidar.',
                tip: 'Suma todas tus mensualidades antes de hacer una nueva compra a meses para no saturar tu presupuesto.'
            },
            {
                target: 'billing-dates',
                title: '13. Fecha de corte y fecha límite de pago',
                description: 'La fecha de corte es el día en que el banco cierra la cuenta de lo que gastaste en el mes. A partir de ahí tienes unos 20 días hasta la fecha límite de pago para liquidar sin recargos.',
                tip: 'Si compras justo un día después de tu fecha de corte, tendrás hasta 50 días para pagar esa compra sin intereses.'
            },
            {
                target: 'payment-amounts',
                title: '14. Pago para no generar intereses frente a pago mínimo',
                description: 'El pago para no generar intereses liquida todo lo de tu corte y evita que el banco te cobre un solo peso extra. El pago mínimo solo evita reporte negativo, pero genera intereses muy altos sobre el resto.',
                tip: 'Procura cubrir siempre el pago para no generar intereses; usa el mínimo solo en una emergencia real.'
            },
            {
                target: 'movements',
                title: '15. Estado de cuenta y últimos movimientos',
                description: 'Aquí consultas el resumen mensual de tu estado de cuenta y revisas día por día (Hoy, Ayer, etc.) tus cargos de contado, mensualidades y pagos aplicados.',
                tip: 'Revisa tus cargos cada semana para detectar a tiempo cualquier cobro que no reconozcas.'
            }
        ],

        get creditAvailable() {
            return Math.max(this.creditLimit - this.usedBalance, 0);
        },

        // ====== INICIO PARTE ASISTIDA CON IA (Agrupamiento cronológico de movimientos por día) ======
        get groupedMovements() {
            const groups = [];
            this.movements.forEach(mov => {
                let group = groups.find(g => g.day === mov.day);
                if (!group) {
                    group = { day: mov.day, items: [] };
                    groups.push(group);
                }
                group.items.push(mov);
            });
            return groups;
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
            this.showCardData = true;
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
            this.showCardData = false;
            this.$nextTick(() => {
                if (this.$refs.btnHide) {
                    this.$refs.btnHide.focus();
                }
            });
        },

        toggleCardData() {
            this.showCardData = !this.showCardData;
            this.statusNotice = this.showCardData
                ? 'Información visible. Recuerda volver a ocultarla cuando termines de consultarla.'
                : 'Información oculta por seguridad.';
        },

        toggleFreezeCard() {
            this.cardFrozen = !this.cardFrozen;
            this.statusNotice = this.cardFrozen
                ? 'Tarjeta apagada. Se bloquearon nuevos cargos hasta que vuelvas a encenderla.'
                : 'Tarjeta encendida. Ya puedes realizar compras con normalidad.';
        },

        toggleStatementNotice() {
            this.statementOpen = !this.statementOpen;
        },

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
