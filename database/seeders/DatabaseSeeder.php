<?php

namespace Database\Seeders;

use App\Models\Caja;
use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\Habitacion;
use App\Models\Piso;
use App\Models\TipoPago;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Ejecuta los seeders iniciales del sistema hotelero.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@hotel.com'],
            [
                'name' => 'Administrador Hotel',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
            ]
        );

        Cliente::updateOrCreate(
            ['numero_documento' => '00000000'],
            [
                'tipo_documento' => 'DNI',
                'nombre' => 'CLIENTES VARIOS',
                'direccion' => '-',
                'telefono' => null,
                'departamento' => 'Ayacucho',
            ]
        );

        $piso1 = Piso::updateOrCreate(
            ['nombre' => 'PISO 1'],
            ['descripcion' => 'Primer nivel del hotel', 'activo' => true]
        );

        $piso2 = Piso::updateOrCreate(
            ['nombre' => 'PISO 2'],
            ['descripcion' => 'Segundo nivel del hotel', 'activo' => true]
        );

        $matrimonial = Categoria::updateOrCreate(
            ['nombre' => 'MATRIMONIAL'],
            ['descripcion' => 'Habitación matrimonial estándar', 'precio_noche' => 30.00, 'capacidad' => 2, 'activo' => true]
        );

        $doble = Categoria::updateOrCreate(
            ['nombre' => 'DOBLE'],
            ['descripcion' => 'Habitación con dos camas', 'precio_noche' => 50.00, 'capacidad' => 2, 'activo' => true]
        );

        $suite = Categoria::updateOrCreate(
            ['nombre' => 'SUITE'],
            ['descripcion' => 'Habitación suite ejecutiva', 'precio_noche' => 90.00, 'capacidad' => 4, 'activo' => true]
        );

        Habitacion::firstOrCreate(
            ['numero' => '303'],
            [
                'piso_id' => $piso1->id,
                'categoria_habitacion_id' => $matrimonial->id,
                'detalle' => 'TV 65P',
                'precio_noche' => 30.00,
                'estado' => Habitacion::ESTADO_DISPONIBLE,
            ]
        );

        Habitacion::firstOrCreate(
            ['numero' => '304'],
            [
                'piso_id' => $piso1->id,
                'categoria_habitacion_id' => $matrimonial->id,
                'detalle' => 'Habitación 304',
                'precio_noche' => 30.00,
                'estado' => Habitacion::ESTADO_LIMPIEZA,
                'notas_estado' => 'En proceso de desinfección',
            ]
        );

        Habitacion::firstOrCreate(
            ['numero' => '201'],
            [
                'piso_id' => $piso2->id,
                'categoria_habitacion_id' => $doble->id,
                'detalle' => 'Balcón y TV Smart',
                'precio_noche' => 50.00,
                'estado' => Habitacion::ESTADO_DISPONIBLE,
            ]
        );

        Habitacion::firstOrCreate(
            ['numero' => '202'],
            [
                'piso_id' => $piso2->id,
                'categoria_habitacion_id' => $suite->id,
                'detalle' => 'Jacuzzi y Aire Acondicionado',
                'precio_noche' => 90.00,
                'estado' => Habitacion::ESTADO_DISPONIBLE,
            ]
        );

        Caja::updateOrCreate(
            ['nombre' => 'CAJA 1'],
            ['descripcion' => 'Caja principal de recepción', 'activo' => true]
        );

        $tiposPagoBase = [
            ['nombre' => 'Efectivo', 'categoria' => 'EFECTIVO', 'banco' => 'Caja Física', 'instrucciones' => 'Pago directo en efectivo en recepción'],
            ['nombre' => 'Yape', 'categoria' => 'BILLETERA', 'banco' => 'BCP / Yape', 'instrucciones' => 'Escanear QR o transferir al número Yape'],
            ['nombre' => 'Plin', 'categoria' => 'BILLETERA', 'banco' => 'Interbank / BBVA / Scotiabank', 'instrucciones' => 'Transferencia inmediata vía Plin'],
            ['nombre' => 'Tarjeta', 'categoria' => 'TARJETA', 'banco' => 'POS Visa / Mastercard', 'instrucciones' => 'Cobro con terminal POS'],
            ['nombre' => 'Transferencia', 'categoria' => 'TRANSFERENCIA', 'banco' => 'Cuenta Bancaria', 'instrucciones' => 'Depósito o transferencia bancaria'],
            ['nombre' => 'Pago Mixto', 'categoria' => 'MIXTO', 'banco' => 'Múltiples Métodos', 'instrucciones' => 'Combinación de dos o más métodos (ej. Efectivo + Plin / Yape)'],
        ];

        foreach ($tiposPagoBase as $tp) {
            TipoPago::updateOrCreate(['nombre' => $tp['nombre']], $tp + ['activo' => true]);
        }
    }
}
