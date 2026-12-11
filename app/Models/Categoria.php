<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categoria extends Model
{
    protected $table = 'categorias_habitacion';

    protected $fillable = [
        'nombre',
        'descripcion',
        'precio_noche',
        'capacidad',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'precio_noche' => 'decimal:2',
            'capacidad' => 'integer',
            'activo' => 'boolean',
        ];
    }

    public function habitaciones(): HasMany
    {
        return $this->hasMany(Habitacion::class, 'categoria_habitacion_id');
    }
}
