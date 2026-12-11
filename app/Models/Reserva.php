<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reserva extends Model
{
    public const ESTADO_PENDIENTE = 'PENDIENTE';
    public const ESTADO_CONFIRMADA = 'CONFIRMADA';
    public const ESTADO_CHECKIN = 'CHECKIN';
    public const ESTADO_CANCELADA = 'CANCELADA';
    public const ESTADO_NO_SHOW = 'NO_SHOW';

    public const ESTADOS = [
        self::ESTADO_CONFIRMADA => ['titulo' => 'Confirmada', 'color' => 'primary'],
        self::ESTADO_PENDIENTE => ['titulo' => 'Pendiente', 'color' => 'warning'],
        self::ESTADO_CHECKIN => ['titulo' => 'Check-In Realizado', 'color' => 'success'],
        self::ESTADO_CANCELADA => ['titulo' => 'Cancelada', 'color' => 'secondary'],
        self::ESTADO_NO_SHOW => ['titulo' => 'No se presentó', 'color' => 'dark'],
    ];

    public const PALETA_COLORES = [
        '#dbeafe',
        '#fef3c7',
        '#dcfce7',
        '#fce7f3',
        '#ede9fe',
        '#ffedd5',
        '#cffafe',
        '#f1f5f9',
    ];

    protected $table = 'reservas';

    protected $fillable = [
        'habitacion_id',
        'cliente_id',
        'user_id',
        'recepcion_id',
        'fecha_entrada',
        'hora_entrada',
        'fecha_salida',
        'hora_salida',
        'inicio_programado',
        'fin_programado',
        'tipo_tarifa',
        'precio_estimado',
        'adelanto',
        'color',
        'estado',
        'observacion',
    ];

    protected function casts(): array
    {
        return [
            'fecha_entrada' => 'date',
            'fecha_salida' => 'date',
            'inicio_programado' => 'datetime',
            'fin_programado' => 'datetime',
            'precio_estimado' => 'decimal:2',
            'adelanto' => 'decimal:2',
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

    public function recepcion(): BelongsTo
    {
        return $this->belongsTo(Recepcion::class, 'recepcion_id');
    }

    public function estaActiva(): bool
    {
        return in_array($this->estado, [self::ESTADO_PENDIENTE, self::ESTADO_CONFIRMADA], true);
    }

    public static function colorParaCliente(int $clienteId): string
    {
        return self::PALETA_COLORES[$clienteId % count(self::PALETA_COLORES)];
    }
}
