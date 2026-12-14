<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarjeta de débito - FinanFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-100 text-slate-900 antialiased selection:bg-blue-700 selection:text-white">

<div x-data="bancaDebito()"
     @keydown.window.escape="if (tourActive) closeTour()"
     class="min-h-screen flex flex-col">

    <a href="#contenido-principal"
       class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:rounded-xl focus:bg-blue-800 focus:px-4 focus:py-3 focus:text-base focus:font-bold focus:text-white focus:shadow-lg">
        Saltar al contenido principal
    </a>

    <!-- BARRA DE ARRIBA -->
    <header class="sticky top-0 z-30 border-b border-slate-200 bg-white shadow-sm">
        <nav class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8" aria-label="Navegación principal">
            <div class="flex min-h-[4.5rem] flex-wrap items-center justify-between gap-3 py-3">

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
                    Banco FinanFlow • Cuenta efectiva digital
                </p>
                <h1 class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                    ¡Hola, {{ Auth::user()->name ?? 'María' }}!
                </h1>
                <p class="mt-1 text-base text-slate-600">
                    Administra tu dinero propio, protege los datos de tu plástico y consulta tus movimientos diarios.
                </p>
            </div>

            <!-- CUADRÍCULA DE DOS COLUMNAS -->
            <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12">

                <!-- COLUMNA IZQUIERDA (7 COLUMNAS): TARJETA DE DÉBITO -->
                <section aria-labelledby="titulo-tarjeta-debito"
                         :class="isHighlighted('disclaimer') ? 'relative z-40 ring-4 ring-amber-400' : ''"
                         class="rounded-3xl border border-slate-200 bg-white p-6 shadow-md sm:p-8 lg:col-span-7">

                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div :class="isHighlighted('bank-name') ? 'relative z-40 rounded-xl bg-slate-100 px-3 py-1.5 ring-4 ring-amber-400' : ''">
                            <h2 id="titulo-tarjeta-debito" class="text-lg font-extrabold text-slate-900">
                                Banco FinanFlow
                            </h2>
                            <p class="text-xs font-semibold text-slate-500">
                                Cuenta efectiva digital
                            </p>
                        </div>

                        <span :class="cardFrozen ? 'border-red-300 bg-red-50 text-red-900' : 'border-emerald-200 bg-emerald-50 text-emerald-900'"
                              class="rounded-full border px-3 py-1 text-xs font-bold"
                              x-text="cardFrozen ? 'Tarjeta apagada' : 'Tarjeta activa'">
                        </span>
                    </div>

                    <!-- SALDO DISPONIBLE -->
                    <div :class="isHighlighted('balance') ? 'relative z-40 ring-4 ring-amber-400' : ''"
                         class="mt-5 rounded-2xl border border-emerald-200 bg-emerald-50/70 p-5 transition-all">
                        <div class="flex flex-wrap items-baseline justify-between gap-2">
                            <div>
                                <p class="text-sm font-bold text-emerald-950">Saldo disponible</p>
                                <p class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl" x-text="formatMoney(balance)"></p>
                            </div>
                            <span class="rounded-lg bg-white px-2.5 py-1 text-xs font-bold text-emerald-900 shadow-sm">
                                Dinero propio
                            </span>
                        </div>
                    </div>

                    <!-- PLÁSTICO VISUAL DE LA TARJETA -->
                    <div :class="cardFrozen ? 'bg-slate-700 opacity-90' : 'bg-gradient-to-br from-slate-900 via-emerald-950 to-slate-900'"
                         class="mt-6 rounded-2xl p-6 text-white shadow-xl transition-colors sm:p-7">

                        <div class="flex items-center justify-between">
                            <span class="text-lg font-extrabold tracking-tight text-white">
                                Banco FinanFlow
                            </span>
                            <span class="rounded-md border border-emerald-400/40 bg-emerald-900/60 px-2.5 py-0.5 text-xs font-bold text-emerald-200">
                                Débito
                            </span>
                        </div>

                        <div class="mt-5 flex items-center gap-3">
                            <div class="h-8 w-11 rounded-md border border-amber-300/60 bg-amber-200/20" aria-hidden="true"></div>
                            <span class="text-xs font-semibold text-slate-300">Tarjeta digital</span>
                        </div>

                        <!-- NÚMERO DE TARJETA -->
                        <div :class="isHighlighted('card-number') ? 'relative z-40 rounded-xl bg-slate-800 p-2.5 ring-4 ring-amber-400' : 'p-1'"
                             class="mt-5 transition-all">
                            <p class="text-xs font-semibold text-slate-300">Número de tarjeta</p>
                            <p class="mt-0.5 font-mono text-xl font-bold tracking-wider sm:text-2xl"
                               x-text="showCardData ? card.number : '•••• •••• •••• 9104'"></p>
                        </div>

                        <!-- VIGENCIA, CVV Y TITULAR -->
                        <div class="mt-5 grid grid-cols-12 gap-2 border-t border-slate-700/80 pt-4">

                            <div :class="isHighlighted('card-expiry') ? 'relative z-40 rounded-xl bg-slate-800 p-2 ring-4 ring-amber-400' : 'p-1'"
                                 class="col-span-4 transition-all">
                                <p class="text-xs font-semibold text-slate-300">Vigencia</p>
                                <p class="mt-0.5 font-mono text-sm font-bold text-white sm:text-base" x-text="card.expiry"></p>
                            </div>

                            <div :class="isHighlighted('card-cvv') ? 'relative z-40 rounded-xl bg-slate-800 p-2 ring-4 ring-amber-400' : 'p-1'"
                                 class="col-span-4 transition-all">
                                <p class="text-xs font-semibold text-slate-300">CVV dinámico</p>
                                <p class="mt-0.5 font-mono text-sm font-bold text-white sm:text-base"
                                   x-text="showCardData ? card.cvv : '•••'"></p>
                            </div>

                            <div :class="isHighlighted('card-holder') ? 'relative z-40 rounded-xl bg-slate-800 p-2 ring-4 ring-amber-400' : 'p-1'"
                                 class="col-span-4 text-right transition-all">
                                <p class="text-xs font-semibold text-slate-300">Titular</p>
                                <p class="mt-0.5 truncate text-sm font-bold text-white">
                                    {{ Auth::user()->name ?? 'María' }}
                                </p>
                            </div>

                        </div>
                    </div>

                    <!-- CONTROLES DE SEGURIDAD -->
                    <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2">

                        <button
                            x-ref="btnHide"
                            type="button"
                            @click="toggleCardData()"
                            :aria-pressed="showCardData.toString()"
                            :class="isHighlighted('btn-hide') ? 'relative z-40 ring-4 ring-amber-400' : ''"
                            class="flex items-center justify-center rounded-xl border-2 border-slate-300 bg-slate-50 px-4 py-3 text-sm font-bold text-slate-900 hover:bg-slate-100 focus:outline-none focus:ring-4 focus:ring-blue-600">
                            <span x-text="showCardData ? 'Ocultar información' : 'Mostrar información'"></span>
                        </button>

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

                    <div x-show="statusNotice"
                         style="display: none;"
                         role="status"
                         class="mt-4 rounded-xl border border-blue-300 bg-blue-50 px-4 py-3 text-sm font-semibold text-blue-950"
                         x-text="statusNotice">
                    </div>

                    <div class="my-6 border-t border-slate-200"></div>

                    <!-- OPCIONES DE ABAJO -->
                    <div>
                        <p class="text-sm font-bold text-slate-700">Operaciones disponibles</p>

                        <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-4">

                            <a href="{{ Route::has('transferir') ? route('transferir') : url('/transferir') }}"
                               :class="isHighlighted('btn-transfer') ? 'relative z-40 ring-4 ring-amber-400' : ''"
                               class="flex flex-col items-center justify-center rounded-2xl border-2 border-slate-200 bg-slate-50 p-4 text-center transition-colors hover:border-blue-700 hover:bg-blue-50/60 focus:outline-none focus:ring-4 focus:ring-blue-600">
                                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-700 text-white" aria-hidden="true">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
                                    </svg>
                                </span>
                                <span class="mt-2.5 text-sm font-extrabold text-slate-900">Transferir</span>
                                <span class="mt-0.5 text-xs text-slate-600">Enviar dinero</span>
                            </a>

                            <a href="{{ Route::has('apartados') ? route('apartados') : url('/apartados') }}"
                               :class="isHighlighted('btn-save') ? 'relative z-40 ring-4 ring-amber-400' : ''"
                               class="flex flex-col items-center justify-center rounded-2xl border-2 border-slate-200 bg-slate-50 p-4 text-center transition-colors hover:border-indigo-700 hover:bg-indigo-50/60 focus:outline-none focus:ring-4 focus:ring-indigo-600">
                                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-700 text-white" aria-hidden="true">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z" />
                                    </svg>
                                </span>
                                <span class="mt-2.5 text-sm font-extrabold text-slate-900">Apartados</span>
                                <span class="mt-0.5 text-xs text-slate-600">Separar ahorro</span>
                            </a>

                            <a href="{{ Route::has('compras') ? route('compras', ['origen' => 'debito']) : url('/compras?origen=debito') }}"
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

                            <a href="{{ Route::has('retirar') ? route('retirar') : url('/retirar') }}"
                               :class="isHighlighted('btn-withdraw') ? 'relative z-40 ring-4 ring-amber-400' : ''"
                               class="flex flex-col items-center justify-center rounded-2xl border-2 border-slate-200 bg-slate-50 p-4 text-center transition-colors hover:border-emerald-700 hover:bg-emerald-50/60 focus:outline-none focus:ring-4 focus:ring-emerald-600">
                                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-700 text-white" aria-hidden="true">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
                                    </svg>
                                </span>
                                <span class="mt-2.5 text-sm font-extrabold text-slate-900">Retirar</span>
                                <span class="mt-0.5 text-xs text-slate-600">Efectivo en cajero</span>
                            </a>

                        </div>
                    </div>

                    <p class="mt-6 rounded-xl border border-slate-200 bg-slate-50 p-3.5 text-xs leading-relaxed text-slate-600">
                        <strong>Nota importante:</strong> FinanFlow es una plataforma educativa y no es un banco real. La información, saldos, comisiones y condiciones mostradas aquí son ficticias y pueden variar según la institución bancaria real.
                    </p>

                </section>

                <!-- COLUMNA DERECHA (5 COLUMNAS): DATOS DE LA TARJETA Y ÚLTIMOS MOVIMIENTOS -->
                <aside aria-label="Datos de la tarjeta y movimientos" class="space-y-6 lg:col-span-5">

                    <!-- BLOQUE 1: DATOS DE TU TARJETA -->
                    <section aria-labelledby="titulo-datos-tarjeta"
                             :class="isHighlighted('card-details-panel') ? 'relative z-40 ring-4 ring-amber-400' : ''"
                             class="rounded-3xl border border-slate-200 bg-white p-6 shadow-md">

                        <div class="flex items-center justify-between gap-2">
                            <h2 id="titulo-datos-tarjeta" class="text-lg font-extrabold text-slate-900">
                                Datos de tu tarjeta
                            </h2>
                            <span class="rounded-md bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-700">
                                Uso digital y físico
                            </span>
                        </div>

                        <dl class="mt-4 divide-y divide-slate-200 text-sm">

                            <div class="py-3">
                                <dt class="font-semibold text-slate-500">Número de tarjeta</dt>
                                <dd class="mt-0.5 font-mono text-base font-bold text-slate-900"
                                    x-text="showCardData ? card.number : '•••• •••• •••• 9104'"></dd>
                            </div>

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

                            <div :class="isHighlighted('clabe') ? 'relative z-40 rounded-xl bg-blue-50/70 p-2.5 ring-4 ring-amber-400' : 'py-3'">
                                <dt class="font-semibold text-slate-500">CLABE interbancaria (18 dígitos)</dt>
                                <dd class="mt-0.5 font-mono text-sm font-bold text-slate-900 sm:text-base">
                                    0121 8001 5489 2034 18
                                </dd>
                            </div>

                            <div :class="isHighlighted('statement') ? 'relative z-40 rounded-xl bg-slate-50 p-2.5 ring-4 ring-amber-400' : 'py-3'"
                                 class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <dt class="font-semibold text-slate-500">Estado de cuenta</dt>
                                    <dd class="mt-0.5 text-sm font-bold text-slate-900">Periodo mensual actual</dd>
                                </div>
                                <button
                                    type="button"
                                    @click="toggleStatementNotice()"
                                    class="rounded-lg border border-blue-700 bg-blue-50 px-3 py-1.5 text-xs font-bold text-blue-900 hover:bg-blue-100 focus:outline-none focus:ring-4 focus:ring-blue-600">
                                    Consultar resumen
                                </button>
                            </div>

                        </dl>

                        <div x-show="statementOpen"
                             style="display: none;"
                             class="mt-3 rounded-xl border border-blue-200 bg-blue-50/70 p-3.5 text-xs leading-relaxed text-slate-800">
                            <p class="font-bold text-blue-950">Resumen del estado de cuenta</p>
                            <p class="mt-1">
                                En tu banco real, el estado de cuenta es el documento oficial que resume tus ingresos, compras, transferencias y saldo final del mes. Te sirve para llevar control de tus gastos y comprobar domicilio.
                            </p>
                        </div>

                    </section>

                    <!-- BLOQUE 2: ÚLTIMOS MOVIMIENTOS GUARDADOS EN BASE DE DATOS -->
                    <section aria-labelledby="titulo-movimientos"
                             :class="isHighlighted('movements') ? 'relative z-40 ring-4 ring-amber-400' : ''"
                             class="rounded-3xl border border-slate-200 bg-white p-6 shadow-md">

                        <div class="flex items-center justify-between gap-2">
                            <h2 id="titulo-movimientos" class="text-lg font-extrabold text-slate-900">
                                Últimos movimientos
                            </h2>
                            <span class="text-xs font-semibold text-slate-500">
                                Guardados en tu cuenta
                            </span>
                        </div>
                        <p class="mt-1 text-xs text-slate-600">
                            Historial real de compras y movimientos realizados con tu tarjeta de débito.
                        </p>

                        <!-- Si aún no hay movimientos en la base de datos -->
                        <div x-show="groupedMovements.length === 0"
                             style="display: none;"
                             class="mt-4 rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center">
                            <p class="text-sm font-bold text-slate-700">Aún no tienes movimientos registrados</p>
                            <p class="mt-1 text-xs text-slate-500">
                                Ve a "Simular compra" para adquirir algún artículo y verlo reflejado aquí al instante.
                            </p>
                        </div>

                        <!-- Movimientos agrupados por día -->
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
                                                   :class="mov.isIncome ? 'text-emerald-700' : 'text-slate-900'"
                                                   x-text="(mov.isIncome ? '+' : '-') + formatMoney(mov.amount)">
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

    <!-- VENTANA FLOTANTE DE LA GUÍA EXPLICATIVA -->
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
function bancaDebito() {
    return {
        // Saldo real cargado desde la base de datos
        balance: {{ $cuenta->saldo_debito ?? 12500 }},
        showCardData: false,
        cardFrozen: false,
        statementOpen: false,
        statusNotice: '',

        tourActive: false,
        stepIndex: 0,

        card: {
            number: '4152 3108 7742 9104',
            expiry: '08/29',
            cvv: '386'
        },

        // ====== INICIO PARTE ASISTIDA CON IA (Serialización de colección Eloquent con Js::from y agrupamiento por fecha) ======
        // Movimientos reales traídos desde la tabla 'movimientos' en MySQL
        movements: {{ \Illuminate\Support\Js::from($movimientos->map(function ($m) {
            return [
                'id' => $m->id,
                'day' => $m->created_at->isToday() ? 'Hoy' : ($m->created_at->isYesterday() ? 'Ayer' : $m->created_at->format('d/m/Y')),
                'title' => $m->titulo,
                'detail' => $m->detalle,
                'amount' => (float) $m->monto,
                'isIncome' => (bool) $m->es_abono,
            ];
        })) }},
        // ====== FIN PARTE ASISTIDA CON IA ======

        steps: [
            {
                target: 'disclaimer',
                title: '1. Aviso importante sobre esta simulación',
                description: 'FinanFlow es una plataforma educativa y no es un banco real. Los datos, saldos, comisiones y condiciones mostradas son ficticios y pueden variar según el banco real que elijas.',
                tip: 'Usa este espacio para practicar con confianza antes de operar con dinero real.'
            },
            {
                target: 'bank-name',
                title: '2. Nombre del banco y tipo de cuenta',
                description: 'Aquí identificas la institución que resguarda tu dinero (Banco FinanFlow) y el producto contratado: una cuenta efectiva digital con tarjeta de débito.',
                tip: 'A diferencia del crédito, aquí no pides prestado; solo gastas lo que tú mismo tienes depositado.'
            },
            {
                target: 'balance',
                title: '3. Saldo disponible',
                description: 'Es el dinero propio que tienes libre en este momento para pagar en tiendas, transferir o retirar en cajeros automáticos.',
                tip: 'Si intentas gastar más de tu saldo disponible, la operación será rechazada y no generarás deudas.'
            },
            {
                target: 'card-number',
                title: '4. Número de tarjeta (16 dígitos)',
                description: 'Es el número único que identifica tu plástico para comprar en internet o recibir depósitos directos a tarjeta.',
                tip: 'Por seguridad aparece oculto con puntos hasta que presionas "Mostrar información".'
            },
            {
                target: 'card-expiry',
                title: '5. Vigencia o vencimiento (Mes / Año)',
                description: 'Indica hasta qué mes y año funciona tu tarjeta actual. Te la pedirán cada vez que pagues en una tienda en línea.',
                tip: 'Cuando se acerca esta fecha, tu banco te envía una nueva tarjeta para renovar el plástico.'
            },
            {
                target: 'card-cvv',
                title: '6. CVV dinámico (Código de seguridad)',
                description: 'Son los 3 números de seguridad que confirman que tú tienes la tarjeta en tus manos al comprar por internet.',
                tip: 'Nunca compartas tu CVV por mensaje, llamada o correo con nadie.'
            },
            {
                target: 'card-holder',
                title: '7. Titular de la tarjeta',
                description: 'Es el nombre de la persona dueña de la cuenta. En pagos digitales debes escribir tu nombre tal como aparece aquí.',
                tip: 'Verifica siempre que el nombre del titular sea correcto.'
            },
            {
                target: 'btn-hide',
                title: '8. Botón para mostrar u ocultar información',
                description: 'Te permite esconder los 16 dígitos y el CVV cuando estás en un lugar público para que nadie los copie.',
                tip: 'Mantén ocultos tus datos siempre que no los estés usando.'
            },
            {
                target: 'btn-freeze',
                title: '9. Botón para apagar o encender la tarjeta',
                description: 'Bloquea tu tarjeta al instante si la pierdes o notas algún movimiento extraño, y vuelve a encenderla cuando la encuentres.',
                tip: 'Apagar tu tarjeta es una de las mejores protecciones contra cargos no reconocidos.'
            },
            {
                target: 'btn-transfer',
                title: '10. Opción Transferir',
                description: 'Sirve para enviar dinero desde tu cuenta a otras personas o bancos usando su CLABE o número de tarjeta.',
                tip: 'Revisa muy bien el nombre del destinatario y el monto antes de confirmar.'
            },
            {
                target: 'btn-save',
                title: '11. Opción Apartados',
                description: 'Te permite separar una parte de tu dinero para metas o pagos fijos, evitando que lo gastes por accidente con la tarjeta.',
                tip: 'El dinero en apartados sigue siendo tuyo y puedes regresarlo cuando lo necesites.'
            },
            {
                target: 'btn-shop',
                title: '12. Opción Simular compra',
                description: 'Abre la tienda de práctica para que compres artículos y veas cómo se descuenta el dinero de tu saldo y se guarda en tus últimos movimientos.',
                tip: 'Cada compra con débito se descuenta en una sola exhibición.'
            },
            {
                target: 'btn-withdraw',
                title: '13. Opción Retirar efectivo',
                description: 'Simula sacar dinero físico en un cajero automático usando tu tarjeta o un código de retiro sin tarjeta.',
                tip: 'Procura usar cajeros de tu propio banco para evitar comisiones extra.'
            },
            {
                target: 'clabe',
                title: '14. CLABE interbancaria (18 dígitos)',
                description: 'Es la clave única de tu cuenta bancaria. Sirve para recibir transferencias desde cualquier otro banco o para que te depositen tu sueldo.',
                tip: 'Compartir tu CLABE es seguro: solo permite que te depositen dinero, nunca que lo retiren.'
            },
            {
                target: 'statement',
                title: '15. Estado de cuenta y últimos movimientos',
                description: 'En este panel derecho puedes consultar tu estado de cuenta mensual y revisar día por día (Hoy, Ayer, etc.) cada peso que entra o sale de tu tarjeta.',
                tip: 'Revisar tus movimientos con frecuencia te ayuda a detectar cualquier cobro indebido a tiempo.'
            }
        ],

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
                ? 'Tarjeta apagada. Se bloquearon compras y retiros hasta que vuelvas a encenderla.'
                : 'Tarjeta encendida. Ya puedes usar tu tarjeta con normalidad.';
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
