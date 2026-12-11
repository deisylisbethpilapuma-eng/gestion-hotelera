<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoPago extends Model
{
    public const CATEGORIAS = [
        'EFECTIVO' => 'Efectivo',
        'BILLETERA' => 'Billetera Digital (Yape / Plin)',
        'TARJETA' => 'Tarjeta (POS / Débito / Crédito)',
        'TRANSFERENCIA' => 'Transferencia Bancaria',
        'MIXTO' => 'Pago Mixto (Combinado)',
    ];

    protected $table = 'tipos_pago';

    protected $fillable = [
        'nombre',
        'categoria',
        'titular',
        'numero_cuenta',
        'banco',
        'instrucciones',
        'qr_ruta',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    /**
     * Devuelve los tipos de pago activos como [nombre => nombre] para selectores.
     *
     * @return array<string, string>
     */
    public static function activosParaSelect(): array
    {
        $items = self::where('activo', true)
            ->orderBy('id')
            ->pluck('nombre', 'nombre')
            ->toArray();

        return ! empty($items) ? $items : Recepcion::METODOS_PAGO;
    }

    /**
     * Devuelve los tipos de pago individuales activos (excluye Pago Mixto) para desgloses de cobro y caja.
     *
     * @return array<string, string>
     */
    public static function activosIndividualesParaSelect(): array
    {
        $items = self::where('activo', true)
            ->where('categoria', '!=', 'MIXTO')
            ->orderBy('id')
            ->pluck('nombre', 'nombre')
            ->toArray();

        return ! empty($items) ? $items : Recepcion::METODOS_PAGO;
    }

    /**
     * Devuelve todos los nombres de tipos de pago individuales (activos e históricos) para reportes de caja.
     *
     * @return array<string, string>
     */
    public static function todosParaResumen(): array
    {
        $items = self::where('categoria', '!=', 'MIXTO')
            ->orderBy('id')
            ->pluck('nombre', 'nombre')
            ->toArray();

        return ! empty($items) ? $items : Recepcion::METODOS_PAGO;
    }
}
