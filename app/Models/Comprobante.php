<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Comprobante extends Model
{
    public const TIPOS = [
        'BOLETA' => [
            'codigo' => '03',
            'nombre' => 'Boleta de Venta',
            'serie' => 'B001',
        ],
        'NOTA_VENTA' => [
            'codigo' => 'NV',
            'nombre' => 'Nota de Venta',
            'serie' => 'NV01',
        ],
    ];

    public const ESTADOS = [
        'EMITIDO' => 'Emitido',
        'ANULADO' => 'Anulado',
    ];

    public const MONEDAS = [
        'PEN' => 'Soles (S/)',
        'USD' => 'Dólares (US$)',
    ];

    protected $table = 'comprobantes';

    protected $fillable = [
        'tipo_comprobante',
        'serie',
        'correlativo',
        'cliente_id',
        'recepcion_id',
        'user_id',
        'fecha_emision',
        'moneda',
        'metodo_pago',
        'afectar_caja',
        'op_gravadas',
        'igv',
        'total',
        'estado',
        'observacion',
    ];

    protected function casts(): array
    {
        return [
            'fecha_emision' => 'date',
            'correlativo' => 'integer',
            'afectar_caja' => 'boolean',
            'op_gravadas' => 'decimal:2',
            'igv' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function recepcion(): BelongsTo
    {
        return $this->belongsTo(Recepcion::class, 'recepcion_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(ComprobanteDetalle::class, 'comprobante_id');
    }

    public function numeroCompleto(): string
    {
        return $this->serie . '-' . str_pad((string) $this->correlativo, 8, '0', STR_PAD_LEFT);
    }

    public function simboloMoneda(): string
    {
        return $this->moneda === 'USD' ? 'US$' : 'S/';
    }

    /**
     * Convierte el monto total a letras en español estilo comprobante (ej. CUARENTA Y CINCO Con 00/100 Soles).
     */
    public function montoEnLetras(): string
    {
        $total = round((float) $this->total, 2);
        $entero = (int) floor($total);
        $centavos = str_pad((string) round(($total - $entero) * 100), 2, '0', STR_PAD_LEFT);
        $monedaTexto = $this->moneda === 'USD' ? 'Dólares' : 'Soles';

        $letras = $entero === 0 ? 'CERO' : trim(self::enteroALetras($entero));

        return "{$letras} Con {$centavos}/100 {$monedaTexto}";
    }

    private static function enteroALetras(int $numero): string
    {
        $unidades = ['', 'UNO', 'DOS', 'TRES', 'CUATRO', 'CINCO', 'SEIS', 'SIETE', 'OCHO', 'NUEVE', 'DIEZ', 'ONCE', 'DOCE', 'TRECE', 'CATORCE', 'QUINCE', 'DIECISÉIS', 'DIECISIETE', 'DIECIOCHO', 'DIECINUEVE', 'VEINTE'];
        $decenas = ['', '', 'VEINTI', 'TREINTA', 'CUARENTA', 'CINCUENTA', 'SESENTA', 'SETENTA', 'OCHENTA', 'NOVENTA'];
        $centenas = ['', 'CIENTO', 'DOSCIENTOS', 'TRESCIENTOS', 'CUATROCIENTOS', 'QUINIENTOS', 'SEISCIENTOS', 'SETECIENTOS', 'OCHOCIENTOS', 'NOVECIENTOS'];

        if ($numero <= 20) {
            return $unidades[$numero];
        }

        if ($numero < 100) {
            $d = intdiv($numero, 10);
            $u = $numero % 10;
            if ($d === 2) {
                return 'VEINTI' . $unidades[$u];
            }
            return $decenas[$d] . ($u > 0 ? ' Y ' . $unidades[$u] : '');
        }

        if ($numero === 100) {
            return 'CIEN';
        }

        if ($numero < 1000) {
            $c = intdiv($numero, 100);
            $resto = $numero % 100;
            return $centenas[$c] . ($resto > 0 ? ' ' . self::enteroALetras($resto) : '');
        }

        if ($numero < 1000000) {
            $m = intdiv($numero, 1000);
            $resto = $numero % 1000;
            $pref = $m === 1 ? 'MIL' : self::apocoparUno(self::enteroALetras($m)) . ' MIL';
            return $pref . ($resto > 0 ? ' ' . self::enteroALetras($resto) : '');
        }

        $millones = intdiv($numero, 1000000);
        $resto = $numero % 1000000;
        $pref = $millones === 1 ? 'UN MILLÓN' : self::apocoparUno(self::enteroALetras($millones)) . ' MILLONES';
        return $pref . ($resto > 0 ? ' ' . self::enteroALetras($resto) : '');
    }

    private static function apocoparUno(string $texto): string
    {
        return preg_replace('/\bUNO$/u', 'UN', $texto) ?? $texto;
    }

    public static function siguienteCorrelativo(string $tipo, string $serie): int
    {
        $max = self::where('tipo_comprobante', $tipo)
            ->where('serie', $serie)
            ->max('correlativo');

        return ((int) $max) + 1;
    }
}
