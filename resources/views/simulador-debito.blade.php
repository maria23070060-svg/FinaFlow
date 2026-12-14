<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulador de tarjeta de débito - FinanFlow</title>
    <!-- Jalamos Tailwind para darle estilo rápido sin escribir hojas CSS eternas -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Jalamos Alpine.js para controlar los saldos, movimientos y la guía sin complicarnos -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-50 text-slate-900 antialiased selection:bg-emerald-700 selection:text-white">

<!-- Caja principal: arranca limpio, se resetea si sales de la página y cierra la guía con Escape -->
<div x-data="debitoSimulator()"
     x-init="initSimulator()"
     @pagehide.window="resetSimulator()"
     @keydown.window.escape="if (tourActive) skipTour()"
     class="min-h-screen flex flex-col">

    <!-- Atajo invisible para quienes navegan con la tecla Tab: brinca directo al contenido -->
    <a href="#contenido-principal"
       class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:rounded-xl focus:bg-emerald-800 focus:px-4 focus:py-3 focus:text-base focus:font-bold focus:text-white focus:shadow-lg">
        Saltar al contenido principal
    </a>

    <!-- BARRA DE ARRIBA (se queda fija mientras bajas) -->
    <header class="sticky top-0 z-30 border-b border-slate-200 bg-white shadow-sm">
        <nav class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8" aria-label="Navegación del simulador de débito">
            <div class="flex min-h-[4.5rem] flex-wrap items-center justify-between gap-3 py-3">
                <!-- Logo y nombre de FinanFlow -->
                <a href="{{ ($modoGratuito ?? false) ? url('/') : (Route::has('dashboard') ? route('dashboard') : url('/dashboard')) }}"
                   class="inline-flex items-center gap-2.5 rounded-xl p-1 focus:outline-none focus:ring-4 focus:ring-emerald-600">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-700 text-xl font-extrabold text-white" aria-hidden="true">
                        FF
                    </span>
                    <span class="text-2xl font-extrabold tracking-tight text-slate-900">
                        Finan<span class="text-blue-700">Flow</span>
                    </span>
                </a>

                <!-- Botones de control y navegación -->
                <div class="flex flex-wrap items-center gap-2.5 sm:gap-3">
                    <!-- Botón para borrar movimientos y reiniciar el simulador desde cero -->
                    <button
                        type="button"
                        @click="resetSimulator(true)"
                        class="inline-flex items-center justify-center rounded-xl border-2 border-slate-300 bg-white px-3.5 py-2 text-sm font-bold text-slate-900 hover:bg-slate-100 focus:outline-none focus:ring-4 focus:ring-emerald-600 sm:text-base">
                        <span>Reiniciar simulador</span>
                    </button>

                    @if($modoGratuito ?? false)
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center justify-center rounded-xl bg-emerald-700 px-3.5 py-2 text-sm font-bold text-white shadow-sm hover:bg-emerald-800 focus:outline-none focus:ring-4 focus:ring-emerald-600 sm:text-base">
                            <span>Crear cuenta gratis</span>
                        </a>

                        <a href="{{ route('simulacion.gratuita', 'credito') }}"
                           class="inline-flex items-center justify-center rounded-xl border-2 border-blue-700 bg-blue-50 px-3.5 py-2 text-sm font-bold text-blue-900 hover:bg-blue-100 focus:outline-none focus:ring-4 focus:ring-blue-600 sm:text-base">
                            <span>Demo crédito</span>
                        </a>

                        <a href="{{ url('/') }}"
                           class="inline-flex items-center justify-center rounded-xl border-2 border-slate-300 bg-slate-100 px-3.5 py-2 text-sm font-bold text-slate-900 hover:bg-slate-200 focus:outline-none focus:ring-4 focus:ring-emerald-600 sm:text-base">
                            <span>Volver al inicio</span>
                        </a>
                    @else
                        <!-- Este botón inicia la guía paso a paso solo cuando el usuario la pide -->
                        <button
                            type="button"
                            @click="startTour()"
                            class="inline-flex items-center justify-center rounded-xl border-2 border-emerald-700 bg-emerald-50 px-3.5 py-2 text-sm font-bold text-emerald-900 hover:bg-emerald-100 focus:outline-none focus:ring-4 focus:ring-emerald-600 sm:text-base">
                            <span>Iniciar guía</span>
                        </button>

                        <a href="{{ Route::has('dashboard') ? route('dashboard') : url('/dashboard') }}"
                           class="inline-flex items-center justify-center rounded-xl border-2 border-slate-300 bg-slate-100 px-3.5 py-2 text-sm font-bold text-slate-900 hover:bg-slate-200 focus:outline-none focus:ring-4 focus:ring-emerald-600 sm:text-base">
                            <span>Cambiar simulador</span>
                        </a>
                    @endif
                </div>
            </div>
        </nav>
    </header>

    <!-- CONTENIDO PRINCIPAL -->
    <main id="contenido-principal" class="flex-1 py-8 sm:py-10 lg:py-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <!-- Título principal de esta pantalla -->
            <div class="mb-8 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
                <div>
                    <span class="inline-block rounded-full border border-emerald-200 bg-emerald-50 px-3.5 py-1 text-sm font-bold text-emerald-900">
                        Simulador educativo • Tarjeta de débito {{ ($modoGratuito ?? false) ? '(Modo demo)' : '' }}
                    </span>
                    <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                        Tu tarjeta de débito y control de saldo real
                    </h1>
                    <p class="mt-2 max-w-3xl text-base leading-relaxed text-slate-700 sm:text-lg">
                        Administra el dinero propio disponible en tu cuenta, realiza compras al instante sin endeudarte y aprende a proteger tu tarjeta.
                    </p>
                </div>
            </div>

            <!-- CUADRÍCULA PRINCIPAL (1 columna en cel, 12 en compu) -->
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">

                <!-- LADO IZQUIERDO: TARJETA + SALDO + MOVIMIENTOS -->
                <div class="space-y-6 lg:col-span-5">

                    <!-- SECCIÓN DE LA TARJETA Y CONTROLES DE SEGURIDAD -->
                    <section aria-labelledby="tarjeta-debito-titulo"
                             :class="tourActive && currentStep.target === 'card-panel' ? 'relative z-40 ring-4 ring-amber-400' : ''"
                             class="rounded-2xl border-2 border-slate-200 bg-white p-5 shadow-md sm:p-6">

                        <div class="flex items-center justify-between gap-2">
                            <h2 id="tarjeta-debito-titulo" class="text-xl font-extrabold text-slate-900">
                                Cuenta de débito
                            </h2>
                            <span :class="cardFrozen ? 'border-red-300 bg-red-50 text-red-900' : 'border-emerald-200 bg-emerald-50 text-emerald-900'"
                                  class="rounded-lg border px-2.5 py-1 text-xs font-bold uppercase tracking-wide"
                                  x-text="cardFrozen ? 'Tarjeta apagada' : 'Activa'">
                            </span>
                        </div>

                        <!-- Plástico visual de la tarjeta de débito -->
                        <div :class="cardFrozen ? 'bg-slate-700 opacity-85' : 'bg-gradient-to-br from-slate-900 via-emerald-950 to-slate-900'"
                             class="mt-4 rounded-2xl p-5 text-white shadow-lg transition-colors sm:p-6">
                            <div class="flex items-center justify-between gap-4">
                                <span class="rounded-md bg-emerald-600 px-2.5 py-1 text-xs font-extrabold uppercase tracking-wider text-white">
                                    Débito FinanFlow
                                </span>
                                <span class="text-sm font-bold text-slate-300">DÉBITO SIM</span>
                            </div>

                            <!-- Número de tarjeta -->
                            <div class="mt-6">
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-300">Número de tarjeta</p>
                                <p class="mt-1 font-mono text-xl font-bold tracking-wider sm:text-2xl" x-text="showCardData ? card.number : '•••• •••• •••• 9104'"></p>
                            </div>

                            <!-- Vigencia, CVV dinámico y nombre del titular -->
                            <div class="mt-6 grid grid-cols-3 gap-3 border-t border-slate-700 pt-4">
                                <div class="col-span-1">
                                    <p class="text-xs font-semibold uppercase text-slate-300">Vigencia</p>
                                    <p class="mt-0.5 font-mono text-base font-bold text-white" x-text="card.expiry"></p>
                                </div>
                                <div class="col-span-1">
                                    <p class="text-xs font-semibold uppercase text-slate-300">CVV dinámico</p>
                                    <p class="mt-0.5 font-mono text-base font-bold text-white" x-text="showCardData ? card.cvv : '•••'"></p>
                                </div>
                                <div class="col-span-1 text-right">
                                    <p class="text-xs font-semibold uppercase text-slate-300">Titular</p>
                                    <p class="mt-0.5 truncate text-sm font-bold text-white">{{ Auth::user()->name ?? 'Usuario demo' }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Botones para mostrar los datos o apagar la tarjeta -->
                        <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <button
                                x-ref="btnToggleCard"
                                type="button"
                                @click="toggleCardData()"
                                :aria-pressed="showCardData.toString()"
                                class="flex items-center justify-center rounded-xl border-2 border-slate-300 bg-slate-50 px-4 py-3 text-sm font-bold text-slate-900 hover:bg-slate-100 focus:outline-none focus:ring-4 focus:ring-emerald-600">
                                <span x-text="showCardData ? 'Ocultar datos' : 'Mostrar CVV y núm.'"></span>
                            </button>

                            <button
                                type="button"
                                @click="toggleFreezeCard()"
                                :aria-pressed="cardFrozen.toString()"
                                :class="cardFrozen
                                    ? 'border-emerald-700 bg-emerald-50 text-emerald-900 hover:bg-emerald-100'
                                    : 'border-slate-300 bg-slate-50 text-slate-900 hover:bg-slate-100'"
                                class="flex items-center justify-center rounded-xl border-2 px-4 py-3 text-sm font-bold focus:outline-none focus:ring-4 focus:ring-emerald-600">
                                <span x-text="cardFrozen ? 'Encender tarjeta' : 'Apagar tarjeta'"></span>
                            </button>
                        </div>

                        <!-- Cuadritos con el saldo real, gasto en la sesión, comisiones e intereses -->
                        <dl class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="rounded-xl border border-emerald-200 bg-emerald-50/70 p-4">
                                <dt class="text-sm font-semibold text-emerald-950">Saldo disponible real</dt>
                                <dd class="mt-1 text-2xl font-extrabold text-emerald-700" x-text="formatMoney(balance)"></dd>
                            </div>

                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                <dt class="text-sm font-semibold text-slate-600">Gastado en sesión</dt>
                                <dd class="mt-1 text-2xl font-extrabold text-slate-900" x-text="formatMoney(totalSpent)"></dd>
                            </div>

                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                <dt class="text-sm font-semibold text-slate-600">Comisión por compra</dt>
                                <dd class="mt-1 text-xl font-extrabold text-emerald-700">$0 MXN</dd>
                            </div>

                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                <dt class="text-sm font-semibold text-slate-600">Intereses generados</dt>
                                <dd class="mt-1 text-xl font-extrabold text-slate-900">No aplica (Es tu dinero)</dd>
                            </div>
                        </dl>

                        <!-- Dato educativo clave de débito -->
                        <div class="mt-4 rounded-xl border-2 border-emerald-100 bg-emerald-50/60 p-4">
                            <p class="text-xs font-bold uppercase tracking-wide text-emerald-900">Diferencia clave con crédito</p>
                            <p class="mt-1 text-sm text-slate-800">
                                En una tarjeta de débito <strong>no hay fecha de corte ni meses sin intereses</strong>: cada compra se descuenta al instante de tu saldo real. Si no tienes saldo suficiente, la operación se rechaza.
                            </p>
                        </div>
                    </section>

                    <!-- ESTADO DE CUENTA / MOVIMIENTOS (se borra solo al salir o al reiniciar) -->
                    <section aria-labelledby="historial-debito-titulo" class="rounded-2xl border-2 border-slate-200 bg-white p-5 shadow-md sm:p-6">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h2 id="historial-debito-titulo" class="text-xl font-extrabold text-slate-900">
                                Movimientos de la cuenta
                            </h2>
                            <button
                                type="button"
                                @click="resetSimulator(true)"
                                :disabled="transactions.length === 0 && totalSpent === 0"
                                class="rounded-lg border border-slate-300 bg-slate-50 px-2.5 py-1 text-xs font-bold text-slate-800 hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-40 focus:outline-none focus:ring-4 focus:ring-emerald-600">
                                Limpiar historial
                            </button>
                        </div>
                        <p class="mt-1 text-sm text-slate-700">
                            Cada cargo o abono modifica tu saldo disponible al momento durante esta sesión.
                        </p>

                        <!-- Mensaje cuando el historial está en blanco -->
                        <div x-show="transactions.length === 0"
                             class="mt-4 rounded-xl border border-dashed border-slate-300 bg-slate-50 p-5 text-center">
                            <p class="text-sm font-bold text-slate-700">Aún no hay movimientos registrados</p>
                            <p class="mt-1 text-xs text-slate-600">Elige un gasto de la derecha y realiza un pago para verlo aquí.</p>
                        </div>

                        <!-- Lista de movimientos realizados en esta sesión -->
                        <ul x-show="transactions.length > 0" class="mt-4 divide-y divide-slate-200">
                            <template x-for="item in transactions" :key="item.id">
                                <li class="flex flex-wrap items-center justify-between gap-2 py-3">
                                    <div>
                                        <p class="text-base font-bold text-slate-900" x-text="item.name"></p>
                                        <p class="text-xs font-semibold text-slate-600" x-text="item.typeLabel"></p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-base font-extrabold"
                                           :class="item.isDeposit ? 'text-emerald-700' : 'text-slate-900'"
                                           x-text="(item.isDeposit ? '+' : '-') + formatMoney(item.amount)"></p>
                                    </div>
                                </li>
                            </template>
                        </ul>
                    </section>

                </div>

                <!-- LADO DERECHO: COMPRAS AL INSTANTE Y GESTIÓN DE PRESUPUESTO -->
                <div class="space-y-6 lg:col-span-7">

                    <!-- PASO 1: SELECCIONAR GASTO O COMPRA -->
                    <section aria-labelledby="gastos-titulo"
                             :class="tourActive && currentStep.target === 'items-panel' ? 'relative z-40 ring-4 ring-amber-400' : ''"
                             class="rounded-2xl border-2 border-slate-200 bg-white p-5 shadow-md sm:p-6">

                        <h2 id="gastos-titulo" class="text-2xl font-extrabold text-slate-900">
                            1. Elige un gasto o compra para pagar con débito
                        </h2>
                        <p class="mt-1 text-base text-slate-700">
                            Selecciona un concepto para ver cómo impacta tu saldo disponible inmediato.
                        </p>

                        <!-- Tarjetitas de conceptos seleccionables -->
                        <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <template x-for="(product, index) in products" :key="product.id">
                                <button
                                    :x-ref="index === 0 ? 'firstProductBtn' : null"
                                    type="button"
                                    @click="selectProduct(product)"
                                    :aria-pressed="(selectedProduct.id === product.id).toString()"
                                    :class="selectedProduct.id === product.id
                                        ? 'border-emerald-700 bg-emerald-50 ring-2 ring-emerald-700'
                                        : 'border-slate-200 bg-white hover:border-slate-400 hover:bg-slate-50'"
                                    class="flex flex-col justify-between rounded-xl border-2 p-4 text-left transition-colors focus:outline-none focus:ring-4 focus:ring-emerald-600">
                                    <div>
                                        <span class="inline-block rounded-md bg-slate-100 px-2.5 py-0.5 text-xs font-bold text-slate-700" x-text="product.category"></span>
                                        <h3 class="mt-2 text-lg font-extrabold text-slate-900" x-text="product.name"></h3>
                                        <p class="mt-1 text-sm text-slate-700" x-text="product.description"></p>
                                    </div>
                                    <p class="mt-4 text-xl font-extrabold text-emerald-800" x-text="formatMoney(product.price)"></p>
                                </button>
                            </template>
                        </div>
                    </section>

                    <!-- PASO 2: HERRAMIENTAS DE PRESUPUESTO Y CONFIRMACIÓN DE PAGO -->
                    <section aria-labelledby="confirmar-debito-titulo"
                             :class="tourActive && currentStep.target === 'confirm-panel' ? 'relative z-40 ring-4 ring-amber-400' : ''"
                             class="rounded-2xl border-2 border-slate-200 bg-white p-5 shadow-md sm:p-6">

                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h2 id="confirmar-debito-titulo" class="text-2xl font-extrabold text-slate-900">
                                2. Gestiona tu saldo y confirma el pago
                            </h2>
                            @if($modoGratuito ?? false)
                                <span class="rounded-lg border border-amber-300 bg-amber-50 px-3 py-1 text-xs font-extrabold uppercase tracking-wide text-amber-900">
                                    Modo demo • Pago directo libre
                                </span>
                            @endif
                        </div>

                        <p class="mt-1 text-base text-slate-700">
                            Concepto seleccionado: <strong class="text-slate-900" x-text="selectedProduct.name"></strong> (<span class="font-bold text-emerald-800" x-text="formatMoney(selectedProduct.price)"></span>).
                        </p>

                        <!-- Botones de herramientas de débito (recargar saldo, apartar ahorro, límite diario) -->
                        <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-3" role="group" aria-label="Herramientas de administración de débito">
                            <button
                                type="button"
                                @click="handleAdvancedAction('deposit')"
                                :class="isFreeMode
                                    ? 'border-slate-200 bg-slate-100 text-slate-500 hover:border-amber-400 hover:bg-amber-50/50'
                                    : 'border-emerald-700 bg-emerald-50 text-emerald-900 hover:bg-emerald-100'"
                                class="rounded-xl border-2 px-3 py-3 text-center transition-colors focus:outline-none focus:ring-4 focus:ring-emerald-600">
                                <span class="block text-sm font-extrabold">+ Recargar $2,000</span>
                                <span class="mt-0.5 block text-xs font-semibold opacity-90"
                                      x-text="isFreeMode ? 'Solo con cuenta' : 'Simular depósito'"></span>
                            </button>

                            <button
                                type="button"
                                @click="handleAdvancedAction('savings')"
                                :class="isFreeMode
                                    ? 'border-slate-200 bg-slate-100 text-slate-500 hover:border-amber-400 hover:bg-amber-50/50'
                                    : 'border-blue-700 bg-blue-50 text-blue-900 hover:bg-blue-100'"
                                class="rounded-xl border-2 px-3 py-3 text-center transition-colors focus:outline-none focus:ring-4 focus:ring-blue-600">
                                <span class="block text-sm font-extrabold">Apartar $1,000</span>
                                <span class="mt-0.5 block text-xs font-semibold opacity-90"
                                      x-text="isFreeMode ? 'Solo con cuenta' : 'Crear fondo ahorro'"></span>
                            </button>

                            <button
                                type="button"
                                @click="handleAdvancedAction('limit')"
                                :class="isFreeMode
                                    ? 'border-slate-200 bg-slate-100 text-slate-500 hover:border-amber-400 hover:bg-amber-50/50'
                                    : 'border-slate-300 bg-white text-slate-900 hover:bg-slate-100'"
                                class="rounded-xl border-2 px-3 py-3 text-center transition-colors focus:outline-none focus:ring-4 focus:ring-emerald-600">
                                <span class="block text-sm font-extrabold">Límite diario</span>
                                <span class="mt-0.5 block text-xs font-semibold opacity-90"
                                      x-text="isFreeMode ? 'Solo con cuenta' : 'Control de gastos'"></span>
                            </button>
                        </div>

                        <!-- Aviso amarillo cuando alguien en modo demo intenta picarle a las herramientas extra -->
                        <div x-show="lockedFeatureAlert"
                             style="display: none;"
                             role="alert"
                             class="mt-5 rounded-xl border-2 border-amber-400 bg-amber-50 p-4 sm:p-5">
                            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                                <div>
                                    <p class="text-base font-extrabold text-slate-900">
                                        Desbloquea el control de presupuesto, recargas y apartados de ahorro
                                    </p>
                                    <p class="mt-1 text-sm text-slate-800">
                                        Estás en la <strong>demo gratuita</strong>. Crea una cuenta gratis para simular depósitos de nómina, separar dinero en apartados de ahorro, configurar límites diarios de seguridad y usar la guía paso a paso.
                                    </p>
                                </div>
                                <div class="flex shrink-0 gap-2">
                                    <a href="{{ route('register') }}"
                                       class="inline-flex items-center justify-center rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-emerald-800 focus:outline-none focus:ring-4 focus:ring-emerald-600">
                                        Registrarme gratis
                                    </a>
                                    <a href="{{ route('login') }}"
                                       class="inline-flex items-center justify-center rounded-xl border-2 border-emerald-700 bg-white px-4 py-2.5 text-sm font-bold text-emerald-900 hover:bg-emerald-50 focus:outline-none focus:ring-4 focus:ring-emerald-600">
                                        Iniciar sesión
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Cuadro gris con el resumen antes de pagar -->
                        <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 p-4 sm:p-5">
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wide text-slate-600">Cargo inmediato</p>
                                    <p class="mt-1 text-2xl font-extrabold text-slate-900" x-text="formatMoney(selectedProduct.price)"></p>
                                </div>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wide text-slate-600">Plazo de pago</p>
                                    <p class="mt-1 text-xl font-extrabold text-emerald-800">1 sola exhibición</p>
                                </div>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wide text-slate-600">Saldo restante tras pago</p>
                                    <p class="mt-1 text-xl font-extrabold"
                                       :class="(balance - selectedProduct.price) >= 0 ? 'text-emerald-700' : 'text-red-700'"
                                       x-text="formatMoney(balance - selectedProduct.price)"></p>
                                </div>
                            </div>
                        </div>

                        <!-- Mensaje verde que avisa si el pago se hizo o si la tarjeta está apagada -->
                        <div x-show="feedbackMessage"
                             style="display: none;"
                             role="status"
                             class="mt-4 rounded-xl border-2 border-emerald-700 bg-emerald-50 p-4 text-base font-bold text-emerald-950"
                             x-text="feedbackMessage">
                        </div>

                        <!-- Botón grandote para confirmar el pago con débito -->
                        <div class="mt-6">
                            <button
                                x-ref="btnBuy"
                                type="button"
                                @click="confirmDebitPurchase()"
                                :disabled="cardFrozen || (balance - selectedProduct.price) < 0"
                                class="flex w-full items-center justify-center rounded-xl bg-emerald-700 px-6 py-4 text-lg font-bold text-white shadow-md hover:bg-emerald-800 disabled:cursor-not-allowed disabled:bg-slate-400 focus:outline-none focus:ring-4 focus:ring-emerald-600">
                                <span x-text="cardFrozen
                                    ? 'Tarjeta apagada (Enciéndela para pagar)'
                                    : ((balance - selectedProduct.price) < 0
                                        ? 'Saldo insuficiente en tu cuenta de débito'
                                        : 'Pagar con tarjeta de débito')"></span>
                            </button>
                        </div>
                    </section>

                </div>

            </div>
        </div>
    </main>

    <!-- PIE DE PÁGINA -->
    <footer class="border-t border-slate-300 bg-white py-6">
        <div class="mx-auto max-w-7xl px-4 text-center sm:px-6 lg:px-8">
            <p class="text-sm font-medium text-slate-700">
                FinanFlow — Simulador educativo de tarjeta de débito. Los saldos y movimientos son ficticios para práctica.
            </p>
        </div>
    </footer>

    <!-- FONDO OSCURO CUANDO SE ENCIENDE LA GUÍA -->
    <div x-show="tourActive"
         style="display: none;"
         class="fixed inset-0 z-30 bg-slate-950/75"
         aria-hidden="true">
    </div>

    <!-- TARJETA FLOTANTE DE LA GUÍA PASO A PASO (solo sale si picas "Iniciar guía") -->
    <div x-show="tourActive"
         style="display: none;"
         :class="currentStep.target === 'card-panel'
            ? 'bottom-4 right-4 left-4 sm:left-auto sm:right-6 sm:bottom-6'
            : 'bottom-4 right-4 left-4 sm:right-auto sm:left-6 sm:bottom-6'"
         class="fixed z-50 w-auto max-w-md rounded-2xl border-2 border-emerald-700 bg-white p-6 shadow-2xl"
         role="dialog"
         aria-modal="true"
         aria-labelledby="tour-title">

        <div class="flex items-center justify-between gap-2">
            <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-extrabold uppercase tracking-wide text-emerald-900"
                  x-text="'Paso ' + (stepIndex + 1) + ' de ' + steps.length"></span>
            <button
                type="button"
                @click="skipTour()"
                class="rounded-lg px-2.5 py-1 text-sm font-bold text-slate-700 underline hover:bg-slate-100 focus:outline-none focus:ring-4 focus:ring-emerald-600">
                Cerrar guía
            </button>
        </div>

        <h2 id="tour-title" class="mt-3 text-xl font-extrabold text-slate-900" x-text="currentStep.title"></h2>
        <p class="mt-2 text-sm leading-relaxed text-slate-700" x-text="currentStep.description"></p>
        <p class="mt-3 rounded-xl border border-amber-300 bg-amber-50 p-3 text-xs font-bold text-slate-900" x-text="currentStep.actionHint"></p>

        <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
            <button
                type="button"
                @click="prevStep()"
                :disabled="stepIndex === 0"
                class="rounded-xl border-2 border-slate-300 bg-white px-4 py-2 text-sm font-bold text-slate-900 hover:bg-slate-100 disabled:opacity-40 focus:outline-none focus:ring-4 focus:ring-emerald-600">
                Anterior
            </button>

            <button
                type="button"
                @click="focusTargetAndNext()"
                class="rounded-xl bg-emerald-700 px-5 py-2 text-sm font-bold text-white hover:bg-emerald-800 focus:outline-none focus:ring-4 focus:ring-emerald-600"
                x-text="stepIndex === steps.length - 1 ? 'Finalizar guía' : 'Ir al elemento'">
            </button>
        </div>
    </div>

</div>

<script>
function debitoSimulator() {
    return {
        isFreeMode: @json($modoGratuito ?? false),
        lockedFeatureAlert: false,
        tourActive: false,
        stepIndex: 0,

        // Valores iniciales limpios (empiezas con $10,000 disponibles, $0 gastados y sin movimientos)
        initialBalance: 10000,
        balance: 10000,
        totalSpent: 0,
        dailyLimit: 6000,
        showCardData: false,
        cardFrozen: false,
        feedbackMessage: '',
        transactions: [],

        // Datos ficticios de la tarjeta de débito
        card: {
            number: '5204 1689 7741 9104',
            expiry: '11/28',
            cvv: '318'
        },

        // Lista de gastos cotidianos para probar pagos con débito
        products: [
            {
                id: 1,
                category: 'Alimentación',
                name: 'Despensa semanal',
                description: 'Gasto cotidiano que se descuenta directo de tu saldo.',
                price: 1200
            },
            {
                id: 2,
                category: 'Servicios',
                name: 'Pago de internet y luz',
                description: 'Pago domiciliado o en línea sin generar deuda.',
                price: 950
            },
            {
                id: 3,
                category: 'Educación',
                name: 'Curso en línea',
                description: 'Compra digital donde conviene revisar tu CVV dinámico.',
                price: 2800
            },
            {
                id: 4,
                category: 'Equipamiento',
                name: 'Monitor de estudio',
                description: 'Compra mayor para comprobar qué pasa si supera tu saldo.',
                price: 5200
            }
        ],

        selectedProduct: {
            id: 1,
            category: 'Alimentación',
            name: 'Despensa semanal',
            description: 'Gasto cotidiano que se descuenta directo de tu saldo.',
            price: 1200
        },

        // Los 3 pasos de la guía por si el usuario la inicia desde arriba
        steps: [
            {
                target: 'card-panel',
                refName: 'btnToggleCard',
                title: '1. Controla tu saldo real y seguridad',
                description: 'Aquí ves el dinero real que tienes disponible. Puedes mostrar tu CVV dinámico o apagar tu tarjeta al instante si no la estás usando.',
                actionHint: 'Pulsa "Ir al elemento" para enfocar los controles de seguridad de tu tarjeta.'
            },
            {
                target: 'items-panel',
                refName: 'firstProductBtn',
                title: '2. Elige un gasto o compra',
                description: 'Selecciona cualquiera de los conceptos para simular un pago inmediato con tu dinero disponible.',
                actionHint: 'Pulsa "Ir al elemento" para ir al primer concepto de gasto.'
            },
            {
                target: 'confirm-panel',
                refName: 'btnBuy',
                title: '3. Administra tu presupuesto y paga',
                description: 'Aquí puedes recargar saldo, crear apartados de ahorro y confirmar el pago en una sola exhibición sin intereses.',
                actionHint: 'Pulsa "Finalizar guía" para explorar libremente tu cuenta de débito.'
            }
        ],

        // Arranca el simulador en blanco y con la guía apagada hasta que el usuario la pida
        initSimulator() {
            this.resetSimulator(false);
            this.tourActive = false;
        },

        // Borra todos los movimientos y deja el saldo inicial listo para volver a practicar
        resetSimulator(showNotice = false) {
            this.balance = this.initialBalance;
            this.totalSpent = 0;
            this.dailyLimit = 6000;
            this.transactions = [];
            this.showCardData = false;
            this.cardFrozen = false;
            this.selectedProduct = this.products[0];
            this.lockedFeatureAlert = false;
            this.feedbackMessage = showNotice
                ? 'Simulador reiniciado. Todos los movimientos se borraron y tu saldo volvió a $10,000 MXN.'
                : '';
        },

        get currentStep() {
            return this.steps[this.stepIndex] || this.steps[0];
        },

        // Prende la guía desde el paso 1 cuando pican el botón
        startTour() {
            this.stepIndex = 0;
            this.tourActive = true;
        },

        // ====== INICIO PARTE ASISTIDA CON IA (Gestión de foco accesible y desplazamiento en el recorrido) ======
        // Avanza al siguiente paso de la guía y enfoca el botón correspondiente con el teclado
        focusTargetAndNext() {
            const step = this.currentStep;
            if (this.stepIndex < this.steps.length - 1) {
                this.stepIndex++;
                this.$nextTick(() => {
                    const el = this.$refs[step.refName];
                    if (el) {
                        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        el.focus();
                    }
                });
            } else {
                this.completeTour();
            }
        },
        // ====== FIN PARTE ASISTIDA CON IA ======

        // Regresa un paso atrás en la guía
        prevStep() {
            if (this.stepIndex > 0) {
                this.stepIndex--;
            }
        },

        // Cierra la guía al terminar y regresa el foco del teclado a la tarjeta
        completeTour() {
            this.tourActive = false;
            this.$nextTick(() => {
                if (this.$refs.btnToggleCard) {
                    this.$refs.btnToggleCard.focus();
                }
            });
        },

        // Cierra la guía si el usuario la cancela
        skipTour() {
            this.tourActive = false;
        },

        // Muestra u oculta el número de tarjeta y el CVV
        toggleCardData() {
            this.showCardData = !this.showCardData;
        },

        // Prende o apaga la tarjeta
        toggleFreezeCard() {
            this.cardFrozen = !this.cardFrozen;
            this.feedbackMessage = this.cardFrozen
                ? 'Has apagado tu tarjeta de débito. Ningún cargo podrá procesarse hasta que la enciendas.'
                : 'Tarjeta encendida nuevamente. Ya puedes realizar pagos.';
        },

        // Cambia el gasto seleccionado
        selectProduct(product) {
            this.selectedProduct = product;
            this.feedbackMessage = '';
        },

        // ====== INICIO PARTE ASISTIDA CON IA (Despacho de acciones de administración de saldo, apartados y límite) ======
        // Maneja recargas, apartados de ahorro y límite diario (si es modo demo, pide iniciar sesión)
        handleAdvancedAction(action) {
            if (this.isFreeMode) {
                this.lockedFeatureAlert = true;
                return;
            }

            this.lockedFeatureAlert = false;

            if (action === 'deposit') {
                this.balance += 2000;
                this.transactions.unshift({
                    id: Date.now(),
                    name: 'Depósito o recarga simulada',
                    typeLabel: 'Abono a cuenta',
                    amount: 2000,
                    isDeposit: true
                });
                this.feedbackMessage = 'Se abonaron $2,000 MXN a tu cuenta de débito.';
            } else if (action === 'savings') {
                if (this.balance < 1000) {
                    this.feedbackMessage = 'No tienes saldo suficiente para apartar $1,000 MXN.';
                    return;
                }
                this.balance -= 1000;
                this.transactions.unshift({
                    id: Date.now(),
                    name: 'Apartado de ahorro personal',
                    typeLabel: 'Transferencia a apartado',
                    amount: 1000,
                    isDeposit: false
                });
                this.feedbackMessage = 'Apartaste $1,000 MXN para tu ahorro. Ya no están disponibles para gasto diario.';
            } else if (action === 'limit') {
                this.dailyLimit = this.dailyLimit === 6000 ? 3000 : 6000;
                this.feedbackMessage = 'Límite diario de gasto actualizado a ' + this.formatMoney(this.dailyLimit) + '.';
            }
        },
        // ====== FIN PARTE ASISTIDA CON IA ======

        // Descuenta el pago del saldo real y lo agrega al historial
        confirmDebitPurchase() {
            if (this.cardFrozen || (this.balance - this.selectedProduct.price) < 0) return;

            const price = this.selectedProduct.price;
            this.balance -= price;
            this.totalSpent += price;

            this.transactions.unshift({
                id: Date.now(),
                name: this.selectedProduct.name,
                typeLabel: 'Pago inmediato con débito',
                amount: price,
                isDeposit: false
            });

            this.feedbackMessage = `Pago realizado por ${this.formatMoney(price)} en "${this.selectedProduct.name}". Tu saldo restante es ${this.formatMoney(this.balance)}.`;
        },

        // Da formato de pesos mexicanos ($0,000)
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
