<?php

namespace App\Http\Controllers;

use App\Models\Cuenta;
use App\Models\Movimiento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SimuladorController extends Controller
{
    // 1. Carga la vista de débito con el saldo y movimientos guardados en la BD
    public function debito()
    {
        $user = Auth::user();

        $cuenta = Cuenta::firstOrCreate(
            ['user_id' => $user->id],
            ['saldo_debito' => 12500.00]
        );

        $movimientos = Movimiento::where('user_id', $user->id)
            ->where('tipo_tarjeta', 'debito')
            ->latest()
            ->get();

        return view('debito', compact('cuenta', 'movimientos'));
    }

    // 2. Carga la vista de crédito con la línea, deuda y movimientos guardados en la BD
    public function credito()
    {
        $user = Auth::user();

        $cuenta = Cuenta::firstOrCreate(
            ['user_id' => $user->id],
            [
                'saldo_debito' => 12500.00,
                'limite_credito' => 15000.00,
                'deuda_credito' => 3400.00,
            ]
        );

        $movimientos = Movimiento::where('user_id', $user->id)
            ->where('tipo_tarjeta', 'credito')
            ->latest()
            ->get();

        return view('credito', compact('cuenta', 'movimientos'));
    }

    // 3. Carga la tienda enviando el saldo real de la BD
    public function compras()
    {
        $user = Auth::user();
        $cuenta = Cuenta::firstOrCreate(['user_id' => $user->id]);

        return view('compras', compact('cuenta'));
    }

    // 4. Guarda la compra en la base de datos y descuenta el saldo
    public function procesarCompra(Request $request)
    {
        $request->validate([
            'tipo_tarjeta' => 'required|in:debito,credito',
            'total' => 'required|numeric|min:1',
            'resumen_articulos' => 'required|string',
            'meses' => 'nullable|integer|min:1'
        ]);

        $user = Auth::user();
        $cuenta = Cuenta::where('user_id', $user->id)->firstOrFail();

        if ($request->tipo_tarjeta === 'debito') {
            if ($request->total > $cuenta->saldo_debito) {
                return response()->json(['error' => 'Saldo insuficiente'], 422);
            }

            $cuenta->saldo_debito -= $request->total;
            $cuenta->save();

            Movimiento::create([
                'user_id' => $user->id,
                'tipo_tarjeta' => 'debito',
                'titulo' => 'FinanFlow Store: ' . $request->resumen_articulos,
                'detalle' => 'Compra con tarjeta • ' . now()->format('h:i a'),
                'monto' => $request->total,
                'es_abono' => false,
            ]);

            return response()->json([
                'mensaje' => 'Compra aprobada y guardada.',
                'nuevo_saldo_debito' => $cuenta->saldo_debito
            ]);
        }

        // ====== INICIO PARTE ASISTIDA CON IA (Cálculo de crédito disponible y formato de plazo MSI) ======
        $disponible = $cuenta->limite_credito - $cuenta->deuda_credito;
        if ($request->total > $disponible) {
            return response()->json(['error' => 'Crédito insuficiente'], 422);
        }

        $cuenta->deuda_credito += $request->total;
        $cuenta->save();

        $detallePlazo = ($request->meses > 1)
            ? "Compra a {$request->meses} MSI • " . now()->format('h:i a')
            : "Compra de contado • " . now()->format('h:i a');
        // ====== FIN PARTE ASISTIDA CON IA ======

        Movimiento::create([
            'user_id' => $user->id,
            'tipo_tarjeta' => 'credito',
            'titulo' => 'FinanFlow Store: ' . $request->resumen_articulos,
            'detalle' => $detallePlazo,
            'monto' => $request->total,
            'es_abono' => false,
        ]);

        return response()->json([
            'mensaje' => 'Compra con crédito aprobada.',
            'nuevo_credito_disponible' => $cuenta->limite_credito - $cuenta->deuda_credito
        ]);
    }
}
