<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulador de tarjeta de crédito - FinanFlow</title>
    <!-- Jalamos Tailwind para darle estilos rápido sin escribir CSS eterno -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Jalamos Alpine.js para manejar toda la lógica del simulador y la guía sin tanto rollo -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-50 text-slate-900 antialiased selection:bg-blue-700 selection:text-white">

<!-- Contenedor principal: aquí arranca todo el simulador y se limpia si sales de la vista o presionas Escape -->
<div x-data="creditoSimulator()"
     x-init="initSimulator()"
     @pagehide.window="resetSimulator()"
     @keydown.window.escape="if (tourActive) skipTour()"
     class="min-h-screen flex flex-col">

    <!-- Atajo invisible para la gente que navega con la tecla Tab: salta directo al contenido -->
    <a href="#contenido-principal"
       class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:rounded-xl focus:bg-blue-800 focus:px-4 focus:py-3 focus:text-base focus:font-bold focus:text-white focus:shadow-lg">
        Saltar al contenido principal
    </a>

    <!-- BARRA DE ARRIBA (se queda pegada mientras bajas) -->
    <header class="sticky top-0 z-30 border-b border-slate-200 bg-white shadow-sm">
        <nav class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8" aria-label="Navegación del simulador de crédito">
            <div class="flex min-h-[4.5rem] flex-wrap items-center justify-between gap-3 py-3">
                <!-- Logo y nombre de FinanFlow -->
                <a href="{{ ($modoGratuito ?? false) ? url('/') : (Route::has('dashboard') ? route('dashboard') : url('/dashboard')) }}"
                   class="inline-flex items-center gap-2.5 rounded-xl p-1 focus:outline-none focus:ring-4 focus:ring-blue-600">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-700 text-xl font-extrabold text-white" aria-hidden="true">
                        FF
                    </span>
                    <span class="text-2xl font-extrabold tracking-tight text-slate-900">
                        Finan<span class="text-blue-700">Flow</span>
                    </span>
                </a>

                <!-- Botones de navegación y controles del simulador -->
                <div class="flex flex-wrap items-center gap-2.5 sm:gap-3">
                    <!-- Botón para dejar en blanco todos los movimientos cuando quieras -->
                    <button
                        type="button"
                        @click="resetSimulator(true)"
                        class="inline-flex items-center justify-center rounded-xl border-2 border-slate-300 bg-white px-3.5 py-2 text-sm font-bold text-slate-900 hover:bg-slate-100 focus:outline-none focus:ring-4 focus:ring-blue-600 sm:text-base">
                        <span>Reiniciar simulador</span>
                    </button>

                    @if($modoGratuito ?? false)
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center justify-center rounded-xl bg-blue-700 px-3.5 py-2 text-sm font-bold text-white shadow-sm hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-600 sm:text-base">
                            <span>Crear cuenta gratis</span>
                        </a>

                        <a href="{{ route('simulacion.gratuita', 'debito') }}"
                           class="inline-flex items-center justify-center rounded-xl border-2 border-emerald-700 bg-emerald-50 px-3.5 py-2 text-sm font-bold text-emerald-900 hover:bg-emerald-100 focus:outline-none focus:ring-4 focus:ring-emerald-600 sm:text-base">
                            <span>Demo débito</span>
                        </a>

                        <a href="{{ url('/') }}"
                           class="inline-flex items-center justify-center rounded-xl border-2 border-slate-300 bg-slate-100 px-3.5 py-2 text-sm font-bold text-slate-900 hover:bg-slate-200 focus:outline-none focus:ring-4 focus:ring-blue-600 sm:text-base">
                            <span>Volver al inicio</span>
                        </a>
                    @else
                        <!-- Este botón inicia la guía solo cuando el usuario la pide, ya no sale de golpe -->
                        <button
                            type="button"
                            @click="startTour()"
                            class="inline-flex items-center justify-center rounded-xl border-2 border-blue-700 bg-blue-50 px-3.5 py-2 text-sm font-bold text-blue-900 hover:bg-blue-100 focus:outline-none focus:ring-4 focus:ring-blue-600 sm:text-base">
                            <span>Iniciar guía</span>
                        </button>

                        <a href="{{ Route::has('dashboard') ? route('dashboard') : url('/dashboard') }}"
                           class="inline-flex items-center justify-center rounded-xl border-2 border-slate-300 bg-slate-100 px-3.5 py-2 text-sm font-bold text-slate-900 hover:bg-slate-200 focus:outline-none focus:ring-4 focus:ring-blue-600 sm:text-base">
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

            <!-- Encabezado de bienvenida de esta vista -->
            <div class="mb-8 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
                <div>
                    <span class="inline-block rounded-full border border-blue-200 bg-blue-50 px-3.5 py-1 text-sm font-bold text-blue-900">
                        Simulador educativo • Tarjeta de crédito {{ ($modoGratuito ?? false) ? '(Modo demo)' : '' }}
                    </span>
                    <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                        Tu tarjeta de crédito y plazos de pago
                    </h1>
                    <p class="mt-2 max-w-3xl text-base leading-relaxed text-slate-700 sm:text-lg">
                        Practica compras con línea de crédito, compara pagos de contado contra meses sin intereses y aprende cómo funciona tu fecha de corte.
                    </p>
                </div>
            </div>

            <!-- CUADRÍCULA PRINCIPAL (1 columna en cel, 12 columnas en compu) -->
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">

                <!-- LADO IZQUIERDO: LA TARJETA, LOS SALDOS Y EL HISTORIAL -->
                <div class="space-y-6 lg:col-span-5">

                    <!-- SECCIÓN DE LA TARJETA Y CONTROLES DE SEGURIDAD -->
                    <section aria-labelledby="tarjeta-credito-titulo"
                             :class="tourActive && currentStep.target === 'card-panel' ? 'relative z-40 ring-4 ring-amber-400' : ''"
                             class="rounded-2xl border-2 border-slate-200 bg-white p-5 shadow-md sm:p-6">

                        <div class="flex items-center justify-between gap-2">
                            <h2 id="tarjeta-credito-titulo" class="text-xl font-extrabold text-slate-900">
                                Línea de crédito
                            </h2>
                            <span :class="cardFrozen ? 'border-red-300 bg-red-50 text-red-900' : 'border-blue-200 bg-blue-50 text-blue-900'"
                                  class="rounded-lg border px-2.5 py-1 text-xs font-bold uppercase tracking-wide"
                                  x-text="cardFrozen ? 'Tarjeta apagada' : 'Activa'">
                            </span>
                        </div>

                        <!-- Dibujo del plástico de la tarjeta -->
                        <div :class="cardFrozen ? 'bg-slate-700 opacity-85' : 'bg-gradient-to-br from-slate-900 via-blue-950 to-slate-900'"
                             class="mt-4 rounded-2xl p-5 text-white shadow-lg transition-colors sm:p-6">
                            <div class="flex items-center justify-between gap-4">
                                <span class="rounded-md bg-blue-600 px-2.5 py-1 text-xs font-extrabold uppercase tracking-wider text-white">
                                    Crédito FinanFlow
                                </span>
                                <span class="text-sm font-bold text-slate-300">CRÉDITO SIM</span>
                            </div>

                            <!-- Los 16 dígitos de la tarjeta -->
                            <div class="mt-6">
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-300">Número de tarjeta</p>
                                <p class="mt-1 font-mono text-xl font-bold tracking-wider sm:text-2xl" x-text="showCardData ? card.number : '•••• •••• •••• 4829'"></p>
                            </div>

                            <!-- Vigencia, CVV y nombre del dueño -->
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

                        <!-- Botones para mostrar los números o apagar la tarjeta -->
                        <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <button
                                x-ref="btnToggleCard"
                                type="button"
                                @click="toggleCardData()"
                                :aria-pressed="showCardData.toString()"
                                class="flex items-center justify-center rounded-xl border-2 border-slate-300 bg-slate-50 px-4 py-3 text-sm font-bold text-slate-900 hover:bg-slate-100 focus:outline-none focus:ring-4 focus:ring-blue-600">
                                <span x-text="showCardData ? 'Ocultar datos' : 'Mostrar CVV y núm.'"></span>
                            </button>

                            <button
                                type="button"
                                @click="toggleFreezeCard()"
                                :aria-pressed="cardFrozen.toString()"
                                :class="cardFrozen
                                    ? 'border-blue-700 bg-blue-50 text-blue-900 hover:bg-blue-100'
                                    : 'border-slate-300 bg-slate-50 text-slate-900 hover:bg-slate-100'"
                                class="flex items-center justify-center rounded-xl border-2 px-4 py-3 text-sm font-bold focus:outline-none focus:ring-4 focus:ring-blue-600">
                                <span x-text="cardFrozen ? 'Encender tarjeta' : 'Apagar tarjeta'"></span>
                            </button>
                        </div>

                        <!-- Cuadritos con el resumen de saldo disponible, deuda y fechas -->
                        <dl class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="rounded-xl border border-blue-200 bg-blue-50/70 p-4">
                                <dt class="text-sm font-semibold text-blue-950">Crédito disponible</dt>
                                <dd class="mt-1 text-2xl font-extrabold text-blue-700" x-text="formatMoney(availableCredit)"></dd>
                            </div>

                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                <dt class="text-sm font-semibold text-slate-600">Saldo usado (Deuda)</dt>
                                <dd class="mt-1 text-2xl font-extrabold text-slate-900" x-text="formatMoney(usedCredit)"></dd>
                            </div>

                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                <dt class="text-sm font-semibold text-slate-600">Fecha de corte</dt>
                                <dd class="mt-1 text-lg font-extrabold text-slate-900">Día 15 de cada mes</dd>
                            </div>

                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                <dt class="text-sm font-semibold text-slate-600">Pago mensual estimado</dt>
                                <dd class="mt-1 text-xl font-extrabold text-emerald-700" x-text="formatMoney(monthlyDue)"></dd>
                            </div>
                        </dl>

                        <!-- Botón para abonar dinero a la tarjeta y bajar la deuda -->
                        <div class="mt-4">
                            <button
                                type="button"
                                @click="payCardBalance()"
                                :disabled="usedCredit <= 0"
                                class="w-full rounded-xl border-2 border-emerald-700 bg-emerald-50 px-4 py-2.5 text-sm font-bold text-emerald-950 hover:bg-emerald-100 disabled:cursor-not-allowed disabled:opacity-50 focus:outline-none focus:ring-4 focus:ring-emerald-600">
                                Simular pago a mi tarjeta (Abonar $1,000)
                            </button>
                        </div>

                        <!-- Tip rápido sobre cómo usar el crédito sin endeudarse -->
                        <div class="mt-4 rounded-xl border-2 border-blue-100 bg-blue-50/60 p-4">
                            <p class="text-xs font-bold uppercase tracking-wide text-blue-900">Regla de oro del crédito</p>
                            <p class="mt-1 text-sm text-slate-800">
                                El límite de crédito <strong>no es dinero extra</strong>, es un préstamo revolvente. Si pagas el total antes de tu fecha límite, <strong>no pagas intereses</strong>.
                            </p>
                        </div>
                    </section>

                    <!-- ESTADO DE CUENTA SIMULADO (se borra solo al salir o al reiniciar) -->
                    <section aria-labelledby="historial-credito-titulo" class="rounded-2xl border-2 border-slate-200 bg-white p-5 shadow-md sm:p-6">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h2 id="historial-credito-titulo" class="text-xl font-extrabold text-slate-900">
                                Estado de cuenta simulado
                            </h2>
                            <button
                                type="button"
                                @click="resetSimulator(true)"
                                :disabled="transactions.length === 0 && usedCredit === 0"
                                class="rounded-lg border border-slate-300 bg-slate-50 px-2.5 py-1 text-xs font-bold text-slate-800 hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-40 focus:outline-none focus:ring-4 focus:ring-blue-600">
                                Limpiar historial
                            </button>
                        </div>
                        <p class="mt-1 text-sm text-slate-700">
                            Compras cargadas a tu línea de crédito y pagos realizados en esta sesión.
                        </p>

                        <!-- Aviso cuando el historial está en blanco -->
                        <div x-show="transactions.length === 0"
                             class="mt-4 rounded-xl border border-dashed border-slate-300 bg-slate-50 p-5 text-center">
                            <p class="text-sm font-bold text-slate-700">Aún no hay movimientos registrados</p>
                            <p class="mt-1 text-xs text-slate-600">Elige un artículo de la derecha y confirma una compra para verla reflejada aquí.</p>
                        </div>

                        <!-- Lista de compras y abonos hechos en esta sesión -->
                        <ul x-show="transactions.length > 0" class="mt-4 divide-y divide-slate-200">
                            <template x-for="item in transactions" :key="item.id">
                                <li class="flex flex-wrap items-center justify-between gap-2 py-3">
                                    <div>
                                        <p class="text-base font-bold text-slate-900" x-text="item.name"></p>
                                        <p class="text-xs font-semibold text-slate-600" x-text="item.planLabel"></p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-base font-extrabold"
                                           :class="item.isPayment ? 'text-emerald-700' : 'text-slate-900'"
                                           x-text="(item.isPayment ? '-' : '+') + formatMoney(item.amount)"></p>
                                        <p class="text-xs font-semibold text-slate-600" x-text="item.monthlyText"></p>
                                    </div>
                                </li>
                            </template>
                        </ul>
                    </section>

                </div>

                <!-- LADO DERECHO: ELEGIR PRODUCTO Y PLAZOS DE PAGO -->
                <div class="space-y-6 lg:col-span-7">

                    <!-- PASO 1: ESCOGER QUÉ QUIERES COMPRAR -->
                    <section aria-labelledby="articulos-titulo"
                             :class="tourActive && currentStep.target === 'items-panel' ? 'relative z-40 ring-4 ring-amber-400' : ''"
                             class="rounded-2xl border-2 border-slate-200 bg-white p-5 shadow-md sm:p-6">

                        <h2 id="articulos-titulo" class="text-2xl font-extrabold text-slate-900">
                            1. Elige un artículo para simular una compra
                        </h2>
                        <p class="mt-1 text-base text-slate-700">
                            Selecciona un producto para probar cómo afecta tu línea de crédito y tus mensualidades.
                        </p>

                        <!-- Tarjetitas de productos seleccionables -->
                        <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <template x-for="(product, index) in products" :key="product.id">
                                <button
                                    :x-ref="index === 0 ? 'firstProductBtn' : null"
                                    type="button"
                                    @click="selectProduct(product)"
                                    :aria-pressed="(selectedProduct.id === product.id).toString()"
                                    :class="selectedProduct.id === product.id
                                        ? 'border-blue-700 bg-blue-50 ring-2 ring-blue-700'
                                        : 'border-slate-200 bg-white hover:border-slate-400 hover:bg-slate-50'"
                                    class="flex flex-col justify-between rounded-xl border-2 p-4 text-left transition-colors focus:outline-none focus:ring-4 focus:ring-blue-600">
                                    <div>
                                        <span class="inline-block rounded-md bg-slate-100 px-2.5 py-0.5 text-xs font-bold text-slate-700" x-text="product.category"></span>
                                        <h3 class="mt-2 text-lg font-extrabold text-slate-900" x-text="product.name"></h3>
                                        <p class="mt-1 text-sm text-slate-700" x-text="product.description"></p>
                                    </div>
                                    <p class="mt-4 text-xl font-extrabold text-blue-800" x-text="formatMoney(product.price)"></p>
                                </button>
                            </template>
                        </div>
                    </section>

                    <!-- PASO 2: ELEGIR A CUÁNTOS MESES PAGAR Y CONFIRMAR -->
                    <section aria-labelledby="confirmar-credito-titulo"
                             :class="tourActive && currentStep.target === 'confirm-panel' ? 'relative z-40 ring-4 ring-amber-400' : ''"
                             class="rounded-2xl border-2 border-slate-200 bg-white p-5 shadow-md sm:p-6">

                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h2 id="confirmar-credito-titulo" class="text-2xl font-extrabold text-slate-900">
                                2. Elige el plazo y confirma la compra
                            </h2>
                            @if($modoGratuito ?? false)
                                <span class="rounded-lg border border-amber-300 bg-amber-50 px-3 py-1 text-xs font-extrabold uppercase tracking-wide text-amber-900">
                                    Modo demo • Contado libre
                                </span>
                            @endif
                        </div>

                        <p class="mt-1 text-base text-slate-700">
                            Artículo seleccionado: <strong class="text-slate-900" x-text="selectedProduct.name"></strong> (<span class="font-bold text-blue-800" x-text="formatMoney(selectedProduct.price)"></span>).
                        </p>

                        <!-- Botones para escoger si es de contado o a meses -->
                        <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-3" role="group" aria-label="Opciones de plazo de pago">
                            <!-- Opción de 1 solo pago (siempre disponible) -->
                            <button
                                type="button"
                                @click="selectPlan('contado')"
                                :aria-pressed="(selectedPlan === 'contado').toString()"
                                :class="selectedPlan === 'contado'
                                    ? 'border-blue-700 bg-blue-50 text-blue-950 ring-2 ring-blue-700'
                                    : 'border-slate-300 bg-white text-slate-900 hover:bg-slate-50'"
                                class="rounded-xl border-2 px-3 py-3 text-center transition-colors focus:outline-none focus:ring-4 focus:ring-blue-600">
                                <span class="block text-sm font-extrabold">1 pago (Contado)</span>
                                <span class="mt-0.5 block text-xs font-semibold opacity-90">0% interés • Libre</span>
                            </button>

                            <!-- Opción de 6 meses sin intereses -->
                            <button
                                type="button"
                                @click="selectPlan('6msi')"
                                :aria-pressed="(selectedPlan === '6msi').toString()"
                                :class="isFreeMode
                                    ? 'border-slate-200 bg-slate-100 text-slate-500 hover:border-amber-400 hover:bg-amber-50/50'
                                    : (selectedPlan === '6msi'
                                        ? 'border-blue-700 bg-blue-50 text-blue-950 ring-2 ring-blue-700'
                                        : 'border-slate-300 bg-white text-slate-900 hover:bg-slate-50')"
                                class="rounded-xl border-2 px-3 py-3 text-center transition-colors focus:outline-none focus:ring-4 focus:ring-blue-600">
                                <span class="block text-sm font-extrabold">6 meses sin intereses</span>
                                <span class="mt-0.5 block text-xs font-semibold opacity-90"
                                      x-text="isFreeMode ? 'Solo con cuenta' : '0% interés • 6 pagos'"></span>
                            </button>

                            <!-- Opción de 12 meses con interés -->
                            <button
                                type="button"
                                @click="selectPlan('12con')"
                                :aria-pressed="(selectedPlan === '12con').toString()"
                                :class="isFreeMode
                                    ? 'border-slate-200 bg-slate-100 text-slate-500 hover:border-amber-400 hover:bg-amber-50/50'
                                    : (selectedPlan === '12con'
                                        ? 'border-blue-700 bg-blue-50 text-blue-950 ring-2 ring-blue-700'
                                        : 'border-slate-300 bg-white text-slate-900 hover:bg-slate-50')"
                                class="rounded-xl border-2 px-3 py-3 text-center transition-colors focus:outline-none focus:ring-4 focus:ring-blue-600">
                                <span class="block text-sm font-extrabold">12 meses con interés</span>
                                <span class="mt-0.5 block text-xs font-semibold opacity-90"
                                      x-text="isFreeMode ? 'Solo con cuenta' : '+18% anual • 12 pagos'"></span>
                            </button>
                        </div>

                        <!-- Alerta amarilla si alguien en modo demo intenta picarle a los meses -->
                        <div x-show="lockedFeatureAlert"
                             style="display: none;"
                             role="alert"
                             class="mt-5 rounded-xl border-2 border-amber-400 bg-amber-50 p-4 sm:p-5">
                            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                                <div>
                                    <p class="text-base font-extrabold text-slate-900">
                                        Desbloquea los meses sin intereses (MSI) y el cálculo de intereses
                                    </p>
                                    <p class="mt-1 text-sm text-slate-800">
                                        Estás en la <strong>demo gratuita</strong>. Crea una cuenta gratis para simular compras a 6 y 12 meses, ver cuánto pagas de intereses reales y usar la guía paso a paso.
                                    </p>
                                </div>
                                <div class="flex shrink-0 gap-2">
                                    <a href="{{ route('register') }}"
                                       class="inline-flex items-center justify-center rounded-xl bg-blue-700 px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-600">
                                        Registrarme gratis
                                    </a>
                                    <a href="{{ route('login') }}"
                                       class="inline-flex items-center justify-center rounded-xl border-2 border-blue-700 bg-white px-4 py-2.5 text-sm font-bold text-blue-900 hover:bg-blue-50 focus:outline-none focus:ring-4 focus:ring-blue-600">
                                        Iniciar sesión
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Cuadro gris con el cálculo final de cuánto va a pagar -->
                        <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 p-4 sm:p-5">
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wide text-slate-600">Total a pagar</p>
                                    <p class="mt-1 text-2xl font-extrabold text-slate-900" x-text="formatMoney(calculatedTotal)"></p>
                                </div>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wide text-slate-600">Mensualidad</p>
                                    <p class="mt-1 text-xl font-extrabold text-blue-800" x-text="formatMoney(calculatedMonthly) + ' / mes'"></p>
                                </div>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wide text-slate-600">Crédito tras compra</p>
                                    <p class="mt-1 text-xl font-extrabold"
                                       :class="(availableCredit - calculatedTotal) >= 0 ? 'text-emerald-700' : 'text-red-700'"
                                       x-text="formatMoney(availableCredit - calculatedTotal)"></p>
                                </div>
                            </div>
                        </div>

                        <!-- Mensaje azul que avisa si la compra pasó o si apagaste la tarjeta -->
                        <div x-show="feedbackMessage"
                             style="display: none;"
                             role="status"
                             class="mt-4 rounded-xl border-2 border-blue-700 bg-blue-50 p-4 text-base font-bold text-blue-950"
                             x-text="feedbackMessage">
                        </div>

                        <!-- Botón grandote para confirmar la compra -->
                        <div class="mt-6">
                            <button
                                x-ref="btnBuy"
                                type="button"
                                @click="confirmCreditPurchase()"
                                :disabled="cardFrozen || (availableCredit - calculatedTotal) < 0"
                                class="flex w-full items-center justify-center rounded-xl bg-blue-700 px-6 py-4 text-lg font-bold text-white shadow-md hover:bg-blue-800 disabled:cursor-not-allowed disabled:bg-slate-400 focus:outline-none focus:ring-4 focus:ring-blue-600">
                                <span x-text="cardFrozen
                                    ? 'Tarjeta apagada (Enciéndela para comprar)'
                                    : ((availableCredit - calculatedTotal) < 0
                                        ? 'Línea de crédito insuficiente'
                                        : 'Confirmar compra a crédito')"></span>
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
                FinanFlow — Simulador educativo de tarjeta de crédito. Las líneas y cargos son ficticios para práctica.
            </p>
        </div>
    </footer>

    <!-- FONDO OSCURO CUANDO SE PRENDE LA GUÍA -->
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
         class="fixed z-50 w-auto max-w-md rounded-2xl border-2 border-blue-700 bg-white p-6 shadow-2xl"
         role="dialog"
         aria-modal="true"
         aria-labelledby="tour-title">

        <div class="flex items-center justify-between gap-2">
            <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-extrabold uppercase tracking-wide text-blue-900"
                  x-text="'Paso ' + (stepIndex + 1) + ' de ' + steps.length"></span>
            <button
                type="button"
                @click="skipTour()"
                class="rounded-lg px-2.5 py-1 text-sm font-bold text-slate-700 underline hover:bg-slate-100 focus:outline-none focus:ring-4 focus:ring-blue-600">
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
                class="rounded-xl border-2 border-slate-300 bg-white px-4 py-2 text-sm font-bold text-slate-900 hover:bg-slate-100 disabled:opacity-40 focus:outline-none focus:ring-4 focus:ring-blue-600">
                Anterior
            </button>

            <button
                type="button"
                @click="focusTargetAndNext()"
                class="rounded-xl bg-blue-700 px-5 py-2 text-sm font-bold text-white hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-600"
                x-text="stepIndex === steps.length - 1 ? 'Finalizar guía' : 'Ir al elemento'">
            </button>
        </div>
    </div>

</div>

<script>
function creditoSimulator() {
    return {
        isFreeMode: @json($modoGratuito ?? false),
        lockedFeatureAlert: false,
        tourActive: false,
        stepIndex: 0,

        // Valores iniciales limpios (cuando entras o reinicias, empiezas desde cero)
        creditLimit: 15000,
        usedCredit: 0,
        monthlyDue: 0,
        showCardData: false,
        cardFrozen: false,
        selectedPlan: 'contado',
        feedbackMessage: '',
        transactions: [],

        // Datos ficticios de la tarjeta
        card: {
            number: '4532 8910 3321 4829',
            expiry: '09/29',
            cvv: '742'
        },

        // Catálogo de artículos para probar compras
        products: [
            {
                id: 1,
                category: 'Tecnología',
                name: 'Laptop de estudio',
                description: 'Equipo ideal para probar pagos a meses sin intereses.',
                price: 8400
            },
            {
                id: 2,
                category: 'Hogar',
                name: 'Cafetera automática',
                description: 'Compra mediana para comparar contado contra 6 meses.',
                price: 2400
            },
            {
                id: 3,
                category: 'Movilidad',
                name: 'Bicicleta urbana',
                description: 'Evalúa el impacto en tu línea disponible.',
                price: 4800
            },
            {
                id: 4,
                category: 'Entretenimiento',
                name: 'Consola de videojuegos',
                description: 'Compra alta para comprobar el límite de crédito.',
                price: 9600
            }
        ],

        selectedProduct: {
            id: 1,
            category: 'Tecnología',
            name: 'Laptop de estudio',
            description: 'Equipo ideal para probar pagos a meses sin intereses.',
            price: 8400
        },

        // Los 3 pasos de la guía por si el usuario le pica a "Iniciar guía"
        steps: [
            {
                target: 'card-panel',
                refName: 'btnToggleCard',
                title: '1. Revisa tu línea de crédito y seguridad',
                description: 'Aquí ves cuánto crédito tienes disponible y cuánto debes. Puedes mostrar tu CVV dinámico o apagar tu tarjeta si no la usas.',
                actionHint: 'Pulsa "Ir al elemento" para enfocar los controles de tu tarjeta.'
            },
            {
                target: 'items-panel',
                refName: 'firstProductBtn',
                title: '2. Elige un artículo para comprar',
                description: 'Selecciona cualquiera de los artículos para simular cómo se descuenta de tu línea de crédito.',
                actionHint: 'Pulsa "Ir al elemento" para ir al primer artículo.'
            },
            {
                target: 'confirm-panel',
                refName: 'btnBuy',
                title: '3. Compara plazos y confirma',
                description: 'Prueba pagar de contado o a meses para ver la diferencia en tu mensualidad y en los intereses.',
                actionHint: 'Pulsa "Finalizar guía" para usar el simulador libremente.'
            }
        ],

        // ====== INICIO PARTE ASISTIDA CON IA (Cálculo reactivo de crédito disponible, intereses y mensualidades) ======
        // Calcula cuánto crédito te queda libre
        get availableCredit() {
            return this.creditLimit - this.usedCredit;
        },

        // Calcula el total (le suma 18% si escoges 12 meses con interés)
        get calculatedTotal() {
            const base = this.selectedProduct.price;
            if (this.selectedPlan === '12con') {
                return Math.round(base * 1.18);
            }
            return base;
        },

        // Divide el total entre los meses elegidos
        get calculatedMonthly() {
            if (this.selectedPlan === '6msi') {
                return Math.round(this.calculatedTotal / 6);
            }
            if (this.selectedPlan === '12con') {
                return Math.round(this.calculatedTotal / 12);
            }
            return this.calculatedTotal;
        },
        // ====== FIN PARTE ASISTIDA CON IA ======

        // Arranca el simulador en blanco y con la guía apagada hasta que el usuario la pida
        initSimulator() {
            this.resetSimulator(false);
            this.tourActive = false;
        },

        // Deja todos los movimientos, saldos y opciones completamente limpios
        resetSimulator(showNotice = false) {
            this.usedCredit = 0;
            this.monthlyDue = 0;
            this.transactions = [];
            this.showCardData = false;
            this.cardFrozen = false;
            this.selectedPlan = 'contado';
            this.selectedProduct = this.products[0];
            this.lockedFeatureAlert = false;
            this.feedbackMessage = showNotice
                ? 'Simulador reiniciado. Todos tus movimientos y saldos volvieron a empezar en cero.'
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
        // Avanza al siguiente paso de la guía y enfoca el elemento con el teclado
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

        // Regresa un paso en la guía
        prevStep() {
            if (this.stepIndex > 0) {
                this.stepIndex--;
            }
        },

        // Termina la guía y regresa el foco del teclado a la tarjeta
        completeTour() {
            this.tourActive = false;
            this.$nextTick(() => {
                if (this.$refs.btnToggleCard) {
                    this.$refs.btnToggleCard.focus();
                }
            });
        },

        // Cierra la guía si el usuario ya no quiere verla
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
                ? 'Has apagado tu tarjeta de crédito. Ningún cargo podrá procesarse hasta que la enciendas.'
                : 'Tarjeta encendida nuevamente. Ya puedes realizar compras.';
        },

        // Cambia el producto seleccionado
        selectProduct(product) {
            this.selectedProduct = product;
            this.feedbackMessage = '';
        },

        // Cambia el plazo de pago (si es modo demo, bloquea los meses y avisa)
        selectPlan(plan) {
            if (this.isFreeMode && plan !== 'contado') {
                this.lockedFeatureAlert = true;
                this.selectedPlan = 'contado';
                return;
            }
            this.lockedFeatureAlert = false;
            this.selectedPlan = plan;
            this.feedbackMessage = '';
        },

        // Abona hasta $1,000 a la deuda de la tarjeta
        payCardBalance() {
            if (this.usedCredit <= 0) return;
            const payment = Math.min(1000, this.usedCredit);
            this.usedCredit -= payment;
            this.monthlyDue = Math.max(0, this.monthlyDue - payment);

            this.transactions.unshift({
                id: Date.now(),
                name: 'Abono a tarjeta de crédito',
                planLabel: 'Pago recibido',
                amount: payment,
                monthlyText: 'Libera línea disponible',
                isPayment: true
            });

            this.feedbackMessage = `Abonaste ${this.formatMoney(payment)} a tu tarjeta. Tu crédito disponible subió a ${this.formatMoney(this.availableCredit)}.`;
        },

        // Registra la compra en el estado de cuenta simulado y descuenta el crédito
        confirmCreditPurchase() {
            if (this.cardFrozen || (this.availableCredit - this.calculatedTotal) < 0) return;

            const total = this.calculatedTotal;
            const monthly = this.calculatedMonthly;

            let planLabel = '1 pago (Contado)';
            if (this.selectedPlan === '6msi') planLabel = '6 meses sin intereses';
            if (this.selectedPlan === '12con') planLabel = '12 meses con interés';

            this.usedCredit += total;
            this.monthlyDue += monthly;

            this.transactions.unshift({
                id: Date.now(),
                name: this.selectedProduct.name,
                planLabel: planLabel,
                amount: total,
                monthlyText: this.formatMoney(monthly) + ' / mes',
                isPayment: false
            });

            this.feedbackMessage = `Compra aprobada por ${this.formatMoney(total)} (${planLabel}). Pagarás ${this.formatMoney(monthly)} al mes.`;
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
