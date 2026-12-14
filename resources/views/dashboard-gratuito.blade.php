<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel principal - FinanFlow</title>
    <!-- Jalamos Tailwind para darle estilo rápido sin tener que hacer un archivo CSS gigante -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900 antialiased selection:bg-blue-700 selection:text-white">

<!-- Contenedor de toda la pantalla para que el pie de página siempre se quede abajo -->
<div class="min-h-screen flex flex-col">

    <!-- Botón escondido: si alguien navega usando la tecla Tab, aparece para saltar directo al contenido -->
    <a href="#contenido-principal"
       class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:rounded-lg focus:bg-blue-800 focus:px-4 focus:py-3 focus:text-base focus:font-bold focus:text-white focus:shadow-lg">
        Saltar al contenido principal
    </a>

    <!-- BARRA DE ARRIBA (se queda pegada aunque bajes) -->
    <header class="sticky top-0 z-40 border-b border-slate-200 bg-white shadow-sm">
        <nav class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8" aria-label="Navegación principal">
            <div class="flex min-h-[4.5rem] flex-wrap items-center justify-between gap-4 py-3">

                <!-- Logo y nombre de FinanFlow -->
                <div class="flex items-center">
                    <a href="{{ url('/') }}" class="flex items-center gap-2.5 rounded-lg p-1 focus:outline-none focus:ring-4 focus:ring-blue-600">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-700 text-xl font-extrabold text-white" aria-hidden="true">
                            FF
                        </span>
                        <span class="text-2xl font-extrabold tracking-tight text-slate-900">
                            Finan<span class="text-blue-700">Flow</span>
                        </span>
                    </a>
                </div>

                <!-- Etiqueta de modo libre y botón para regresarse al inicio -->
                <div class="flex flex-wrap items-center gap-3 sm:gap-4">
                    <span class="hidden rounded-full border border-emerald-200 bg-emerald-50 px-3.5 py-1 text-sm font-bold text-emerald-900 sm:inline-block">
                        Acceso libre • Sin registro
                    </span>

                    <a href="{{ url('/') }}"
                       class="inline-flex items-center justify-center rounded-xl border-2 border-slate-300 bg-slate-100 px-3.5 py-2 text-sm font-bold text-slate-900 hover:bg-slate-200 focus:outline-none focus:ring-4 focus:ring-blue-600 sm:text-base">
                        <span>Página de inicio</span>
                    </a>
                </div>

            </div>
        </nav>
    </header>

    <!-- LO PRINCIPAL DE LA PANTALLA -->
    <main id="contenido-principal" class="flex-1 py-10 sm:py-14 lg:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

            <!-- Texto de bienvenida para que el usuario elija qué quiere practicar -->
            <div class="mx-auto max-w-3xl text-center">
                <span class="inline-block rounded-full border border-blue-200 bg-blue-50 px-4 py-1.5 text-sm font-bold text-blue-900">
                    Entorno de práctica seguro • Dinero 100% simulado
                </span>

                <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl lg:text-5xl">
                    ¿Cómo deseas iniciar?
                </h1>

                <p class="mt-4 text-lg leading-relaxed text-slate-700 sm:text-xl">
                    Elige el tipo de tarjeta que quieres practicar hoy. Puedes cambiar de simulador en cualquier momento sin necesidad de crear una cuenta.
                </p>
            </div>

            <!-- LAS DOS TARJETAS GRANDES PARA ELEGIR: CRÉDITO O DÉBITO -->
            <div class="mt-12 grid grid-cols-1 gap-8 lg:grid-cols-2">

                <!-- OPCIÓN 1: LA TARJETA DE CRÉDITO -->
                <section aria-labelledby="titulo-credito"
                         class="flex flex-col justify-between rounded-2xl border-2 border-slate-200 bg-white p-6 shadow-md transition-colors hover:border-blue-700 sm:p-8">
                    <div>
                        <!-- Icono de tarjetita y etiqueta azul de arriba -->
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-700 text-white" aria-hidden="true">
                                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                                </svg>
                            </div>
                            <span class="rounded-lg border border-blue-200 bg-blue-50 px-3 py-1 text-sm font-bold text-blue-900">
                                Línea de crédito simulada
                            </span>
                        </div>

                        <h2 id="titulo-credito" class="mt-6 text-2xl font-extrabold text-slate-900 sm:text-3xl">
                            Simulación de tarjeta de crédito
                        </h2>

                        <p class="mt-3 text-base leading-relaxed text-slate-700 sm:text-lg">
                            Practica con una línea de crédito asignada por el banco y aprende a usarla a tu favor sin pagar intereses innecesarios.
                        </p>

                        <!-- Lista rápida de lo que se ve en este simulador -->
                        <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <p class="text-sm font-bold uppercase tracking-wide text-slate-600">Lo que practicarás aquí:</p>
                            <ul class="mt-3 space-y-2.5 text-base text-slate-800">
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-1 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-blue-700 text-xs font-bold text-white" aria-hidden="true">✓</span>
                                    <span>Diferencia entre <strong>fecha de corte</strong> y <strong>fecha límite de pago</strong>.</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-1 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-blue-700 text-xs font-bold text-white" aria-hidden="true">✓</span>
                                    <span>Pago mínimo frente a <strong>pago para no generar intereses</strong>.</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-1 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-blue-700 text-xs font-bold text-white" aria-hidden="true">✓</span>
                                    <span>Compras a <strong>meses sin intereses (MSI)</strong> y capacidad de pago.</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Botón azulote para entrar al simulador de crédito -->
                    <div class="mt-8 border-t border-slate-200 pt-4">
                        <a href="{{ Route::has('simulador.credito') ? route('simulador.credito') : '#simulador-credito' }}"
                           class="flex w-full items-center justify-center rounded-xl bg-blue-700 px-6 py-4 text-lg font-bold text-white shadow-md hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-600">
                            <span>Iniciar con tarjeta de crédito</span>
                        </a>
                    </div>
                </section>

                <!-- OPCIÓN 2: LA TARJETA DE DÉBITO -->
                <section aria-labelledby="titulo-debito"
                         class="flex flex-col justify-between rounded-2xl border-2 border-slate-200 bg-white p-6 shadow-md transition-colors hover:border-emerald-700 sm:p-8">
                    <div>
                        <!-- Icono de dinerito y etiqueta verde de arriba -->
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-700 text-white" aria-hidden="true">
                                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <span class="rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-1 text-sm font-bold text-emerald-900">
                                Saldo propio disponible
                            </span>
                        </div>

                        <h2 id="titulo-debito" class="mt-6 text-2xl font-extrabold text-slate-900 sm:text-3xl">
                            Simulación de tarjeta de débito
                        </h2>

                        <p class="mt-3 text-base leading-relaxed text-slate-700 sm:text-lg">
                            Administra tu propio dinero disponible en cuenta, organiza tus gastos diarios y evita quedarte sin saldo antes de fin de mes.
                        </p>

                        <!-- Lista rápida de lo que se ve en este otro simulador -->
                        <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <p class="text-sm font-bold uppercase tracking-wide text-slate-600">Lo que practicarás aquí:</p>
                            <ul class="mt-3 space-y-2.5 text-base text-slate-800">
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-1 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-700 text-xs font-bold text-white" aria-hidden="true">✓</span>
                                    <span>Control de <strong>saldo disponible en tiempo real</strong> tras cada compra.</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-1 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-700 text-xs font-bold text-white" aria-hidden="true">✓</span>
                                    <span>Organización de <strong>presupuesto mensual</strong> y apartado de ahorro.</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-1 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-700 text-xs font-bold text-white" aria-hidden="true">✓</span>
                                    <span>Retiros en cajero, comisiones y <strong>seguridad en compras digitales</strong>.</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Botón verde para entrar al simulador de débito -->
                    <div class="mt-8 border-t border-slate-200 pt-4">
                        <a href="{{ Route::has('simulador.debito') ? route('simulador.debito') : '#simulador-debito' }}"
                           class="flex w-full items-center justify-center rounded-xl bg-emerald-700 px-6 py-4 text-lg font-bold text-white shadow-md hover:bg-emerald-800 focus:outline-none focus:ring-4 focus:ring-emerald-600">
                            <span>Iniciar con tarjeta de débito</span>
                        </a>
                    </div>
                </section>

            </div>

            <!-- Consejito extra hasta abajo para los que van empezando -->
            <div class="mt-10 rounded-2xl border border-slate-300 bg-white p-5 text-center sm:p-6">
                <p class="text-base text-slate-800">
                    <strong>¿Es tu primera vez usando tarjetas?</strong> Te recomendamos comenzar con la <strong>tarjeta de débito</strong> para dominar el control de tu saldo antes de pasar a la de crédito.
                </p>
            </div>

        </div>
    </main>

    <!-- PIE DE PÁGINA -->
    <footer class="border-t border-slate-300 bg-white py-6">
        <div class="mx-auto max-w-7xl px-4 text-center sm:px-6 lg:px-8">
            <p class="text-sm font-medium text-slate-700">
                FinanFlow — Simulador educativo de tarjetas de crédito y débito.
            </p>
        </div>
    </footer>

</div>

</body>
</html>
