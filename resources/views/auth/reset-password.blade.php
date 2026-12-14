<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva contraseña - FinanFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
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
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Restablecer contraseña</h1>
                <p class="mt-2 text-sm text-slate-700">Ingresa tu nueva contraseña para acceder a FinanFlow.</p>
            </div>

            <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-5">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label for="email" class="block text-base font-bold text-slate-900">Correo electrónico</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email', $email) }}"
                        required
                        class="mt-1.5 block w-full rounded-xl border-2 border-slate-300 bg-slate-100 px-4 py-3 text-base text-slate-900 focus:border-blue-700 focus:outline-none"
                    >
                    @error('email')
                        <p role="alert" class="mt-2 text-sm font-bold text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-base font-bold text-slate-900">Nueva contraseña</label>
                    <div class="relative mt-1.5" x-data="{ show: false }">
                        <input
                            id="password"
                            name="password"
                            :type="show ? 'text' : 'password'"
                            required
                            minlength="8"
                            placeholder="Mínimo 8 caracteres"
                            class="block w-full rounded-xl border-2 border-slate-300 bg-white py-3 pl-4 pr-16 text-base text-slate-900 focus:border-blue-700 focus:outline-none"
                        >
                        <button type="button" @click="show = !show" class="absolute inset-y-0 right-1.5 my-1.5 flex items-center rounded-lg px-2.5 text-sm font-bold text-slate-700 hover:bg-slate-100">
                            <span x-text="show ? 'Ocultar' : 'Ver'">Ver</span>
                        </button>
                    </div>
                    @error('password')
                        <p role="alert" class="mt-2 text-sm font-bold text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-base font-bold text-slate-900">Confirmar nueva contraseña</label>
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        required
                        minlength="8"
                        placeholder="Repite tu nueva contraseña"
                        class="mt-1.5 block w-full rounded-xl border-2 border-slate-300 bg-white px-4 py-3 text-base text-slate-900 focus:border-blue-700 focus:outline-none"
                    >
                </div>

                <button type="submit" class="flex w-full items-center justify-center rounded-xl bg-blue-700 px-6 py-3.5 text-base font-bold text-white shadow-md hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-600">
                    Guardar nueva contraseña
                </button>
            </form>
        </main>

    </div>
</div>

</body>
</html>
