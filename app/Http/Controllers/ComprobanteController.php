<?php

namespace App\Http\Controllers;

use App\Models\ArqueoCaja;
use App\Models\Cliente;
use App\Models\Comprobante;
use App\Models\ComprobanteDetalle;
use App\Models\MovimientoCaja;
use App\Models\Recepcion;
use App\Models\TipoPago;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ComprobanteController extends Controller
{
    /**
     * Listado paginado y filtrable de Boletas y Notas de Venta.
     */
    public function index(Request $request): View
    {
        $porPagina = (int) $request->input('por_pagina', 10);
        if (! in_array($porPagina, [10, 25, 50, 100], true)) {
            $porPagina = 10;
        }

        $buscar = trim((string) $request->input('buscar', ''));
        $tipo = (string) ($request->input('tipo_comprobante') ?? '');
        $estado = (string) ($request->input('estado') ?? '');

        $comprobantes = Comprobante::with(['cliente', 'usuario', 'recepcion.habitacion'])
            ->when($buscar !== '', function ($q) use ($buscar) {
                $q->where(function ($sub) use ($buscar) {
                    $sub->where('serie', 'like', "%{$buscar}%")
                        ->orWhere('correlativo', 'like', "%{$buscar}%")
                        ->orWhereRaw("CONCAT(serie, '-', LPAD(correlativo, 8, '0')) LIKE ?", ["%{$buscar}%"])
                        ->orWhereHas('cliente', fn ($c) => $c->where('nombre', 'like', "%{$buscar}%")
                            ->orWhere('numero_documento', 'like', "%{$buscar}%"));
                });
            })
            ->when($tipo !== '', fn ($q) => $q->where('tipo_comprobante', $tipo))
            ->when($estado !== '', fn ($q) => $q->where('estado', $estado))
            ->latest('id')
            ->paginate($porPagina)
            ->withQueryString();

        $resumen = [
            'total_emitidos' => Comprobante::where('estado', 'EMITIDO')->count(),
            'boletas' => Comprobante::where('tipo_comprobante', 'BOLETA')->where('estado', 'EMITIDO')->count(),
            'notas_venta' => Comprobante::where('tipo_comprobante', 'NOTA_VENTA')->where('estado', 'EMITIDO')->count(),
            'monto_total_soles' => (float) Comprobante::where('estado', 'EMITIDO')
                ->where('moneda', 'PEN')
                ->sum('total'),
        ];

        return view('admin.comprobantes.index', [
            'comprobantes' => $comprobantes,
            'tipos' => Comprobante::TIPOS,
            'estados' => Comprobante::ESTADOS,
            'resumen' => $resumen,
            'porPagina' => $porPagina,
            'buscar' => $buscar,
            'tipoSeleccionado' => $tipo,
            'estadoSeleccionado' => $estado,
        ]);
    }

    /**
     * Formulario para emitir una nueva Boleta o Nota de Venta.
     */
    public function create(Request $request): View
    {
        $clientes = Cliente::orderByRaw("CASE WHEN numero_documento = '00000000' THEN 0 ELSE 1 END")
            ->orderBy('nombre')
            ->get();

        $recepciones = Recepcion::with(['habitacion', 'cliente'])
            ->latest('id')
            ->limit(25)
            ->get();

        $recepcionId = (int) $request->input('recepcion_id', 0);
        $recepcionPreseleccionada = $recepcionId > 0
            ? Recepcion::with(['habitacion', 'cliente', 'pagos'])->find($recepcionId)
            : null;

        if ($recepcionPreseleccionada && ! $recepciones->contains('id', $recepcionPreseleccionada->id)) {
            $recepciones->prepend($recepcionPreseleccionada);
        }

        return view('admin.comprobantes.create', [
            'clientes' => $clientes,
            'recepciones' => $recepciones,
            'recepcionPreseleccionada' => $recepcionPreseleccionada,
            'tipos' => Comprobante::TIPOS,
            'estados' => Comprobante::ESTADOS,
            'monedas' => Comprobante::MONEDAS,
            'metodosPago' => TipoPago::activosIndividualesParaSelect(),
            'tiposDocumento' => Cliente::TIPOS_DOCUMENTO,
            'departamentos' => Cliente::DEPARTAMENTOS,
            'siguientes' => [
                'BOLETA' => Comprobante::siguienteCorrelativo('BOLETA', 'B001'),
                'NOTA_VENTA' => Comprobante::siguienteCorrelativo('NOTA_VENTA', 'NV01'),
            ],
            'hayCajaAbierta' => ArqueoCaja::where('estado', ArqueoCaja::ESTADO_ABIERTO)->exists(),
        ]);
    }

    /**
     * Registra una Boleta o Nota de Venta y su detalle de ítems.
     */
    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validarDatos($request);

        $calculo = $this->calcularTotales($datos);
        if ($calculo === null) {
            return back()->withInput()->with('error', 'Agrega al menos un ítem válido con descripción y precio mayor o igual a cero.');
        }

        $comprobante = DB::transaction(function () use ($request, $datos, $calculo): Comprobante {
            $afectarCaja = $request->boolean('afectar_caja');

            $comprobante = Comprobante::create([
                'tipo_comprobante' => $datos['tipo_comprobante'],
                'serie' => mb_strtoupper(trim($datos['serie']), 'UTF-8'),
                'correlativo' => (int) $datos['correlativo'],
                'cliente_id' => $datos['cliente_id'],
                'recepcion_id' => $datos['recepcion_id'] ?? null,
                'user_id' => Auth::id(),
                'fecha_emision' => $datos['fecha_emision'],
                'moneda' => $datos['moneda'],
                'metodo_pago' => $datos['metodo_pago'],
                'afectar_caja' => $afectarCaja,
                'op_gravadas' => $calculo['op_gravadas'],
                'igv' => $calculo['igv'],
                'total' => $calculo['total'],
                'estado' => $datos['estado'],
                'observacion' => filled($datos['observacion'] ?? null) ? trim($datos['observacion']) : null,
            ]);

            foreach ($calculo['detalles'] as $det) {
                ComprobanteDetalle::create([
                    'comprobante_id' => $comprobante->id,
                    'descripcion' => $det['descripcion'],
                    'cantidad' => $det['cantidad'],
                    'precio_unitario' => $det['precio_unitario'],
                    'subtotal' => $det['subtotal'],
                ]);
            }

            if ($afectarCaja && $datos['estado'] !== 'ANULADO' && $calculo['total'] > 0 && $datos['moneda'] === 'PEN') {
                ArqueoCaja::registrarMovimientoSiHayCajaAbierta(
                    (int) Auth::id(),
                    MovimientoCaja::TIPO_INGRESO,
                    $datos['metodo_pago'],
                    "Comprobante {$comprobante->numeroCompleto()}",
                    $calculo['total'],
                    'comprobante',
                    $comprobante->id
                );
            }

            return $comprobante;
        });

        return redirect()
            ->route('admin.comprobantes.show', $comprobante)
            ->with('success', "Comprobante {$comprobante->numeroCompleto()} registrado correctamente.");
    }

    /**
     * Vista de detalle / formato imprimible de la Boleta o Nota de Venta.
     */
    public function show(Request $request, Comprobante $comprobante): View
    {
        $comprobante->load(['cliente', 'usuario', 'recepcion.habitacion', 'recepcion.pagos', 'detalles']);

        return view('admin.comprobantes.show', [
            'comprobante' => $comprobante,
            'tipos' => Comprobante::TIPOS,
            'estados' => Comprobante::ESTADOS,
            'autoImprimir' => $request->boolean('imprimir'),
        ]);
    }

    /**
     * Formulario de edición de la Boleta o Nota de Venta.
     */
    public function edit(Comprobante $comprobante): View
    {
        $comprobante->load('detalles');

        $clientes = Cliente::orderByRaw("CASE WHEN numero_documento = '00000000' THEN 0 ELSE 1 END")
            ->orderBy('nombre')
            ->get();

        $recepciones = Recepcion::with(['habitacion', 'cliente'])
            ->latest('id')
            ->limit(25)
            ->get();

        return view('admin.comprobantes.edit', [
            'comprobante' => $comprobante,
            'clientes' => $clientes,
            'recepciones' => $recepciones,
            'tipos' => Comprobante::TIPOS,
            'estados' => Comprobante::ESTADOS,
            'monedas' => Comprobante::MONEDAS,
            'metodosPago' => TipoPago::activosIndividualesParaSelect(),
            'tiposDocumento' => Cliente::TIPOS_DOCUMENTO,
            'departamentos' => Cliente::DEPARTAMENTOS,
        ]);
    }

    /**
     * Actualiza el comprobante y recalcula sus detalles.
     */
    public function update(Request $request, Comprobante $comprobante): RedirectResponse
    {
        $datos = $this->validarDatos($request, $comprobante->id);

        $calculo = $this->calcularTotales($datos);
        if ($calculo === null) {
            return back()->withInput()->with('error', 'Agrega al menos un ítem válido con descripción y precio mayor o igual a cero.');
        }

        DB::transaction(function () use ($comprobante, $datos, $calculo): void {
            $comprobante->update([
                'tipo_comprobante' => $datos['tipo_comprobante'],
                'serie' => mb_strtoupper(trim($datos['serie']), 'UTF-8'),
                'correlativo' => (int) $datos['correlativo'],
                'cliente_id' => $datos['cliente_id'],
                'recepcion_id' => $datos['recepcion_id'] ?? null,
                'fecha_emision' => $datos['fecha_emision'],
                'moneda' => $datos['moneda'],
                'metodo_pago' => $datos['metodo_pago'],
                'op_gravadas' => $calculo['op_gravadas'],
                'igv' => $calculo['igv'],
                'total' => $calculo['total'],
                'estado' => $datos['estado'],
                'observacion' => filled($datos['observacion'] ?? null) ? trim($datos['observacion']) : null,
            ]);

            $comprobante->detalles()->delete();
            foreach ($calculo['detalles'] as $det) {
                ComprobanteDetalle::create([
                    'comprobante_id' => $comprobante->id,
                    'descripcion' => $det['descripcion'],
                    'cantidad' => $det['cantidad'],
                    'precio_unitario' => $det['precio_unitario'],
                    'subtotal' => $det['subtotal'],
                ]);
            }
        });

        return redirect()
            ->route('admin.comprobantes.show', $comprobante)
            ->with('success', "Comprobante {$comprobante->numeroCompleto()} actualizado correctamente.");
    }

    /**
     * Cambia el estado del comprobante (Emitido / Anulado).
     */
    public function cambiarEstado(Request $request, Comprobante $comprobante): RedirectResponse
    {
        $datos = $request->validate([
            'estado' => ['required', Rule::in(array_keys(Comprobante::ESTADOS))],
        ]);

        $comprobante->update([
            'estado' => $datos['estado'],
        ]);

        $etiqueta = Comprobante::ESTADOS[$datos['estado']] ?? $datos['estado'];

        return redirect()
            ->route('admin.comprobantes.show', $comprobante)
            ->with('success', "Estado del comprobante actualizado a: {$etiqueta}.");
    }

    /**
     * Elimina el comprobante seleccionado.
     */
    public function destroy(Comprobante $comprobante): RedirectResponse
    {
        $numero = $comprobante->numeroCompleto();
        $comprobante->delete();

        return redirect()
            ->route('admin.comprobantes.index')
            ->with('success', "Comprobante {$numero} eliminado correctamente.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validarDatos(Request $request, ?int $ignoreId = null): array
    {
        $tipo = (string) $request->input('tipo_comprobante', 'BOLETA');
        $serie = mb_strtoupper(trim((string) $request->input('serie', '')), 'UTF-8');

        return $request->validate([
            'tipo_comprobante' => ['required', Rule::in(array_keys(Comprobante::TIPOS))],
            'serie' => ['required', 'string', 'max:10'],
            'correlativo' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('comprobantes', 'correlativo')
                    ->where(fn ($q) => $q->where('tipo_comprobante', $tipo)->where('serie', $serie))
                    ->ignore($ignoreId),
            ],
            'cliente_id' => ['required', 'exists:clientes,id'],
            'recepcion_id' => ['nullable', 'exists:recepciones,id'],
            'fecha_emision' => ['required', 'date'],
            'moneda' => ['required', Rule::in(array_keys(Comprobante::MONEDAS))],
            'metodo_pago' => ['required', Rule::in(array_keys(TipoPago::activosIndividualesParaSelect()))],
            'estado' => ['required', Rule::in(array_keys(Comprobante::ESTADOS))],
            'observacion' => ['nullable', 'string', 'max:1000'],
            'descripcion' => ['required', 'array', 'min:1'],
            'descripcion.*' => ['required', 'string', 'max:255'],
            'cantidad' => ['required', 'array', 'min:1'],
            'cantidad.*' => ['required', 'numeric', 'min:0.01'],
            'precio_unitario' => ['required', 'array', 'min:1'],
            'precio_unitario.*' => ['required', 'numeric', 'min:0'],
        ], [
            'tipo_comprobante.required' => 'Selecciona el tipo de comprobante.',
            'serie.required' => 'Ingresa la serie (ej. B001 o NV01).',
            'correlativo.required' => 'Ingresa el número correlativo.',
            'correlativo.unique' => 'Ya existe un comprobante con esa misma serie y correlativo.',
            'cliente_id.required' => 'Selecciona un cliente.',
            'fecha_emision.required' => 'Ingresa la fecha de emisión.',
            'descripcion.required' => 'Agrega al menos un ítem al comprobante.',
            'descripcion.*.required' => 'Cada ítem debe tener una descripción.',
            'cantidad.*.min' => 'La cantidad de cada ítem debe ser mayor a cero.',
        ]);
    }

    /**
     * @param array<string, mixed> $datos
     * @return array{detalles: array<int, array<string, mixed>>, op_gravadas: float, igv: float, total: float}|null
     */
    private function calcularTotales(array $datos): ?array
    {
        $descripciones = $datos['descripcion'] ?? [];
        $cantidades = $datos['cantidad'] ?? [];
        $precios = $datos['precio_unitario'] ?? [];

        $detalles = [];
        $total = 0.0;

        foreach ($descripciones as $idx => $desc) {
            $texto = trim((string) $desc);
            $cant = round((float) ($cantidades[$idx] ?? 0), 2);
            $pu = round((float) ($precios[$idx] ?? 0), 2);

            if ($texto === '' || $cant <= 0) {
                continue;
            }

            $subtotal = round($cant * $pu, 2);
            $detalles[] = [
                'descripcion' => $texto,
                'cantidad' => $cant,
                'precio_unitario' => $pu,
                'subtotal' => $subtotal,
            ];
            $total += $subtotal;
        }

        if (empty($detalles)) {
            return null;
        }

        $total = round($total, 2);
        $opGravadas = round($total / 1.18, 2);
        $igv = round($total - $opGravadas, 2);

        return [
            'detalles' => $detalles,
            'op_gravadas' => $opGravadas,
            'igv' => $igv,
            'total' => $total,
        ];
    }
}
