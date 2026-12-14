<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar contraseña - FinanFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900 antialiased selection:bg-blue-700 selection:text-white">

<div class="flex min-h-screen flex-col justify-center px-4 py-10 sm:px-6 lg:px-8">
    <div class="mx-auto w-full max-w-md">

        <div class="flex justify-center">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 rounded-xl p-1.5">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-700 text-xl font-extrabold text-white">FF</span>
                <span class="text-3xl font-extrabold tracking-tight text-slate-900">Finan<span class="text-blue-700">Flow</span></span>
            </a>
        </div>

        <main class="mt-8 rounded-2xl border-2 border-slate-200 bg-white p-6 shadow-md sm:p-8">
            <div class="text-center">
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">¿Olvidaste tu contraseña?</h1>
                <p class="mt-2 text-sm leading-relaxed text-slate-700">
                    Escribe tu correo electrónico y te enviaremos un enlace para que crees una nueva contraseña.
                </p>
            </div>

            @if (session('status'))
                <div role="status" class="mt-5 rounded-xl border-2 border-emerald-600 bg-emerald-50 p-3.5 text-sm font-bold text-emerald-900">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-base font-bold text-slate-900">Correo electrónico</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="ejemplo@correo.com"
                        class="mt-1.5 block w-full rounded-xl border-2 border-slate-300 bg-white px-4 py-3 text-base text-slate-900 placeholder-slate-500 focus:border-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-600/30 @error('email') border-red-700 @enderror"
                    >
                    @error('email')
                        <p role="alert" class="mt-2 text-sm font-bold text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="flex w-full items-center justify-center rounded-xl bg-blue-700 px-6 py-3.5 text-base font-bold text-white shadow-md hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-600">
                    Enviar enlace de recuperación
                </button>
            </form>
        </main>

        <p class="mt-6 text-center text-base text-slate-700">
            <a href="{{ route('login') }}" class="font-bold text-slate-900 underline decoration-2 underline-offset-4 hover:text-blue-800">
                &larr; Volver a iniciar sesión
            </a>
        </p>

    </div>
</div>

</body>
</html>
