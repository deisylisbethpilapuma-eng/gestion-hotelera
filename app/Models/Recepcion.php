<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Recepcion extends Model
{
    public const ESTADO_HOSPEDADO = 0;
    public const ESTADO_FINALIZADO = 1;
    public const ESTADO_CANCELADO = 2;

    public const TIPOS_TARIFA = [
        'Por Noche' => 'Por Noche',
        'Por Horas' => 'Por Horas',
        'Personalizado' => 'Personalizado',
    ];

    public const METODOS_PAGO = [
        'Efectivo' => 'Efectivo',
        'Yape' => 'Yape',
        'Plin' => 'Plin',
        'Tarjeta' => 'Tarjeta',
        'Transferencia' => 'Transferencia',
    ];

    protected $table = 'recepciones';

    protected $fillable = [
        'habitacion_id',
        'cliente_id',
        'user_id',
        'fecha_entrada',
        'hora_entrada',
        'fecha_salida',
        'hora_salida',
        'tipo_tarifa',
        'precio',
        'adelanto',
        'saldo',
        'es_cortesia',
        'observacion',
        'estado',
        'fecha_checkout_real',
    ];

    protected function casts(): array
    {
        return [
            'fecha_entrada' => 'date',
            'fecha_salida' => 'date',
            'precio' => 'decimal:2',
            'adelanto' => 'decimal:2',
            'saldo' => 'decimal:2',
            'es_cortesia' => 'boolean',
            'estado' => 'integer',
            'fecha_checkout_real' => 'datetime',
        ];
    }

    public function habitacion(): BelongsTo
    {
        return $this->belongsTo(Habitacion::class, 'habitacion_id');
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(RecepcionPago::class, 'recepcion_id');
    }

    public function comprobantes(): HasMany
    {
        return $this->hasMany(Comprobante::class, 'recepcion_id');
    }

    public function comprobanteEmitido(): HasOne
    {
        return $this->hasOne(Comprobante::class, 'recepcion_id')
            ->where('estado', 'EMITIDO')
            ->latestOfMany();
    }
}
