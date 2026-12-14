<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrarse - FinanFlow</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js para mostrar/ocultar contraseña -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-50 text-slate-900 antialiased selection:bg-blue-700 selection:text-white">

<div class="flex min-h-screen flex-col justify-center px-4 py-10 sm:px-6 lg:px-8">

    <!-- Contenedor principal centrado y adaptable al zoom 400% -->
    <div class="mx-auto w-full max-w-md">

        <!-- 1. Arriba: Marca FinanFlow -->
        <div class="flex justify-center">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 rounded-xl p-1.5 focus:outline-none focus:ring-4 focus:ring-blue-600">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-700 text-xl font-extrabold text-white" aria-hidden="true">
                    FF
                </span>
                <span class="text-3xl font-extrabold tracking-tight text-slate-900">
                    Finan<span class="text-blue-700">Flow</span>
                </span>
            </a>
        </div>

        <!-- Tarjeta de Registro -->
        <main class="mt-8 rounded-2xl border-2 border-slate-200 bg-white p-6 shadow-md sm:p-8">

            <!-- 2. Encabezado: Crea tu cuenta -->
            <div class="text-center">
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                    Crea tu cuenta
                </h1>
                <p class="mt-2 text-base leading-relaxed text-slate-700">
                    Únete a <strong>FinanFlow</strong> o
                    <a href="{{ Route::has('login') ? route('login') : url('/login') }}"
                       class="rounded font-bold text-blue-800 underline decoration-2 underline-offset-4 hover:text-blue-950 focus:outline-none focus:ring-4 focus:ring-blue-600">
                        inicia sesión
                    </a>
                    si ya tienes una cuenta.
                </p>
            </div>

            <!-- 3. Botón Continuar con Google -->
            <div class="mt-6">
                <a href="{{ url('/auth/google/redirect') }}"
                   class="flex w-full items-center justify-center gap-3 rounded-xl border-2 border-slate-300 bg-white px-4 py-3 text-base font-bold text-slate-900 shadow-sm hover:bg-slate-100 focus:outline-none focus:ring-4 focus:ring-blue-600">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
                        <path fill="#34A853" d="M12 24c3.3 0 6.08-1.09 8.1-2.96l-3.88-3.05c-1.1.74-2.51 1.18-4.22 1.18-3.25 0-6-2.19-6.98-5.14H1.01v3.14C3.05 21.2 7.24 24 12 24Z"/>
                        <path fill="#FBBC05" d="M5.02 14.03c-.25-.74-.39-1.54-.39-2.36 0-.82.14-1.62.39-2.36V6.17H1.01C.37 7.45 0 8.89 0 10.42s.37 2.97 1.01 4.25l4.01-2.64Z"/>
                        <path fill="#EA4335" d="M12 4.75c1.79 0 3.41.62 4.68 1.82l3.51-3.51C18.07 1.19 15.3 0 12 0 7.24 0 3.05 2.8 1.01 6.83l4.01 3.14c.98-2.95 3.73-5.22 6.98-5.22Z"/>
                    </svg>
                    <span>Continuar con Google</span>
                </a>
            </div>

            <!-- Separador accesible -->
            <div class="relative my-6" role="separator">
                <div class="absolute inset-0 flex items-center" aria-hidden="true">
                    <div class="w-full border-t border-slate-300"></div>
                </div>
                <div class="relative flex justify-center text-sm font-semibold">
                    <span class="bg-white px-3 text-slate-700">o regístrate con tu correo</span>
                </div>
            </div>

            <!-- 4. Formulario de Registro -->
            <form method="POST" action="#" class="space-y-5">
                @csrf

                <!-- Campo: Nombre completo -->
                <div>
                    <label for="name" class="block text-base font-bold text-slate-900">
                        Nombre completo
                    </label>
                    <div class="mt-1.5">
                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            autocomplete="name"
                            required
                            placeholder="Tu nombre y apellidos"
                            @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                            class="block w-full rounded-xl border-2 border-slate-300 bg-white px-4 py-3 text-base text-slate-900 placeholder-slate-500 focus:border-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-600/30 @error('name') border-red-700 @enderror"
                        >
                    </div>
                    @error('name')
                        <p id="name-error" role="alert" class="mt-2 text-sm font-bold text-red-700">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Campo: Correo electrónico -->
                <div>
                    <label for="email" class="block text-base font-bold text-slate-900">
                        Correo electrónico
                    </label>
                    <div class="mt-1.5">
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            required
                            placeholder="ejemplo@correo.com"
                            @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                            class="block w-full rounded-xl border-2 border-slate-300 bg-white px-4 py-3 text-base text-slate-900 placeholder-slate-500 focus:border-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-600/30 @error('email') border-red-700 @enderror"
                        >
                    </div>
                    @error('email')
                        <p id="email-error" role="alert" class="mt-2 text-sm font-bold text-red-700">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Campo: Contraseña con botón de mostrar/ocultar -->
                <div>
                    <label for="password" class="block text-base font-bold text-slate-900">
                        Contraseña
                    </label>
                    <p id="password-help" class="mt-1 text-sm text-slate-600">
                        Usa al menos 8 caracteres para proteger tu cuenta.
                    </p>

                    <div class="relative mt-1.5" x-data="{ showPassword: false }">
                        <input
                            id="password"
                            name="password"
                            :type="showPassword ? 'text' : 'password'"
                            autocomplete="new-password"
                            required
                            aria-describedby="password-help @error('password') password-error @enderror"
                            placeholder="Crea una contraseña"
                            @error('password') aria-invalid="true" @enderror
                            class="block w-full rounded-xl border-2 border-slate-300 bg-white py-3 pl-4 pr-16 text-base text-slate-900 placeholder-slate-500 focus:border-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-600/30 @error('password') border-red-700 @enderror"
                        >
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            :aria-label="showPassword ? 'Ocultar contraseña' : 'Mostrar contraseña'"
                            class="absolute inset-y-0 right-1.5 my-1.5 flex items-center rounded-lg px-2.5 text-sm font-bold text-slate-700 hover:bg-slate-100 focus:outline-none focus:ring-4 focus:ring-blue-600">
                            <span x-text="showPassword ? 'Ocultar' : 'Ver'">Ver</span>
                        </button>
                    </div>
                    @error('password')
                        <p id="password-error" role="alert" class="mt-2 text-sm font-bold text-red-700">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Campo: Confirmar contraseña -->
                <div>
                    <label for="password_confirmation" class="block text-base font-bold text-slate-900">
                        Confirmar contraseña
                    </label>

                    <div class="relative mt-1.5" x-data="{ showConfirmPassword: false }">
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            :type="showConfirmPassword ? 'text' : 'password'"
                            autocomplete="new-password"
                            required
                            placeholder="Repite tu contraseña"
                            class="block w-full rounded-xl border-2 border-slate-300 bg-white py-3 pl-4 pr-16 text-base text-slate-900 placeholder-slate-500 focus:border-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-600/30"
                        >
                        <button
                            type="button"
                            @click="showConfirmPassword = !showConfirmPassword"
                            :aria-label="showConfirmPassword ? 'Ocultar confirmación de contraseña' : 'Mostrar confirmación de contraseña'"
                            class="absolute inset-y-0 right-1.5 my-1.5 flex items-center rounded-lg px-2.5 text-sm font-bold text-slate-700 hover:bg-slate-100 focus:outline-none focus:ring-4 focus:ring-blue-600">
                            <span x-text="showConfirmPassword ? 'Ocultar' : 'Ver'">Ver</span>
                        </button>
                    </div>
                </div>

                <!-- Aceptación de términos -->
                <div class="flex items-start gap-3">
                    <input
                        id="terms"
                        name="terms"
                        type="checkbox"
                        required
                        class="mt-1 h-5 w-5 shrink-0 rounded border-2 border-slate-400 text-blue-700 focus:ring-4 focus:ring-blue-600"
                    >
                    <label for="terms" class="text-sm leading-relaxed text-slate-800 sm:text-base">
                        Acepto los
                        <a href="#terminos" class="rounded font-bold text-blue-800 underline decoration-2 underline-offset-4 hover:text-blue-950 focus:outline-none focus:ring-4 focus:ring-blue-600">
                            términos y condiciones
                        </a>
                        y el aviso de privacidad de FinanFlow.
                    </label>
                </div>

                <!-- Botón Principal de Registro -->
                <div>
                    <button
                        type="submit"
                        class="flex w-full items-center justify-center rounded-xl bg-blue-700 px-6 py-3.5 text-lg font-bold text-white shadow-md hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-600">
                        Crear cuenta
                    </button>
                </div>

            </form>

        </main>

        <!-- Enlace de regreso al inicio -->
        <p class="mt-6 text-center text-base text-slate-700">
            <a href="{{ url('/') }}" class="rounded font-bold text-slate-900 underline decoration-2 underline-offset-4 hover:text-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-600">
                &larr; Volver a la página principal
            </a>
        </p>

    </div>

</div>

<!-- Ventana de Términos y Condiciones (se abre con el enlace #terminos) -->
<div id="terminos" tabindex="-1" role="dialog" aria-modal="true" aria-labelledby="terminos-titulo"
     class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/70 px-4 py-6 target:block sm:py-10">

    <div class="mx-auto w-full max-w-2xl rounded-2xl border-2 border-slate-200 bg-white p-6 shadow-xl sm:p-8">

        <h2 id="terminos-titulo" class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
            Términos y condiciones
        </h2>
        <p class="mt-1 text-sm text-slate-600">Última actualización: 13 de diciembre de 2026</p>

        <div class="mt-6 space-y-5 text-base leading-relaxed text-slate-700">

            <section>
                <h3 class="font-bold text-slate-900">1. ¿Qué es FinanFlow?</h3>
                <p class="mt-1">FinanFlow es una página educativa que te ayuda a aprender cómo funcionan las tarjetas de crédito y débito. No somos un banco, no emitimos tarjetas y no otorgamos préstamos.</p>
            </section>

            <section>
                <h3 class="font-bold text-slate-900">2. Aceptación</h3>
                <p class="mt-1">Al crear una cuenta aceptas estos términos. Si no estás de acuerdo, por favor no te registres. Si eres menor de edad, necesitas permiso de tu madre, padre o tutor.</p>
            </section>

            <section>
                <h3 class="font-bold text-slate-900">3. Contenido educativo</h3>
                <p class="mt-1">La información, ejemplos y simulaciones son solo para aprender y no son asesoría financiera. Las comisiones, tasas y condiciones cambian según cada banco, así que confírmalas con tu institución antes de decidir.</p>
            </section>

            <section>
                <h3 class="font-bold text-slate-900">4. Tu cuenta</h3>
                <ul class="mt-1 list-disc space-y-1 pl-5">
                    <li>Proporciona datos verdaderos.</li>
                    <li>No compartas tu contraseña.</li>
                    <li>Avísanos si crees que alguien más usó tu cuenta.</li>
                </ul>
            </section>

            <section class="rounded-xl border-2 border-blue-200 bg-blue-50 p-4">
                <h3 class="font-bold text-blue-900">5. Protege tus tarjetas</h3>
                <p class="mt-1 text-slate-800">FinanFlow <strong>nunca</strong> te pedirá el número de tu tarjeta, fecha de vencimiento, CVV ni NIP. No escribas esos datos en esta página.</p>
            </section>

            <section>
                <h3 class="font-bold text-slate-900">6. Uso correcto</h3>
                <p class="mt-1">No está permitido usar la página para actividades ilegales, intentar dañarla, acceder a cuentas ajenas ni copiar su contenido con fines comerciales sin permiso.</p>
            </section>

            <section>
                <h3 class="font-bold text-slate-900">7. Cambios</h3>
                <p class="mt-1">Podemos actualizar estos términos. La fecha de arriba indica la versión vigente.</p>
            </section>

            <section class="border-t border-slate-200 pt-5">
                <h3 class="font-bold text-slate-900">Aviso de privacidad</h3>
                <p class="mt-1">FinanFlow usa tu nombre y correo para crear y administrar tu cuenta. Si entras con Google, recibimos los datos básicos de tu perfil. No vendemos tu información. Puedes pedir acceder, corregir o cancelar tus datos, u oponerte a su uso (derechos ARCO), escribiendo a <strong>[correo de contacto]</strong>. Responsable: <strong>FinanFlow</strong>, con domicilio en <strong>[domicilio]</strong>.</p>
            </section>

        </div>

        <a href="#terms"
           class="mt-8 flex w-full items-center justify-center rounded-xl bg-blue-700 px-6 py-3.5 text-lg font-bold text-white shadow-md hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-600">
            Cerrar y volver al registro
        </a>
    </div>
</div>
<x-security-footer />
</body>
</html>
