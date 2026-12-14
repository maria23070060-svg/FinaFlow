<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apartados y ahorros - FinanFlow</title>
    <!-- Jalamos Tailwind para darle el estilo de banca real sin escribir CSS eterno -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Jalamos Alpine.js para crear apartados, mover dinero y correr la guía paso a paso -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-100 text-slate-900 antialiased selection:bg-indigo-700 selection:text-white">

<!-- Contenedor general: la guía arranca apagada hasta que el usuario le dé clic a "Iniciar guía" -->
<div x-data="bancaApartados()"
     @keydown.window.escape="if (tourActive) closeTour()"
     class="min-h-screen flex flex-col">

    <!-- Atajo invisible para la gente que navega con la tecla Tab: brinca directo al contenido -->
    <a href="#contenido-principal"
       class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:rounded-xl focus:bg-indigo-800 focus:px-4 focus:py-3 focus:text-base focus:font-bold focus:text-white focus:shadow-lg">
        Saltar al contenido principal
    </a>

    <!-- BARRA DE ARRIBA -->
    <header class="sticky top-0 z-30 border-b border-slate-200 bg-white shadow-sm">
        <nav class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8" aria-label="Navegación de apartados">
            <div class="flex min-h-[4.5rem] flex-wrap items-center justify-between gap-3 py-3">

                <!-- Logo y nombre del banco -->
                <a href="{{ Route::has('debito') ? route('debito') : url('/debito') }}"
                   class="inline-flex items-center gap-2.5 rounded-xl p-1 focus:outline-none focus:ring-4 focus:ring-indigo-600">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-700 text-xl font-extrabold text-white" aria-hidden="true">
                        FF
                    </span>
                    <div>
                        <span class="block text-xl font-extrabold leading-none tracking-tight text-slate-900">
                            Banco Finan<span class="text-blue-700">Flow</span>
                        </span>
                        <span class="mt-0.5 block text-xs font-semibold text-slate-500">
                            Apartados de ahorro
                        </span>
                    </div>
                </a>

                <!-- Botón para iniciar la guía y enlace para volver a la tarjeta -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <button
                        type="button"
                        @click="startTour()"
                        class="inline-flex items-center justify-center rounded-xl bg-indigo-700 px-4 py-2 text-sm font-bold text-white shadow-sm hover:bg-indigo-800 focus:outline-none focus:ring-4 focus:ring-indigo-600 sm:text-base">
                        <span>Iniciar guía</span>
                    </button>

                    <a href="{{ Route::has('debito') ? route('debito') : url('/debito') }}"
                       class="inline-flex items-center justify-center rounded-xl border-2 border-slate-300 bg-slate-100 px-3.5 py-2 text-sm font-bold text-slate-900 hover:bg-slate-200 focus:outline-none focus:ring-4 focus:ring-indigo-600 sm:text-base">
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
                <p class="text-sm font-bold text-indigo-800">
                    Banco FinanFlow • Organización de dinero propio
                </p>
                <h1 class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">
                    Mis apartados de ahorro
                </h1>
                <p class="mt-1 text-base text-slate-600">
                    Separa dinero de tu cuenta principal para tus metas o pagos fijos y evita gastarlo por accidente con tu tarjeta.
                </p>
            </div>

            <!-- TARJETAS DE RESUMEN SUPERIOR: SALDO DISPONIBLE VS. TOTAL APARTADO -->
            <div :class="isHighlighted('balances-summary') ? 'relative z-40 rounded-3xl ring-4 ring-amber-400' : ''"
                 class="grid grid-cols-1 gap-4 sm:grid-cols-2 transition-all">

                <!-- Saldo disponible en tarjeta -->
                <div class="rounded-3xl border border-emerald-200 bg-white p-6 shadow-sm">
                    <span class="inline-block rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-900">
                        Cuenta efectiva digital
                    </span>
                    <p class="mt-3 text-sm font-bold text-slate-600">Saldo disponible en tarjeta</p>
                    <p class="mt-1 text-3xl font-extrabold tracking-tight text-emerald-700 sm:text-4xl" x-text="formatMoney(availableBalance)"></p>
                    <p class="mt-1 text-xs text-slate-500">Dinero libre que puedes gastar hoy</p>
                </div>

                <!-- Total guardado en apartados -->
                <div class="rounded-3xl border border-indigo-200 bg-white p-6 shadow-sm">
                    <span class="inline-block rounded-full bg-indigo-50 px-3 py-1 text-xs font-bold text-indigo-900">
                        Protegido de cargos con tarjeta
                    </span>
                    <p class="mt-3 text-sm font-bold text-slate-600">Total guardado en apartados</p>
                    <p class="mt-1 text-3xl font-extrabold tracking-tight text-indigo-700 sm:text-4xl" x-text="formatMoney(totalSaved)"></p>
                    <p class="mt-1 text-xs text-slate-500">Puedes regresarlo a tu tarjeta cuando quieras sin comisión</p>
                </div>

            </div>

            <!-- Aviso dinámico cuando metes, sacas o creas un apartado -->
            <div x-show="feedbackMessage"
                 style="display: none;"
                 role="status"
                 class="mt-6 rounded-2xl border-2 border-indigo-700 bg-indigo-50 px-5 py-3.5 text-sm font-bold text-indigo-950"
                 x-text="feedbackMessage">
            </div>

            <!-- CUADRÍCULA PRINCIPAL: LISTA DE APARTADOS (IZQUIERDA) + CREAR NUEVO APARTADO (DERECHA) -->
            <div class="mt-8 grid grid-cols-1 items-start gap-8 lg:grid-cols-12">

                <!-- COLUMNA IZQUIERDA (7 COLUMNAS): APARTADOS ACTIVOS -->
                <section aria-labelledby="titulo-lista-apartados"
                         :class="isHighlighted('pockets-list') ? 'relative z-40 rounded-3xl ring-4 ring-amber-400' : ''"
                         class="space-y-5 lg:col-span-7">

                    <div class="flex items-center justify-between">
                        <h2 id="titulo-lista-apartados" class="text-xl font-extrabold text-slate-900">
                            Apartados activos (<span x-text="pockets.length"></span>)
                        </h2>
                        <span class="text-xs font-semibold text-slate-500">Disponibilidad inmediata</span>
                    </div>

                    <!-- Mensaje cuando no hay ningún apartado creado -->
                    <div x-show="pockets.length === 0"
                         style="display: none;"
                         class="rounded-3xl border-2 border-dashed border-slate-300 bg-white p-8 text-center">
                        <p class="text-base font-extrabold text-slate-800">Aún no tienes apartados creados</p>
                        <p class="mt-1 text-sm text-slate-600">
                            Usa el formulario de la derecha para crear tu primer apartado de ahorro.
                        </p>
                    </div>

                    <!-- Tarjetas de cada apartado -->
                    <template x-for="(pocket, index) in pockets" :key="pocket.id">
                        <article :class="index === 0 && isHighlighted('pocket-actions') ? 'relative z-40 ring-4 ring-amber-400' : ''"
                                 class="rounded-3xl border border-slate-200 bg-white p-6 shadow-md transition-all">

                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <span class="inline-block rounded-md bg-indigo-50 px-2.5 py-0.5 text-xs font-bold text-indigo-900"
                                          x-text="pocket.category"></span>
                                    <h3 class="mt-1.5 text-xl font-extrabold text-slate-900" x-text="pocket.name"></h3>
                                </div>

                                <div class="text-right">
                                    <p class="text-xs font-semibold text-slate-500">Saldo apartado</p>
                                    <p class="text-2xl font-extrabold text-indigo-700" x-text="formatMoney(pocket.saved)"></p>
                                </div>
                            </div>

                            <!-- Barra de progreso hacia la meta -->
                            <div class="mt-4">
                                <div class="flex items-center justify-between text-xs font-bold text-slate-600">
                                    <span>Progreso de meta</span>
                                    <span>
                                        <span x-text="getProgress(pocket) + '%'"></span>
                                        de <span x-text="formatMoney(pocket.goal)"></span>
                                    </span>
                                </div>
                                <div class="mt-1.5 h-3 w-full overflow-hidden rounded-full bg-slate-100" role="progressbar" :aria-valuenow="getProgress(pocket)" aria-valuemin="0" aria-valuemax="100">
                                    <div class="h-full rounded-full bg-indigo-600 transition-all duration-300"
                                         :style="'width: ' + getProgress(pocket) + '%'"></div>
                                </div>
                            </div>

                            <!-- Botones para meter o sacar dinero de este apartado -->
                            <div class="mt-5 grid grid-cols-1 gap-2.5 border-t border-slate-100 pt-4 sm:grid-cols-3">
                                <button
                                    type="button"
                                    @click="depositToPocket(pocket.id, 500)"
                                    :disabled="availableBalance < 500"
                                    class="rounded-xl bg-indigo-700 px-3.5 py-2.5 text-sm font-bold text-white hover:bg-indigo-800 disabled:cursor-not-allowed disabled:bg-slate-300 focus:outline-none focus:ring-4 focus:ring-indigo-600">
                                    Meter $500
                                </button>

                                <button
                                    type="button"
                                    @click="withdrawFromPocket(pocket.id, 500)"
                                    :disabled="pocket.saved < 500"
                                    class="rounded-xl border-2 border-slate-300 bg-white px-3.5 py-2.5 text-sm font-bold text-slate-900 hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-40 focus:outline-none focus:ring-4 focus:ring-indigo-600">
                                    Sacar $500
                                </button>

                                <button
                                    type="button"
                                    @click="deletePocket(pocket.id)"
                                    class="rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm font-semibold text-slate-700 hover:border-red-300 hover:bg-red-50 hover:text-red-800 focus:outline-none focus:ring-4 focus:ring-red-600">
                                    Liberar y eliminar
                                </button>
                            </div>

                        </article>
                    </template>

                </section>

                <!-- COLUMNA DERECHA (5 COLUMNAS): FORMULARIO PARA CREAR NUEVO APARTADO -->
                <aside aria-label="Crear nuevo apartado" class="space-y-6 lg:col-span-5">

                    <section aria-labelledby="titulo-nuevo-apartado"
                             :class="isHighlighted('create-pocket') ? 'relative z-40 ring-4 ring-amber-400' : ''"
                             class="rounded-3xl border border-slate-200 bg-white p-6 shadow-md">

                        <h2 id="titulo-nuevo-apartado" class="text-lg font-extrabold text-slate-900">
                            Crear un nuevo apartado
                        </h2>
                        <p class="mt-1 text-xs text-slate-600">
                            Elige una idea rápida o escribe el nombre de tu propia meta.
                        </p>

                        <!-- Ideas rápidas de apartados -->
                        <div class="mt-4">
                            <p class="text-xs font-bold text-slate-700">Ideas populares:</p>
                            <div class="mt-2 flex flex-wrap gap-2">
                                <button type="button" @click="applyPreset('Fondo de emergencia', 'Seguridad', 5000)"
                                        class="rounded-lg border border-slate-300 bg-slate-50 px-2.5 py-1.5 text-xs font-bold text-slate-800 hover:border-indigo-600 hover:bg-indigo-50 focus:outline-none focus:ring-4 focus:ring-indigo-600">
                                    Fondo de emergencia
                                </button>
                                <button type="button" @click="applyPreset('Renta y servicios', 'Gastos fijos', 4500)"
                                        class="rounded-lg border border-slate-300 bg-slate-50 px-2.5 py-1.5 text-xs font-bold text-slate-800 hover:border-indigo-600 hover:bg-indigo-50 focus:outline-none focus:ring-4 focus:ring-indigo-600">
                                    Renta y servicios
                                </button>
                                <button type="button" @click="applyPreset('Viaje o vacaciones', 'Meta personal', 6000)"
                                        class="rounded-lg border border-slate-300 bg-slate-50 px-2.5 py-1.5 text-xs font-bold text-slate-800 hover:border-indigo-600 hover:bg-indigo-50 focus:outline-none focus:ring-4 focus:ring-indigo-600">
                                    Viaje o vacaciones
                                </button>
                            </div>
                        </div>

                        <!-- Formulario de creación -->
                        <form @submit.prevent="createPocket()" class="mt-5 space-y-4">

                            <div>
                                <label for="nombre-apartado" class="block text-sm font-bold text-slate-900">
                                    Nombre del apartado
                                </label>
                                <input
                                    id="nombre-apartado"
                                    type="text"
                                    maxlength="35"
                                    x-model="newPocket.name"
                                    placeholder="Ejemplo: Ahorro para laptop"
                                    class="mt-1.5 block w-full rounded-xl border-2 border-slate-300 bg-white px-4 py-2.5 text-base font-semibold text-slate-900 placeholder:font-normal placeholder:text-slate-400 focus:border-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-600/20">
                            </div>

                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div>
                                    <label for="meta-apartado" class="block text-sm font-bold text-slate-900">
                                        Meta a juntar (MXN)
                                    </label>
                                    <input
                                        id="meta-apartado"
                                        type="number"
                                        min="100"
                                        step="100"
                                        x-model.number="newPocket.goal"
                                        placeholder="3000"
                                        class="mt-1.5 block w-full rounded-xl border-2 border-slate-300 bg-white px-3.5 py-2.5 text-base font-bold text-slate-900 focus:border-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-600/20">
                                </div>

                                <div>
                                    <label for="aporte-inicial" class="block text-sm font-bold text-slate-900">
                                        Aporte inicial (MXN)
                                    </label>
                                    <input
                                        id="aporte-inicial"
                                        type="number"
                                        min="0"
                                        step="50"
                                        x-model.number="newPocket.initialDeposit"
                                        placeholder="500"
                                        class="mt-1.5 block w-full rounded-xl border-2 border-slate-300 bg-white px-3.5 py-2.5 text-base font-bold text-slate-900 focus:border-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-600/20">
                                </div>
                            </div>

                            <!-- Error de validación -->
                            <div x-show="formError"
                                 style="display: none;"
                                 role="alert"
                                 class="rounded-xl border border-red-300 bg-red-50 p-3 text-xs font-bold text-red-900"
                                 x-text="formError">
                            </div>

                            <button
                                type="submit"
                                class="flex w-full items-center justify-center rounded-xl bg-indigo-700 px-5 py-3.5 text-base font-bold text-white shadow-sm hover:bg-indigo-800 focus:outline-none focus:ring-4 focus:ring-indigo-600">
                                <span>Crear apartado</span>
                            </button>

                        </form>

                    </section>

                    <!-- Nota educativa sobre apartados -->
                    <section aria-label="Información sobre apartados" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h3 class="text-sm font-extrabold text-slate-900">
                            ¿Por qué usar apartados en lugar de dejar todo junto?
                        </h3>
                        <p class="mt-2 text-xs leading-relaxed text-slate-600">
                            Cuando separas tu dinero en apartados, ese saldo deja de aparecer como disponible para compras con tarjeta o retiros. Así evitas gastar dinero que ya tenías destinado para la renta, servicios o emergencias.
                        </p>
                        <p class="mt-3 border-t border-slate-100 pt-3 text-xs leading-relaxed text-slate-500">
                            <strong>Nota importante:</strong> FinanFlow es una plataforma educativa y no es un banco real. Los rendimientos, límites de apartados y condiciones pueden variar en instituciones bancarias reales.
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
                Banco FinanFlow — Simulador educativo de organización y ahorro personal.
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
         class="fixed bottom-4 left-4 right-4 z-50 mx-auto max-w-lg rounded-2xl border-2 border-indigo-700 bg-white p-6 shadow-2xl sm:bottom-6 sm:left-auto sm:right-6"
         role="dialog"
         aria-modal="true"
         aria-labelledby="tour-title">

        <div class="flex items-center justify-between gap-2">
            <span class="rounded-full bg-indigo-100 px-3 py-1 text-xs font-extrabold text-indigo-900"
                  x-text="'Paso ' + (stepIndex + 1) + ' de ' + steps.length"></span>
            <button
                type="button"
                @click="closeTour()"
                class="rounded-lg px-2.5 py-1 text-sm font-bold text-slate-700 underline hover:bg-slate-100 focus:outline-none focus:ring-4 focus:ring-indigo-600">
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
                class="rounded-xl border-2 border-slate-300 bg-white px-4 py-2 text-sm font-bold text-slate-900 hover:bg-slate-100 disabled:opacity-40 focus:outline-none focus:ring-4 focus:ring-indigo-600">
                Anterior
            </button>

            <button
                type="button"
                @click="nextStep()"
                class="rounded-xl bg-indigo-700 px-5 py-2 text-sm font-bold text-white hover:bg-indigo-800 focus:outline-none focus:ring-4 focus:ring-indigo-600"
                x-text="stepIndex === steps.length - 1 ? 'Finalizar guía' : 'Siguiente paso'">
            </button>
        </div>
    </div>

</div>

<script>
function bancaApartados() {
    return {
        // Saldo disponible en la cuenta principal
        availableBalance: 10000,
        feedbackMessage: '',
        formError: '',

        // Estado de la guía
        tourActive: false,
        stepIndex: 0,

        // Formulario para crear un nuevo apartado
        newPocket: {
            name: '',
            category: 'Meta personal',
            goal: 3000,
            initialDeposit: 500
        },

        // Apartados precargados para que el usuario vea cómo lucen desde el inicio
        pockets: [
            {
                id: 1,
                name: 'Fondo de emergencia',
                category: 'Seguridad',
                saved: 1500,
                goal: 5000
            },
            {
                id: 2,
                name: 'Pago de servicios del mes',
                category: 'Gastos fijos',
                saved: 1000,
                goal: 2000
            }
        ],

        // Guía de 5 pasos explicando cómo funcionan los apartados bancarios
        steps: [
            {
                target: 'balances-summary',
                title: '1. Saldo disponible frente a total apartado',
                description: 'Aquí ves la separación de tu dinero: a la izquierda está lo que puedes gastar hoy con tu tarjeta, y a la derecha el total que tienes protegido en apartados.',
                tip: 'Aunque el dinero esté en un apartado, sigue siendo 100% tuyo y está en tu misma cuenta bancaria.'
            },
            {
                target: 'pockets-list',
                title: '2. Tus apartados activos y metas',
                description: 'Cada tarjeta muestra cuánto llevas juntado, cuál es tu meta final y una barra visual con tu porcentaje de avance.',
                tip: 'Dividir tus ahorros por objetivo (emergencias, renta, vacaciones) hace mucho más fácil cumplirlos.'
            },
            {
                target: 'pocket-actions',
                title: '3. Meter, sacar o liberar dinero',
                description: 'Puedes abonar $500 desde tu tarjeta hacia el apartado o sacar $500 de regreso cuando necesites usar ese dinero. Si eliminas un apartado, todo su saldo vuelve intacto a tu cuenta.',
                tip: 'A diferencia de una inversión a plazo fijo, los apartados no congelan tu dinero ni cobran penalización por retirarlo.'
            },
            {
                target: 'create-pocket',
                title: '4. Crear un nuevo apartado',
                description: 'Puedes crear tantos apartados como necesites para organizar tus pagos fijos o tus metas personales, eligiendo desde cuánto quieres empezar a guardar.',
                tip: 'Un buen hábito financiero es apartar el dinero de tus gastos fijos apenas recibes tu sueldo o ingreso.'
            }
        ],

        // ====== INICIO PARTE ASISTIDA CON IA (Cálculo de totales, porcentaje de meta y movimientos entre apartados) ======
        // Suma automáticamente todo el dinero guardado en los apartados
        get totalSaved() {
            return this.pockets.reduce((sum, item) => sum + item.saved, 0);
        },

        // Calcula el porcentaje de progreso hacia la meta (topado a 100%)
        getProgress(pocket) {
            if (!pocket.goal || pocket.goal <= 0) return 100;
            const pct = Math.round((pocket.saved / pocket.goal) * 100);
            return Math.min(pct, 100);
        },

        // Mete dinero desde el saldo disponible hacia un apartado
        depositToPocket(id, amount) {
            if (this.availableBalance < amount) {
                this.feedbackMessage = 'No tienes saldo suficiente en tu tarjeta para meter esa cantidad.';
                return;
            }
            const pocket = this.pockets.find(p => p.id === id);
            if (!pocket) return;

            this.availableBalance -= amount;
            pocket.saved += amount;
            this.feedbackMessage = `Guardaste ${this.formatMoney(amount)} en "${pocket.name}". Tu saldo disponible en tarjeta ahora es ${this.formatMoney(this.availableBalance)}.`;
        },

        // Saca dinero de un apartado y lo regresa a la tarjeta
        withdrawFromPocket(id, amount) {
            const pocket = this.pockets.find(p => p.id === id);
            if (!pocket || pocket.saved < amount) return;

            pocket.saved -= amount;
            this.availableBalance += amount;
            this.feedbackMessage = `Regresaste ${this.formatMoney(amount)} de "${pocket.name}" a tu tarjeta. Ya puedes usarlos.`;
        },

        // Elimina el apartado y devuelve todo su dinero a la cuenta principal
        deletePocket(id) {
            const index = this.pockets.findIndex(p => p.id === id);
            if (index === -1) return;

            const pocket = this.pockets[index];
            this.availableBalance += pocket.saved;
            this.pockets.splice(index, 1);
            this.feedbackMessage = `Se eliminó el apartado "${pocket.name}" y se devolvieron ${this.formatMoney(pocket.saved)} a tu saldo disponible.`;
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

        // Llena el formulario con una sugerencia rápida
        applyPreset(name, category, goal) {
            this.newPocket.name = name;
            this.newPocket.category = category;
            this.newPocket.goal = goal;
            this.formError = '';
        },

        // Crea un nuevo apartado validando el saldo disponible
        createPocket() {
            this.formError = '';

            if (!this.newPocket.name.trim()) {
                this.formError = 'Escribe un nombre para identificar tu apartado.';
                return;
            }

            const goal = Number(this.newPocket.goal) || 1000;
            const initial = Number(this.newPocket.initialDeposit) || 0;

            if (initial < 0) {
                this.formError = 'El aporte inicial no puede ser negativo.';
                return;
            }

            if (initial > this.availableBalance) {
                this.formError = 'No tienes saldo disponible suficiente para ese aporte inicial.';
                return;
            }

            this.availableBalance -= initial;
            this.pockets.unshift({
                id: Date.now(),
                name: this.newPocket.name.trim(),
                category: this.newPocket.category,
                saved: initial,
                goal: goal
            });

            this.feedbackMessage = `Apartado "${this.newPocket.name.trim()}" creado con ${this.formatMoney(initial)} guardados.`;

            // Resetea el formulario
            this.newPocket = {
                name: '',
                category: 'Meta personal',
                goal: 3000,
                initialDeposit: 500
            };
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
