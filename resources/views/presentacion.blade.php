<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FinanFlow - Educación financiera</title>
    <!-- Aquí jalamos Tailwind para darle estilos rápido sin peleamos con hojas CSS gigantes -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Y aquí jalamos Alpine.js para que abran y cierren los menús sin escribir un chorizo de JavaScript -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body>

<!-- Caja principal de toda la página: aquí controlamos si el menú del cel o el desplegable están abiertos -->
<div x-data="{ mobileMenuOpen: false, aboutDropdownOpen: false }" class="min-h-screen bg-slate-50 text-slate-900 antialiased selection:bg-blue-700 selection:text-white">

    <!-- Este enlace está escondido hasta que alguien navega con la tecla Tab; sirve para brincar directo al contenido -->
    <a href="#contenido-principal"
       class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:rounded-lg focus:bg-blue-800 focus:px-4 focus:py-3 focus:text-base focus:font-bold focus:text-white focus:shadow-lg">
        Saltar al contenido principal
    </a>

    <!-- BARRA DE ARRIBA (se queda fija aunque bajes en la página) -->
    <header class="sticky top-0 z-40 border-b border-slate-200 bg-white shadow-sm">
        <nav class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8" aria-label="Navegación principal">
            <div class="flex min-h-[4.5rem] flex-wrap items-center justify-between gap-4 py-3">

                <!-- El logo y el nombre de la plataforma -->
                <div class="flex items-center">
                    <a href="{{ url('/') }}" class="flex items-center gap-2.5 rounded-lg p-1 focus:outline-none focus:ring-4 focus:ring-blue-600">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-700 text-white font-extrabold text-xl" aria-hidden="true">
                            FF
                        </span>
                        <span class="text-2xl font-extrabold tracking-tight text-slate-900">
                            Finan<span class="text-blue-700">Flow</span>
                        </span>
                    </a>
                </div>

                <!-- Botón del menú para celulares o pantallas con mucho zoom -->
                <div class="flex lg:hidden">
                    <button
                        type="button"
                        @click="mobileMenuOpen = !mobileMenuOpen"
                        :aria-expanded="mobileMenuOpen.toString()"
                        aria-controls="menu-navegacion-movil"
                        class="inline-flex items-center justify-center gap-2 rounded-lg border-2 border-slate-300 bg-white px-3.5 py-2.5 text-base font-bold text-slate-900 hover:bg-slate-100 focus:outline-none focus:ring-4 focus:ring-blue-600">
                        <span>Menú</span>
                        <!-- Las tres rayitas cuando el menú está cerrado -->
                        <svg x-show="!mobileMenuOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                        <!-- La X para cerrarlo cuando ya está abierto -->
                        <svg x-show="mobileMenuOpen" style="display: none;" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Menú normal para pantallas grandes (compu / laptop) -->
                <div class="hidden lg:flex lg:items-center lg:gap-6">
                    <a href="#simulador-credito"
                       class="rounded-lg px-3 py-2 text-base font-bold text-slate-800 hover:bg-blue-50 hover:text-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-600">
                        Tarjeta de crédito
                    </a>

                    <a href="#simulador-debito"
                       class="rounded-lg px-3 py-2 text-base font-bold text-slate-800 hover:bg-blue-50 hover:text-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-600">
                        Tarjeta de débito
                    </a>

                    <!-- Desplegable de "Acerca de nosotros" (si picas fuera de la cajita se cierra solo) -->
                    <div class="relative" @click.outside="aboutDropdownOpen = false">
                        <button
                            type="button"
                            @click="aboutDropdownOpen = !aboutDropdownOpen"
                            :aria-expanded="aboutDropdownOpen.toString()"
                            aria-haspopup="true"
                            class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-base font-bold text-slate-800 hover:bg-blue-50 hover:text-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-600">
                            <span>Acerca de nosotros</span>
                            <svg class="h-5 w-5 transition-transform duration-200" :class="aboutDropdownOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>

                        <!-- Opciones que salen al abrir el desplegable -->
                        <div x-show="aboutDropdownOpen"
                             style="display: none;"
                             class="absolute right-0 mt-2 w-72 origin-top-right rounded-xl border-2 border-slate-200 bg-white p-2 shadow-xl ring-1 ring-black/5">
                            <a href="#como-funciona" @click="aboutDropdownOpen = false" class="block rounded-lg px-4 py-3 text-base font-semibold text-slate-900 hover:bg-blue-50 hover:text-blue-800 focus:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-600">
                                ¿Cómo funciona FinanFlow?
                                <span class="block text-sm font-normal text-slate-600">Aprende paso a paso con simuladores</span>
                            </a>
                            <a href="#quienes-somos" @click="aboutDropdownOpen = false" class="block rounded-lg px-4 py-3 text-base font-semibold text-slate-900 hover:bg-blue-50 hover:text-blue-800 focus:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-600">
                                Quiénes somos
                                <span class="block text-sm font-normal text-slate-600">Nuestra misión de educación financiera</span>
                            </a>
                            <a href="#centro-ayuda" @click="aboutDropdownOpen = false" class="block rounded-lg px-4 py-3 text-base font-semibold text-slate-900 hover:bg-blue-50 hover:text-blue-800 focus:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-600">
                                Centro de ayuda
                                <span class="block text-sm font-normal text-slate-600">Preguntas frecuentes y soporte</span>
                            </a>
                        </div>
                    </div>

                    <!-- Una rayita para separar los enlaces de los botones de cuenta -->
                    <div class="h-6 w-px bg-slate-300" aria-hidden="true"></div>

                    <!-- Botones de entrar y registrarse -->
                    <div class="flex items-center gap-3">
                        <a href="{{ route('login') }}"
                           class="rounded-lg border-2 border-blue-700 bg-white px-4 py-2 text-base font-bold text-blue-800 hover:bg-blue-50 focus:outline-none focus:ring-4 focus:ring-blue-600">
                            Iniciar sesión
                        </a>
                        <a href="{{ route('register') }}"
                           class="rounded-lg bg-blue-700 px-4 py-2.5 text-base font-bold text-white shadow-sm hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-600">
                            Registrarse
                        </a>
                    </div>
                </div>
            </div>

            <!-- Menú desplegable cuando estás en celular o tablet -->
            <div x-show="mobileMenuOpen" style="display: none;" id="menu-navegacion-movil" class="border-t border-slate-200 pb-6 pt-4 lg:hidden">
                <div class="flex flex-col space-y-2">
                    <a href="#simulador-credito" @click="mobileMenuOpen = false"
                       class="rounded-lg px-3 py-3 text-lg font-bold text-slate-900 hover:bg-blue-50 hover:text-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-600">
                        Tarjeta de crédito
                    </a>
                    <a href="#simulador-debito" @click="mobileMenuOpen = false"
                       class="rounded-lg px-3 py-3 text-lg font-bold text-slate-900 hover:bg-blue-50 hover:text-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-600">
                        Tarjeta de débito
                    </a>

                    <!-- Acordeón de "Acerca de nosotros" en versión móvil -->
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-2">
                        <button
                            type="button"
                            @click="aboutDropdownOpen = !aboutDropdownOpen"
                            :aria-expanded="aboutDropdownOpen.toString()"
                            class="flex w-full items-center justify-between rounded-lg px-3 py-2.5 text-left text-lg font-bold text-slate-900 hover:bg-slate-200/70 focus:outline-none focus:ring-4 focus:ring-blue-600">
                            <span>Acerca de nosotros</span>
                            <svg class="h-5 w-5 transition-transform" :class="aboutDropdownOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>

                        <div x-show="aboutDropdownOpen" style="display: none;" class="mt-2 flex flex-col space-y-1 border-l-4 border-blue-700 pl-3">
                            <a href="#como-funciona" @click="mobileMenuOpen = false; aboutDropdownOpen = false" class="rounded-lg px-3 py-2.5 text-base font-semibold text-slate-800 hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-blue-600">
                                ¿Cómo funciona FinanFlow?
                            </a>
                            <a href="#quienes-somos" @click="mobileMenuOpen = false; aboutDropdownOpen = false" class="rounded-lg px-3 py-2.5 text-base font-semibold text-slate-800 hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-blue-600">
                                Quiénes somos
                            </a>
                            <a href="#centro-ayuda" @click="mobileMenuOpen = false; aboutDropdownOpen = false" class="rounded-lg px-3 py-2.5 text-base font-semibold text-slate-800 hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-blue-600">
                                Centro de ayuda
                            </a>
                        </div>
                    </div>

                    <!-- Botones de entrar y registrarse en versión móvil -->
                    <div class="grid grid-cols-1 gap-3 pt-4 sm:grid-cols-2">
                        <a href="{{ route('login') }}"
                           class="flex items-center justify-center rounded-lg border-2 border-blue-700 bg-white px-4 py-3 text-base font-bold text-blue-800 hover:bg-blue-50 focus:outline-none focus:ring-4 focus:ring-blue-600">
                            Iniciar sesión
                        </a>
                        <a href="{{ route('register') }}"
                           class="flex items-center justify-center rounded-lg bg-blue-700 px-4 py-3 text-base font-bold text-white hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-600">
                            Registrarse gratis
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- CONTENIDO PRINCIPAL DE LA PÁGINA -->
    <main id="contenido-principal">

        <!-- Primera parte: La bienvenida (Hero) -->
        <section class="border-b border-slate-200 bg-white py-12 sm:py-16 lg:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">

                    <!-- Columna izquierda: Texto de bienvenida y los dos botones grandes -->
                    <div class="lg:col-span-7">
                        <span class="inline-block rounded-full border border-blue-200 bg-blue-50 px-4 py-1.5 text-sm font-bold text-blue-900">
                            Plataforma educativa con simuladores reales
                        </span>

                        <!-- Título principal -->
                        <h1 class="mt-5 text-3xl font-extrabold leading-tight tracking-tight text-slate-900 sm:text-4xl lg:text-5xl">
                            Domina tus tarjetas de crédito y débito sin arriesgar tu dinero
                        </h1>

                        <!-- Descripción de lo que hacemos -->
                        <p class="mt-6 text-lg leading-relaxed text-slate-700 sm:text-xl">
                            Bienvenido a <strong>FinanFlow</strong>, el espacio interactivo donde aprendes a manejar tus finanzas personales practicando en simuladores seguros. Comprende fechas de corte, intereses, presupuestos y compras inteligentes antes de usar una tarjeta real.
                        </p>

                        <!-- Botones principales -->
                        <div class="mt-8 flex flex-col gap-4 sm:flex-row sm:flex-wrap">
                            <a href="{{ route('dashboard.gratuito') }}"
                               class="inline-flex items-center justify-center rounded-xl bg-blue-700 px-6 py-4 text-lg font-bold text-white shadow-md hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-600">
                                Comenzar simulación gratuita
                            </a>
                            <!-- Si picas aquí, te baja suave hacia la sección de abajo -->
                            <a href="#como-funciona"
                               class="inline-flex items-center justify-center rounded-xl border-2 border-slate-300 bg-white px-6 py-4 text-lg font-bold text-slate-900 hover:bg-slate-100 focus:outline-none focus:ring-4 focus:ring-blue-600">
                                Explorar cómo funciona
                            </a>
                        </div>
                    </div>

                    <!-- Columna derecha: Tarjeta oscura de ejemplo para que se den una idea del simulador -->
                    <div class="lg:col-span-5">
                        <div class="rounded-2xl border-2 border-slate-200 bg-slate-900 p-6 text-white shadow-xl sm:p-8">
                            <div class="flex items-center justify-between border-b border-slate-700 pb-4">
                                <div>
                                    <p class="text-sm font-semibold uppercase tracking-wider text-blue-300">Simulador activo</p>
                                    <p class="mt-1 text-xl font-bold text-white">Tarjeta virtual FinanFlow</p>
                                </div>
                                <span class="rounded-lg bg-emerald-600 px-3 py-1 text-sm font-bold text-white">
                                    Modo práctica
                                </span>
                            </div>

                            <div class="mt-6 space-y-4">
                                <div class="rounded-xl bg-slate-800 p-4">
                                    <p class="text-sm font-medium text-slate-300">Saldo disponible simulado</p>
                                    <p class="mt-1 text-2xl font-extrabold text-white sm:text-3xl">$10,000.00 MXN</p>
                                </div>
                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div class="rounded-xl bg-slate-800 p-4">
                                        <p class="text-sm font-medium text-slate-300">Fecha de corte</p>
                                        <p class="mt-1 text-lg font-bold text-amber-300">Día 15 del mes</p>
                                    </div>
                                    <div class="rounded-xl bg-slate-800 p-4">
                                        <p class="text-sm font-medium text-slate-300">Interés generado</p>
                                        <p class="mt-1 text-lg font-bold text-emerald-300">$0.00 (Pago total)</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Segunda parte: Aquí cae el botón "Explorar cómo funciona" -->
        <section id="como-funciona" class="scroll-mt-20 py-14 sm:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

                <!-- Texto directo que invita a iniciar sesión para guardar avances y aprovechar más herramientas -->
                <div class="max-w-3xl">
                    <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl lg:text-4xl">
                        Inicia sesión para guardar tus avances y desbloquear mejores funciones
                    </h2>
                    <p class="mt-4 text-lg leading-relaxed text-slate-700">
                        Al entrar con tu cuenta podrás conservar tu historial de prácticas, probar escenarios completos y llevar el control de cada simulación. Elige una tarjeta para comenzar.
                    </p>
                </div>

                <!-- Las 2 tarjetas de simuladores (crédito y débito) lado a lado -->
                <div class="mt-12 grid grid-cols-1 gap-8 md:grid-cols-2">

                    <!-- Tarjeta 1: Simulador de tarjeta de crédito -->
                    <article id="simulador-credito" class="scroll-mt-24 flex flex-col justify-between rounded-2xl border-2 border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                        <div>
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-700 text-white" aria-hidden="true">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                                </svg>
                            </div>
                            <h3 class="mt-6 text-xl font-bold text-slate-900 sm:text-2xl">
                                Simulador de tarjeta de crédito
                            </h3>
                            <p class="mt-3 text-base leading-relaxed text-slate-700">
                                Experimenta cómo funcionan los ciclos de facturación, el pago mínimo frente al pago para no generar intereses, los meses sin intereses (MSI) y el impacto del CAT en tu bolsillo.
                            </p>
                        </div>
                        <div class="mt-6 border-t border-slate-100 pt-4">
                            <!-- Te manda directo a iniciar sesión -->
                            <a href="{{ route('login') }}" class="inline-flex items-center rounded text-base font-bold text-blue-800 underline decoration-2 underline-offset-4 hover:text-blue-950 focus:outline-none focus:ring-4 focus:ring-blue-600">
                                Probar simulador de crédito
                            </a>
                        </div>
                    </article>

                    <!-- Tarjeta 2: Simulador de tarjeta de débito -->
                    <article id="simulador-debito" class="scroll-mt-24 flex flex-col justify-between rounded-2xl border-2 border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                        <div>
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-700 text-white" aria-hidden="true">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <h3 class="mt-6 text-xl font-bold text-slate-900 sm:text-2xl">
                                Simulador de tarjeta de débito
                            </h3>
                            <p class="mt-3 text-base leading-relaxed text-slate-700">
                                Gestiona tu saldo real disponible, organiza presupuestos mensuales, identifica comisiones por retiro o manejo de cuenta y aprende a proteger tus compras en línea.
                            </p>
                        </div>
                        <div class="mt-6 border-t border-slate-100 pt-4">
                            <!-- También te manda directo a iniciar sesión -->
                            <a href="{{ route('login') }}" class="inline-flex items-center rounded text-base font-bold text-blue-800 underline decoration-2 underline-offset-4 hover:text-blue-950 focus:outline-none focus:ring-4 focus:ring-blue-600">
                                Probar simulador de débito
                            </a>
                        </div>
                    </article>

                </div>
            </div>
        </section>

    </main>

    <!-- PIE DE PÁGINA (lo de hasta abajo) -->
    <footer id="centro-ayuda" class="border-t border-slate-300 bg-white py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-center">
                <div id="quienes-somos">
                    <p class="text-lg font-extrabold text-slate-900">FinanFlow</p>
                    <p class="mt-1 text-base text-slate-700">Educación financiera práctica e inclusiva.</p>
                </div>
                <div class="flex flex-wrap gap-6">
                    <a href="#como-funciona" class="rounded text-base font-semibold text-slate-800 underline hover:text-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-600">Cómo funciona</a>
                    <a href="#quienes-somos" class="rounded text-base font-semibold text-slate-800 underline hover:text-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-600">Quiénes somos</a>
                    <a href="#centro-ayuda" class="rounded text-base font-semibold text-slate-800 underline hover:text-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-600">Centro de ayuda</a>
                </div>
            </div>
        </div>
    </footer>

</div>
<x-security-footer />
</body>
</html>
