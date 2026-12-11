<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    /**
     * Nombre de la tabla en base de datos.
     *
     * @var string
     */
    protected $table = 'clientes';

    /**
     * Tipos de documento de identidad admitidos.
     *
     * @var array<string, string>
     */
    public const TIPOS_DOCUMENTO = [
        'DNI' => 'DNI',
        'RUC' => 'RUC',
        'CE' => 'Carnet de Extranjería',
        'PASAPORTE' => 'Pasaporte',
        'OTROS' => 'Sin Documento / Otros',
    ];

    /**
     * Departamentos disponibles.
     *
     * @var list<string>
     */
    public const DEPARTAMENTOS = [
        'Amazonas',
        'Áncash',
        'Apurímac',
        'Arequipa',
        'Ayacucho',
        'Cajamarca',
        'Callao',
        'Cusco',
        'Huancavelica',
        'Huánuco',
        'Ica',
        'Junín',
        'La Libertad',
        'Lambayeque',
        'Lima',
        'Loreto',
        'Madre de Dios',
        'Moquegua',
        'Pasco',
        'Piura',
        'Puno',
        'San Martín',
        'Tacna',
        'Tumbes',
        'Ucayali',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'tipo_documento',
        'numero_documento',
        'nombre',
        'direccion',
        'telefono',
        'departamento',
    ];
}
