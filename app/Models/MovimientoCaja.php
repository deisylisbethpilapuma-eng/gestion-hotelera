<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MovimientoCaja extends Model
{
    public const TIPO_INGRESO = 'INGRESO';
    public const TIPO_EGRESO = 'EGRESO';

    protected $table = 'movimientos_caja';

    protected $fillable = [
        'arqueo_caja_id',
        'user_id',
        'tipo',
        'metodo_pago',
        'concepto',
        'monto',
        'referencia_tipo',
        'referencia_id',
    ];

    protected function casts(): array
    {
        return [
            'monto' => 'decimal:2',
        ];
    }

    public function arqueo(): BelongsTo
    {
        return $this->belongsTo(ArqueoCaja::class, 'arqueo_caja_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
