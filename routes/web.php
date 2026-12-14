<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Auth\LoginFinanFlow;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SimuladorController;

// Rutas públicas
Route::get('/', function () {
    return view('presentacion');
});

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/register', function () {
    return view('register');
})->name('register');

Route::get('/terminos', function () {
    return view('terminos');
})->name('terminos');

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Aviso temporal si presionan el botón de Google en local
Route::get('/auth/google/redirect', function () {
    return back()->with('status', 'El inicio de sesión con Google requiere credenciales en Google Cloud. Usa tu correo y contraseña por ahora.');
});

// Rutas para restablecer contraseña por correo
Route::get('/forgot-password', [AuthController::class, 'mostrarOlvidePassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'enviarEnlaceReset'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'mostrarResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'actualizarPassword'])->name('password.update');

// Simuladores gratuitos de demostración pública
Route::get('/simulador/credito', function() {
    return view('simulador-credito');
})->name('simulador.credito');

Route::get('/simulador/debito', function() {
    return view('simulador-debito');
})->name('simulador.debito');

Route::get('/dashboard/gratuito', function() {
    return view('dashboard-gratuito');
})->name('dashboard.gratuito');

// [INICIO BLOQUE GENERADO CON IA: Protección completa de rutas privadas bajo middleware auth]
// Adaptado por el equipo para bloquear acceso directo por URL sin sesión iniciada (dispara vista 403)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function() {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/debito', [SimuladorController::class, 'debito'])->name('debito');
    Route::get('/credito', [SimuladorController::class, 'credito'])->name('credito');
    Route::get('/compras', [SimuladorController::class, 'compras'])->name('compras');
    Route::post('/compras/pagar', [SimuladorController::class, 'procesarCompra'])->name('compras.pagar');

    Route::get('/transferir', function() {
        return view('transferir');
    })->name('transferir');

    Route::get('/apartados', function() {
        return view('apartados');
    })->name('apartados');

    Route::get('/retirar', function() {
        return view('retirar');
    })->name('retirar');

    Route::get('/pago', function () {
        return view('pago');
    })->name('pago');

    Route::get('/diferir', function () {
        return view('diferir');
    })->name('diferir');

    Route::get('/meses', function () {
        return view('meses');
    })->name('meses');
});
// [FIN BLOQUE GENERADO CON IA]

// [INICIO BLOQUE GENERADO CON IA: Ruta fallback para interceptar URLs modificadas o inexistentes]
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
// [FIN BLOQUE GENERADO CON IA]
