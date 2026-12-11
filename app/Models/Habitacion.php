<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Habitacion extends Model
{
    public const ESTADO_DISPONIBLE = 1;
    public const ESTADO_OCUPADO = 2;
    public const ESTADO_LIMPIEZA = 3;
    public const ESTADO_MANTENIMIENTO = 4;

    /**
     * Etiquetas y clases visuales Bootstrap/AdminLTE por estado.
     *
     * @var array<int, array<string, string>>
     */
    public const ESTADOS = [
        self::ESTADO_DISPONIBLE => [
            'nombre' => 'DISPONIBLE',
            'titulo' => 'Disponible',
            'color' => 'success',
            'icono' => 'bi-door-open',
        ],
        self::ESTADO_OCUPADO => [
            'nombre' => 'OCUPADO',
            'titulo' => 'Ocupado',
            'color' => 'danger',
            'icono' => 'bi-person-check',
        ],
        self::ESTADO_LIMPIEZA => [
            'nombre' => 'LIMPIEZA',
            'titulo' => 'Limpieza',
            'color' => 'info',
            'icono' => 'bi-stars',
        ],
        self::ESTADO_MANTENIMIENTO => [
            'nombre' => 'MANTENIMIENTO',
            'titulo' => 'Mantenimiento',
            'color' => 'secondary',
            'icono' => 'bi-tools',
        ],
    ];

    protected $table = 'habitaciones';

    protected $fillable = [
        'piso_id',
        'categoria_habitacion_id',
        'numero',
        'detalle',
        'precio_noche',
        'estado',
        'notas_estado',
    ];

    protected function casts(): array
    {
        return [
            'precio_noche' => 'decimal:2',
            'estado' => 'integer',
        ];
    }

    public function piso(): BelongsTo
    {
        return $this->belongsTo(Piso::class, 'piso_id');
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'categoria_habitacion_id');
    }

    public function recepciones(): HasMany
    {
        return $this->hasMany(Recepcion::class, 'habitacion_id');
    }

    public function recepcionActiva(): HasOne
    {
        return $this->hasOne(Recepcion::class, 'habitacion_id')
            ->where('estado', Recepcion::ESTADO_HOSPEDADO)
            ->latestOfMany();
    }

    public function reservas(): HasMany
    {
        return $this->hasMany(Reserva::class, 'habitacion_id');
    }

    public function proximaReserva(): HasOne
    {
        return $this->hasOne(Reserva::class, 'habitacion_id')
            ->whereIn('estado', [Reserva::ESTADO_PENDIENTE, Reserva::ESTADO_CONFIRMADA])
            ->where('fin_programado', '>=', now())
            ->orderBy('inicio_programado');
    }

    /**
     * Devuelve el precio por noche efectivo (propio o heredado de su categoría).
     */
    public function precioEfectivo(): float
    {
        if ($this->precio_noche !== null && (float) $this->precio_noche > 0) {
            return (float) $this->precio_noche;
        }

        return (float) ($this->categoria?->precio_noche ?? 0);
    }

    /**
     * Devuelve metadatos visuales del estado actual de la habitación.
     *
     * @return array<string, string>
     */
    public function infoEstado(): array
    {
        return self::ESTADOS[$this->estado] ?? self::ESTADOS[self::ESTADO_DISPONIBLE];
    }
}
