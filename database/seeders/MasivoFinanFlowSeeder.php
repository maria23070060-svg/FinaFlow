<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MasivoFinanFlowSeeder extends Seeder
{
    public function run(): void
    {
        // Encriptación irreversible (Bcrypt) para que nadie vea las contraseñas en texto plano
        $passwordEncriptada = Hash::make('FinanFlow2026!');
        $ahora = now();

        // 1. Generar 1,000 usuarios con contraseña encriptada
        $usuarios = [];
        for ($i = 1; $i <= 1000; $i++) {
            $usuarios[] = [
                'name' => 'Cliente FinanFlow ' . $i,
                'email' => 'cliente' . $i . '_' . Str::random(5) . '@finanflow.test',
                'password' => $passwordEncriptada,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ];
        }

        foreach (array_chunk($usuarios, 500) as $lote) {
            DB::table('users')->insert($lote);
        }

        // Obtener los IDs de los 1,000 usuarios recién insertados
        $userIds = DB::table('users')->orderByDesc('id')->limit(1000)->pluck('id');

        // 2. Generar 1,000 cuentas bancarias (1 por usuario)
        $cuentas = [];
        foreach ($userIds as $userId) {
            $limite = fake()->randomElement([10000, 15000, 20000, 30000]);
            $cuentas[] = [
                'user_id' => $userId,
                'saldo_debito' => fake()->numberBetween(1500, 25000),
                'limite_credito' => $limite,
                'deuda_credito' => fake()->numberBetween(0, (int) ($limite * 0.7)),
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ];
        }

        foreach (array_chunk($cuentas, 500) as $lote) {
            DB::table('cuentas')->insert($lote);
        }

        // 3. Generar 10,000 movimientos (10 por usuario) -> Total = 12,000 registros
        $comercios = [
            'Supermercado FinanFlow',
            'Cafetería Central',
            'Pago de Luz CFE',
            'Suscripción Streaming',
            'Farmacia del Ahorro',
            'Tienda Tecnología',
            'Gasolinera Express',
            'Abono a tarjeta',
            'Transferencia recibida',
            'Restaurante Local',
        ];

        $movimientos = [];
        foreach ($userIds as $userId) {
            for ($m = 1; $m <= 10; $m++) {
                $esAbono = ($m === 8 || $m === 9);
                $tipoTarjeta = fake()->randomElement(['debito', 'credito']);
                $fecha = now()->subDays(rand(0, 60));

                $movimientos[] = [
                    'user_id' => $userId,
                    'tipo_tarjeta' => $tipoTarjeta,
                    'titulo' => $comercios[$m - 1],
                    'detalle' => $esAbono ? 'Abono aplicado a cuenta' : 'Compra en comercio (' . $tipoTarjeta . ')',
                    'monto' => fake()->numberBetween(80, 3500),
                    'es_abono' => $esAbono,
                    'created_at' => $fecha,
                    'updated_at' => $fecha,
                ];
            }
        }

        foreach (array_chunk($movimientos, 1000) as $lote) {
            DB::table('movimientos')->insert($lote);
        }
    }
}
