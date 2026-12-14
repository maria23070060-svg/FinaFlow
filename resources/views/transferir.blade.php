<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transferir dinero - FinanFlow</title>
    <!-- Jalamos Tailwind para darle el diseño de banca real sin escribir CSS eterno -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Jalamos Alpine.js para validar el formulario, descontar el saldo y correr la guía -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-100 text-slate-900 antialiased selection:bg-blue-700 selection:text-white">

<!-- Contenedor general: la guía arranca apagada hasta que el usuario le pica a "Iniciar guía" -->
<div x-data="bancaTransferencia()"
     @keydown.window.escape="if (tourActive) closeTour()"
     class="min-h-screen flex flex-col">

    <!-- Atajo invisible para quienes navegan con la tecla Tab: brinca directo al formulario -->
    <a href="#contenido-principal"
       class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:rounded-xl focus:bg-blue-800 focus:px-4 focus:py-3 focus:text-base focus:font-bold focus:text-white focus:shadow-lg">
        Saltar al contenido principal
    </a>

    <!-- BARRA DE ARRIBA -->
    <header class="sticky top-0 z-30 border-b border-slate-200 bg-white shadow-sm">
        <nav class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8" aria-label="Navegación de transferencias">
            <div class="flex min-h-[4.5rem] flex-wrap items-center justify-between gap-3 py-3">

                <!-- Logo y nombre del banco -->
                <a href="{{ Route::has('debito') ? route('debito') : url('/debito') }}"
                   class="inline-flex items-center gap-2.5 rounded-xl p-1 focus:outline-none focus:ring-4 focus:ring-blue-600">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-700 text-xl font-extrabold text-white" aria-hidden="true">
                        FF
                    </span>
                    <div>
                        <span class="block text-xl font-extrabold leading-none tracking-tight text-slate-900">
                            Banco Finan<span class="text-blue-700">Flow</span>
                        </span>
                        <span class="mt-0.5 block text-xs font-semibold text-slate-500">
                            Transferencias SPEI
                        </span>
                    </div>
                </a>

                <!-- Botón para iniciar la guía y regresar a la tarjeta de débito -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <button
                        type="button"
                        @click="startTour()"
                        class="inline-flex items-center justify-center rounded-xl bg-blue-700 px-4 py-2 text-sm font-bold text-white shadow-sm hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-600 sm:text-base">
                        <span>Iniciar guía</span>
                    </button>

                    <a href="{{ Route::has('debito') ? route('debito') : url('/debito') }}"
                       class="inline-flex items-center justify-center rounded-xl border-2 border-slate-300 bg-slate-100 px-3.5 py-2 text-sm font-bold text-slate-900 hover:bg-slate-200 focus:outline-none focus:ring-4 focus:ring-blue-600 sm:text-base">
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
                <p class="text-sm font-bold text-blue-800">
                    Banco FinanFlow • Envío electrónico sin comisión
                </p>
                <h1 class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                    Transferir dinero
                </h1>
                <p class="mt-1 text-base text-slate-600">
                    Envía dinero al instante a cuentas de Banco FinanFlow o a cualquier otro banco.
                </p>
            </div>

            <!-- CUADRÍCULA DE DOS COLUMNAS: FORMULARIO A LA IZQUIERDA + RESUMEN Y COMPROBANTE A LA DERECHA -->
            <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12">

                <!-- COLUMNA IZQUIERDA (7 COLUMNAS): FORMULARIO DE TRANSFERENCIA -->
                <section aria-labelledby="titulo-formulario" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-md sm:p-8 lg:col-span-7">

                    <h2 id="titulo-formulario" class="text-xl font-extrabold text-slate-900">
                        Datos de la transferencia
                    </h2>

                    <!-- 1. CUENTA DE ORIGEN -->
                    <div :class="isHighlighted('origin-account') ? 'relative z-40 ring-4 ring-amber-400' : ''"
                         class="mt-5 rounded-2xl border border-emerald-200 bg-emerald-50/70 p-4 transition-all">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <p class="text-xs font-bold text-emerald-950">Cuenta de origen</p>
                                <p class="mt-0.5 text-sm font-extrabold text-slate-900">
                                    Cuenta efectiva digital • {{ Auth::user()->name ?? 'María' }}
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-xs font-semibold text-emerald-900">Saldo disponible</p>
                                <p class="text-xl font-extrabold text-emerald-800" x-text="formatMoney(balance)"></p>
                            </div>
                        </div>
                    </div>

                    <!-- 2. CONTACTOS FRECUENTES (ATAJO RÁPIDO) -->
                    <div :class="isHighlighted('quick-contacts') ? 'relative z-40 rounded-2xl bg-slate-50 p-3 ring-4 ring-amber-400' : ''"
                         class="mt-6 transition-all">
                        <p class="text-sm font-bold text-slate-800">Contactos frecuentes (Opcional)</p>
                        <p class="text-xs text-slate-500">Toca un contacto para llenar sus datos automáticamente.</p>

                        <div class="mt-3 grid grid-cols-1 gap-2.5 sm:grid-cols-3">
                            <template x-for="contact in contacts" :key="contact.id">
                                <button
                                    type="button"
                                    @click="selectContact(contact)"
                                    class="flex flex-col items-start rounded-xl border border-slate-200 bg-slate-50 p-3 text-left transition-colors hover:border-blue-600 hover:bg-blue-50/60 focus:outline-none focus:ring-4 focus:ring-blue-600">
                                    <span class="text-sm font-extrabold text-slate-900" x-text="contact.name"></span>
                                    <span class="mt-0.5 text-xs font-semibold text-blue-800" x-text="contact.bank"></span>
                                    <span class="mt-0.5 font-mono text-xs text-slate-500" x-text="'•••• ' + contact.account.slice(-4)"></span>
                                </button>
                            </template>
                        </div>
                    </div>

                    <!-- FORMULARIO PRINCIPAL -->
                    <form @submit.prevent="submitTransfer()" class="mt-6 space-y-5">

                        <!-- 3. CLABE O NÚMERO DE TARJETA DESTINO -->
                        <div :class="isHighlighted('destination-account') ? 'relative z-40 rounded-2xl bg-white p-3 ring-4 ring-amber-400' : ''"
                             class="transition-all">
                            <label for="cuenta-destino" class="block text-sm font-bold text-slate-900">
                                CLABE (18 dígitos) o número de tarjeta (16 dígitos)
                            </label>
                            <input
                                id="cuenta-destino"
                                type="text"
                                inputmode="numeric"
                                maxlength="18"
                                x-model="form.account"
                                @input="form.account = form.account.replace(/\D/g, '')"
                                placeholder="Ejemplo: 012180015489203418"
                                class="mt-1.5 block w-full rounded-xl border-2 border-slate-300 bg-white px-4 py-3 font-mono text-base font-bold text-slate-900 placeholder:font-sans placeholder:font-normal placeholder:text-slate-400 focus:border-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-600/20">
                            <p class="mt-1 text-xs text-slate-500">
                                Dígitos ingresados: <span class="font-bold text-slate-800" x-text="form.account.length"></span> (deben ser 16 o 18 números).
                            </p>
                        </div>

                        <!-- 4. BANCO DESTINO Y NOMBRE DEL BENEFICIARIO -->
                        <div :class="isHighlighted('recipient-info') ? 'relative z-40 rounded-2xl bg-white p-3 ring-4 ring-amber-400' : ''"
                             class="grid grid-cols-1 gap-4 sm:grid-cols-2 transition-all">
                            <div>
                                <label for="banco-destino" class="block text-sm font-bold text-slate-900">
                                    Banco destino
                                </label>
                                <select
                                    id="banco-destino"
                                    x-model="form.bank"
                                    class="mt-1.5 block w-full rounded-xl border-2 border-slate-300 bg-white px-3.5 py-3 text-base font-semibold text-slate-900 focus:border-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-600/20">
                                    <option value="">Selecciona un banco</option>
                                    <option value="Banco FinanFlow">Banco FinanFlow</option>
                                    <option value="BBVA México">BBVA México</option>
                                    <option value="Santander">Santander</option>
                                    <option value="Banamex">Banamex</option>
                                    <option value="Banorte">Banorte</option>
                                    <option value="Nu México">Nu México</option>
                                    <option value="Mercado Pago W">Mercado Pago W</option>
                                </select>
                            </div>

                            <div>
                                <label for="nombre-beneficiario" class="block text-sm font-bold text-slate-900">
                                    Nombre del destinatario
                                </label>
                                <input
                                    id="nombre-beneficiario"
                                    type="text"
                                    x-model="form.recipientName"
                                    placeholder="Nombre completo"
                                    class="mt-1.5 block w-full rounded-xl border-2 border-slate-300 bg-white px-4 py-3 text-base font-semibold text-slate-900 placeholder:font-normal placeholder:text-slate-400 focus:border-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-600/20">
                            </div>
                        </div>

                        <!-- 5. MONTO A TRANSFERIR -->
                        <div :class="isHighlighted('amount-field') ? 'relative z-40 rounded-2xl bg-white p-3 ring-4 ring-amber-400' : ''"
                             class="transition-all">
                            <label for="monto-transferencia" class="block text-sm font-bold text-slate-900">
                                Monto a transferir (MXN)
                            </label>
                            <div class="relative mt-1.5">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-lg font-extrabold text-slate-500">$</span>
                                <input
                                    id="monto-transferencia"
                                    type="number"
                                    min="1"
                                    step="1"
                                    x-model.number="form.amount"
                                    placeholder="0"
                                    class="block w-full rounded-xl border-2 border-slate-300 bg-white py-3 pl-9 pr-4 text-xl font-extrabold text-slate-900 placeholder:font-normal placeholder:text-slate-400 focus:border-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-600/20">
                            </div>

                            <!-- Botones rápidos para sumar montos -->
                            <div class="mt-2.5 flex flex-wrap gap-2">
                                <button type="button" @click="addQuickAmount(200)"
                                        class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-1.5 text-xs font-bold text-slate-800 hover:bg-slate-100 focus:outline-none focus:ring-4 focus:ring-blue-600">
                                    + $200
                                </button>
                                <button type="button" @click="addQuickAmount(500)"
                                        class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-1.5 text-xs font-bold text-slate-800 hover:bg-slate-100 focus:outline-none focus:ring-4 focus:ring-blue-600">
                                    + $500
                                </button>
                                <button type="button" @click="addQuickAmount(1000)"
                                        class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-1.5 text-xs font-bold text-slate-800 hover:bg-slate-100 focus:outline-none focus:ring-4 focus:ring-blue-600">
                                    + $1,000
                                </button>
                                <button type="button" @click="form.amount = 0"
                                        class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-blue-600">
                                    Limpiar monto
                                </button>
                            </div>
                        </div>

                        <!-- 6. CONCEPTO DE PAGO -->
                        <div :class="isHighlighted('concept-field') ? 'relative z-40 rounded-2xl bg-white p-3 ring-4 ring-amber-400' : ''"
                             class="transition-all">
                            <label for="concepto-pago" class="block text-sm font-bold text-slate-900">
                                Concepto de pago
                            </label>
                            <input
                                id="concepto-pago"
                                type="text"
                                maxlength="40"
                                x-model="form.concept"
                                placeholder="Ejemplo: Pago de renta, Comida, Ahorro"
                                class="mt-1.5 block w-full rounded-xl border-2 border-slate-300 bg-white px-4 py-3 text-base font-semibold text-slate-900 placeholder:font-normal placeholder:text-slate-400 focus:border-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-600/20">
                            <p class="mt-1 text-xs text-slate-500">
                                Este texto aparece en tu estado de cuenta y en el del destinatario para identificar el motivo del envío.
                            </p>
                        </div>

                        <!-- Mensaje de error si falta algún dato o no alcanza el saldo -->
                        <div x-show="errorMessage"
                             style="display: none;"
                             role="alert"
                             class="rounded-xl border-2 border-red-300 bg-red-50 p-4 text-sm font-bold text-red-900"
                             x-text="errorMessage">
                        </div>

                        <!-- BOTÓN PARA ENVIAR LA TRANSFERENCIA -->
                        <div class="pt-2">
                            <button
                                type="submit"
                                :class="isHighlighted('btn-submit') ? 'relative z-40 ring-4 ring-amber-400' : ''"
                                class="flex w-full items-center justify-center rounded-xl bg-blue-700 px-6 py-4 text-lg font-bold text-white shadow-md hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-600">
                                <span>Confirmar transferencia</span>
                            </button>
                        </div>

                    </form>

                    <!-- Nota educativa -->
                    <p class="mt-6 rounded-xl border border-slate-200 bg-slate-50 p-3.5 text-xs leading-relaxed text-slate-600">
                        <strong>Nota importante:</strong> FinanFlow es un simulador educativo y no realiza envíos de dinero real. Los saldos, tiempos de acreditación y comisiones pueden variar según cada banco real.
                    </p>

                </section>

                <!-- COLUMNA DERECHA (5 COLUMNAS): COMPROBANTE DIGITAL Y ENVÍOS RECIENTES -->
                <aside aria-label="Comprobante e historial de transferencias" class="space-y-6 lg:col-span-5">

                    <!-- COMPROBANTE DIGITAL DE LA ÚLTIMA TRANSFERENCIA -->
                    <section aria-labelledby="titulo-comprobante"
                             :class="isHighlighted('receipt-panel') ? 'relative z-40 ring-4 ring-amber-400' : ''"
                             class="rounded-3xl border border-slate-200 bg-white p-6 shadow-md">

                        <div class="flex items-center justify-between gap-2">
                            <h2 id="titulo-comprobante" class="text-lg font-extrabold text-slate-900">
                                Comprobante SPEI
                            </h2>
                            <span class="rounded-md bg-blue-50 px-2.5 py-1 text-xs font-bold text-blue-900">
                                Comisión $0 MXN
                            </span>
                        </div>

                        <!-- Cuando todavía no se envía ninguna transferencia en esta sesión -->
                        <div x-show="!lastReceipt"
                             class="mt-4 rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center">
                            <p class="text-sm font-bold text-slate-700">Aún no has realizado un envío</p>
                            <p class="mt-1 text-xs leading-relaxed text-slate-500">
                                Llena los datos de la izquierda y confirma tu transferencia para generar tu comprobante digital con clave de rastreo.
                            </p>
                        </div>

                        <!-- Comprobante generado tras confirmar una transferencia -->
                        <div x-show="lastReceipt"
                             style="display: none;"
                             class="mt-4 rounded-2xl border-2 border-emerald-600 bg-emerald-50/60 p-5">

                            <div class="border-b border-emerald-200 pb-3 text-center">
                                <span class="inline-block rounded-full bg-emerald-700 px-3 py-1 text-xs font-bold text-white">
                                    Transferencia exitosa
                                </span>
                                <p class="mt-2 text-3xl font-extrabold text-slate-900" x-text="lastReceipt ? formatMoney(lastReceipt.amount) : ''"></p>
                                <p class="mt-0.5 text-xs font-semibold text-slate-600" x-text="lastReceipt ? lastReceipt.date : ''"></p>
                            </div>

                            <dl class="mt-4 space-y-2.5 text-xs">
                                <div class="flex justify-between gap-2">
                                    <dt class="font-semibold text-slate-500">Destinatario</dt>
                                    <dd class="font-bold text-slate-900 text-right" x-text="lastReceipt ? lastReceipt.recipientName : ''"></dd>
                                </div>
                                <div class="flex justify-between gap-2">
                                    <dt class="font-semibold text-slate-500">Banco destino</dt>
                                    <dd class="font-bold text-slate-900 text-right" x-text="lastReceipt ? lastReceipt.bank : ''"></dd>
                                </div>
                                <div class="flex justify-between gap-2">
                                    <dt class="font-semibold text-slate-500">Cuenta destino</dt>
                                    <dd class="font-mono font-bold text-slate-900 text-right" x-text="lastReceipt ? '•••• ' + lastReceipt.account.slice(-4) : ''"></dd>
                                </div>
                                <div class="flex justify-between gap-2">
                                    <dt class="font-semibold text-slate-500">Concepto</dt>
                                    <dd class="font-bold text-slate-900 text-right" x-text="lastReceipt ? lastReceipt.concept : ''"></dd>
                                </div>
                                <div class="flex justify-between gap-2 border-t border-emerald-200 pt-2.5">
                                    <dt class="font-semibold text-slate-500">Clave de rastreo</dt>
                                    <dd class="font-mono font-bold text-emerald-900 text-right" x-text="lastReceipt ? lastReceipt.trackingKey : ''"></dd>
                                </div>
                            </dl>

                        </div>

                    </section>

                    <!-- HISTORIAL DE TRANSFERENCIAS EN ESTA SESIÓN -->
                    <section aria-labelledby="titulo-historial-envios" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-md">
                        <h2 id="titulo-historial-envios" class="text-lg font-extrabold text-slate-900">
                            Transferencias recientes
                        </h2>
                        <p class="mt-1 text-xs text-slate-600">
                            Envíos realizados desde tu cuenta efectiva digital.
                        </p>

                        <ul class="mt-4 divide-y divide-slate-200 rounded-2xl border border-slate-200 bg-slate-50/60 px-4">
                            <template x-for="item in history" :key="item.id">
                                <li class="flex items-center justify-between gap-3 py-3">
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-bold text-slate-900" x-text="item.recipientName"></p>
                                        <p class="truncate text-xs text-slate-500" x-text="item.bank + ' • ' + item.concept"></p>
                                    </div>
                                    <p class="shrink-0 text-sm font-extrabold text-slate-900" x-text="'-' + formatMoney(item.amount)"></p>
                                </li>
                            </template>
                        </ul>
                    </section>

                </aside>

            </div>
        </div>
    </main>

    <!-- PIE DE PÁGINA -->
    <footer class="border-t border-slate-200 bg-white py-6">
        <div class="mx-auto max-w-7xl px-4 text-center sm:px-6 lg:px-8">
            <p class="text-sm font-medium text-slate-600">
                Banco FinanFlow — Simulador educativo de transferencias electrónicas.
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
                x-text="stepIndex === steps.length - 1 ? 'Finalizar guía' : 'Siguiente paso'">
            </button>
        </div>
    </div>

</div>

<script>
function bancaTransferencia() {
    return {
        // Saldo disponible simulado
        balance: 12500,
        errorMessage: '',
        lastReceipt: null,

        // Estado de la guía
        tourActive: false,
        stepIndex: 0,

        // Datos del formulario
        form: {
            account: '',
            bank: '',
            recipientName: '',
            amount: '',
            concept: ''
        },

        // Contactos rápidos para probar sin teclear todo
        contacts: [
            {
                id: 1,
                name: 'Mamá',
                bank: 'BBVA México',
                account: '012180004591827364'
            },
            {
                id: 2,
                name: 'Renta departamento',
                bank: 'Santander',
                account: '014180009988776655'
            },
            {
                id: 3,
                name: 'Carlos Ramírez',
                bank: 'Nu México',
                account: '638180000123456789'
            }
        ],

        // Historial inicial de ejemplo
        history: [
            {
                id: 1,
                recipientName: 'Laura Méndez',
                bank: 'Banamex',
                concept: 'Cooperación regalo',
                amount: 450
            },
            {
                id: 2,
                recipientName: 'Renta departamento',
                bank: 'Santander',
                concept: 'Mensualidad mayo',
                amount: 4200
            }
        ],

        // Guía de 8 pasos explicando cada parte de una transferencia SPEI
        steps: [
            {
                target: 'origin-account',
                title: '1. Cuenta de origen y saldo disponible',
                description: 'Aquí ves de qué cuenta saldrá el dinero y cuánto saldo tienes disponible. Solo puedes transferir hasta el monto que tienes en tu cuenta.',
                tip: 'En Banco FinanFlow las transferencias no cobran comisión, pero en bancos reales verifica siempre si existe algún costo.'
            },
            {
                target: 'quick-contacts',
                title: '2. Contactos frecuentes',
                description: 'Si transfieres seguido a las mismas personas o servicios, puedes guardarlos como contactos frecuentes para llenar sus datos con un solo clic y evitar errores de dedo.',
                tip: 'Prueba tocar alguno de estos contactos para ver cómo se completan los campos automáticamente.'
            },
            {
                target: 'destination-account',
                title: '3. CLABE interbancaria o número de tarjeta',
                description: 'La CLABE tiene 18 dígitos y es la forma más segura de transferir entre distintos bancos. También puedes usar los 16 dígitos de la tarjeta de débito del destinatario.',
                tip: 'Verifica dos veces cada dígito antes de enviar, ya que una transferencia enviada a una cuenta equivocada es difícil de cancelar.'
            },
            {
                target: 'recipient-info',
                title: '4. Banco destino y nombre del destinatario',
                description: 'Debes seleccionar el banco al que pertenece la cuenta y escribir el nombre de la persona o empresa que recibirá el dinero.',
                tip: 'En el sistema SPEI real, después de transferir puedes descargar un comprobante oficial con el nombre del titular real.'
            },
            {
                target: 'amount-field',
                title: '5. Monto a transferir',
                description: 'Escribe la cantidad exacta en pesos que vas a enviar. Si intentas enviar más dinero de tu saldo disponible, el sistema detendrá la operación.',
                tip: 'Usa los botones rápidos (+$200, +$500, +$1,000) si quieres practicar con cantidades cerradas.'
            },
            {
                target: 'concept-field',
                title: '6. Concepto de pago',
                description: 'Es una nota breve que explica el motivo de la transferencia (por ejemplo: "Pago de luz" o "Comida"). Sirve como referencia tanto para ti como para quien recibe.',
                tip: 'Usa siempre conceptos claros y reales; evita palabras de broma porque los bancos y autoridades fiscales revisan estas descripciones.'
            },
            {
                target: 'btn-submit',
                title: '7. Confirmar transferencia',
                description: 'Al presionar este botón, el dinero se descuenta al instante de tu saldo disponible y se envía a la cuenta destino.',
                tip: 'En un banco real, este paso suele pedir tu contraseña, huella digital o token móvil para autorizar.'
            },
            {
                target: 'receipt-panel',
                title: '8. Comprobante SPEI y clave de rastreo',
                description: 'Cada transferencia exitosa genera un comprobante con una clave de rastreo única. Ese código sirve para demostrar ante cualquier banco o comercio que ya realizaste el pago.',
                tip: 'Guarda o comparte este comprobante cada vez que pagues un servicio o compra por transferencia.'
            }
        ],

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

        // Rellena los campos al tocar un contacto frecuente
        selectContact(contact) {
            this.form.account = contact.account;
            this.form.bank = contact.bank;
            this.form.recipientName = contact.name;
            this.errorMessage = '';
        },

        // Suma cantidades rápidas al monto
        addQuickAmount(extra) {
            const current = Number(this.form.amount) || 0;
            this.form.amount = current + extra;
            this.errorMessage = '';
        },

        // Valida y ejecuta la transferencia simulada
        submitTransfer() {
            this.errorMessage = '';

            if (this.form.account.length !== 16 && this.form.account.length !== 18) {
                this.errorMessage = 'Ingresa una CLABE válida de 18 dígitos o un número de tarjeta de 16 dígitos.';
                return;
            }

            if (!this.form.bank) {
                this.errorMessage = 'Selecciona el banco destino antes de continuar.';
                return;
            }

            if (!this.form.recipientName.trim()) {
                this.errorMessage = 'Escribe el nombre completo del destinatario.';
                return;
            }

            const amount = Number(this.form.amount);
            if (!amount || amount <= 0) {
                this.errorMessage = 'Ingresa un monto mayor a $0 MXN para transferir.';
                return;
            }

            if (amount > this.balance) {
                this.errorMessage = 'Saldo insuficiente en tu cuenta efectiva digital para realizar esta transferencia.';
                return;
            }

            const finalConcept = this.form.concept.trim() || 'Transferencia SPEI';

            // Descuenta el dinero del saldo
            this.balance -= amount;

            // Genera clave de rastreo simulada
            const randomTracking = 'FF' + Math.floor(1000000000 + Math.random() * 9000000000);

            // Guarda el comprobante para mostrarlo a la derecha
            this.lastReceipt = {
                amount: amount,
                recipientName: this.form.recipientName.trim(),
                bank: this.form.bank,
                account: this.form.account,
                concept: finalConcept,
                trackingKey: randomTracking,
                date: 'Hoy • Acreditada al instante'
            };

            // Lo agrega al historial de transferencias recientes
            this.history.unshift({
                id: Date.now(),
                recipientName: this.form.recipientName.trim(),
                bank: this.form.bank,
                concept: finalConcept,
                amount: amount
            });

            // Limpia el monto y concepto para la siguiente operación
            this.form.amount = '';
            this.form.concept = '';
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
