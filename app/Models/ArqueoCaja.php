<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ArqueoCaja extends Model
{
    public const ESTADO_ABIERTO = 'ABIERTO';
    public const ESTADO_CERRADO = 'CERRADO';

    protected $table = 'arqueos_caja';

    protected $fillable = [
        'caja_id',
        'user_id',
        'fecha_apertura',
        'fecha_cierre',
        'monto_apertura',
        'total_ingresos',
        'total_egresos',
        'monto_esperado_efectivo',
        'monto_declarado_efectivo',
        'diferencia',
        'estado_cuadre',
        'estado',
        'observacion',
    ];

    protected function casts(): array
    {
        return [
            'fecha_apertura' => 'datetime',
            'fecha_cierre' => 'datetime',
            'monto_apertura' => 'decimal:2',
            'total_ingresos' => 'decimal:2',
            'total_egresos' => 'decimal:2',
            'monto_esperado_efectivo' => 'decimal:2',
            'monto_declarado_efectivo' => 'decimal:2',
            'diferencia' => 'decimal:2',
        ];
    }

    public function caja(): BelongsTo
    {
        return $this->belongsTo(Caja::class, 'caja_id');
    }

    public function responsable(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function movimientos(): HasMany
    {
        return $this->hasMany(MovimientoCaja::class, 'arqueo_caja_id');
    }

    public function estaAbierto(): bool
    {
        return $this->estado === self::ESTADO_ABIERTO;
    }

    /**
     * Calcula los totales actuales por método de pago y efectivo esperado.
     *
     * @return array<string, mixed>
     */
    public function resumenCalculado(): array
    {
        $movimientos = $this->relationLoaded('movimientos')
            ? $this->movimientos
            : $this->movimientos()->get();

        $ingresosPorMetodo = [];
        foreach (TipoPago::todosParaResumen() as $metodo => $etiqueta) {
            $ingresosPorMetodo[$metodo] = 0.0;
        }

        $nombresEfectivo = TipoPago::where('categoria', 'EFECTIVO')->pluck('nombre')->all();
        if (empty($nombresEfectivo)) {
            $nombresEfectivo = ['Efectivo'];
        }

        $totalIngresos = 0.0;
        $totalEgresos = 0.0;
        $ingresosEfectivo = 0.0;
        $egresosEfectivo = 0.0;

        foreach ($movimientos as $mov) {
            $monto = (float) $mov->monto;
            $esEfectivo = in_array($mov->metodo_pago, $nombresEfectivo, true);
            if ($mov->tipo === MovimientoCaja::TIPO_INGRESO) {
                $totalIngresos += $monto;
                $ingresosPorMetodo[$mov->metodo_pago] = ($ingresosPorMetodo[$mov->metodo_pago] ?? 0.0) + $monto;
                if ($esEfectivo) {
                    $ingresosEfectivo += $monto;
                }
            } else {
                $totalEgresos += $monto;
                if ($esEfectivo) {
                    $egresosEfectivo += $monto;
                }
            }
        }

        $efectivoEsperado = round((float) $this->monto_apertura + $ingresosEfectivo - $egresosEfectivo, 2);

        return [
            'total_ingresos' => round($totalIngresos, 2),
            'total_egresos' => round($totalEgresos, 2),
            'ingresos_efectivo' => round($ingresosEfectivo, 2),
            'egresos_efectivo' => round($egresosEfectivo, 2),
            'efectivo_esperado' => $efectivoEsperado,
            'ingresos_por_metodo' => $ingresosPorMetodo,
        ];
    }

    /**
     * Registra un movimiento automático en la caja abierta del usuario (si existe).
     */
    public static function registrarMovimientoSiHayCajaAbierta(
        int $userId,
        string $tipo,
        string $metodoPago,
        string $concepto,
        float $monto,
        ?string $referenciaTipo = null,
        ?int $referenciaId = null
    ): void {
        if ($monto <= 0) {
            return;
        }

        $arqueo = self::where('user_id', $userId)
            ->where('estado', self::ESTADO_ABIERTO)
            ->latest('id')
            ->first();

        if (! $arqueo) {
            $arqueo = self::where('estado', self::ESTADO_ABIERTO)
                ->latest('id')
                ->first();
        }

        if (! $arqueo) {
            return;
        }

        MovimientoCaja::create([
            'arqueo_caja_id' => $arqueo->id,
            'user_id' => $userId,
            'tipo' => $tipo,
            'metodo_pago' => $metodoPago,
            'concepto' => $concepto,
            'monto' => $monto,
            'referencia_tipo' => $referenciaTipo,
            'referencia_id' => $referenciaId,
        ]);

        $resumen = $arqueo->resumenCalculado();
        $arqueo->update([
            'total_ingresos' => $resumen['total_ingresos'],
            'total_egresos' => $resumen['total_egresos'],
            'monto_esperado_efectivo' => $resumen['efectivo_esperado'],
        ]);
    }
}
