<?php

namespace App\Http\Controllers;

use App\Models\ArqueoCaja;
use App\Models\Cliente;
use App\Models\Habitacion;
use App\Models\MovimientoCaja;
use App\Models\Piso;
use App\Models\Recepcion;
use App\Models\RecepcionPago;
use App\Models\TipoPago;
use App\Services\DisponibilidadService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RecepcionController extends Controller
{
    /**
     * Tablero principal de Recepción & Ocupación por pisos y estados.
     */
    public function index(Request $request): View
    {
        $pisos = Piso::where('activo', true)->orderBy('id')->get();
        $pisoActivoId = (int) $request->input('piso', $pisos->first()?->id ?? 0);
        $estadoFiltro = $request->input('estado', '');

        $habitaciones = Habitacion::with(['piso', 'categoria', 'recepcionActiva.cliente', 'recepcionActiva.pagos', 'proximaReserva.cliente'])
            ->orderBy('piso_id')
            ->orderBy('numero')
            ->get();

        $conteosEstado = [
            Habitacion::ESTADO_DISPONIBLE => $habitaciones->where('estado', Habitacion::ESTADO_DISPONIBLE)->count(),
            Habitacion::ESTADO_OCUPADO => $habitaciones->where('estado', Habitacion::ESTADO_OCUPADO)->count(),
            Habitacion::ESTADO_LIMPIEZA => $habitaciones->where('estado', Habitacion::ESTADO_LIMPIEZA)->count(),
            Habitacion::ESTADO_MANTENIMIENTO => $habitaciones->where('estado', Habitacion::ESTADO_MANTENIMIENTO)->count(),
        ];

        $clientes = Cliente::orderByRaw("CASE WHEN numero_documento = '00000000' THEN 0 ELSE 1 END")
            ->orderBy('nombre')
            ->get();

        return view('admin.recepciones.index', [
            'pisos' => $pisos,
            'pisoActivoId' => $pisoActivoId,
            'estadoFiltro' => $estadoFiltro,
            'habitaciones' => $habitaciones,
            'conteosEstado' => $conteosEstado,
            'estados' => Habitacion::ESTADOS,
            'clientes' => $clientes,
            'tiposTarifa' => Recepcion::TIPOS_TARIFA,
            'metodosPago' => TipoPago::activosParaSelect(),
            'metodosIndividuales' => TipoPago::activosIndividualesParaSelect(),
            'metodosMixtoKeys' => TipoPago::where('activo', true)->where('categoria', 'MIXTO')->pluck('nombre')->values()->all(),
            'tiposDocumento' => Cliente::TIPOS_DOCUMENTO,
            'departamentos' => Cliente::DEPARTAMENTOS,
        ]);
    }

    /**
     * Registra un Check-In / Reservación y ocupa la habitación.
     */
    public function checkin(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'habitacion_id' => ['required', 'exists:habitaciones,id'],
            'cliente_id' => ['required', 'exists:clientes,id'],
            'fecha_entrada' => ['required', 'date'],
            'hora_entrada' => ['required'],
            'fecha_salida' => ['required', 'date', 'after_or_equal:fecha_entrada'],
            'hora_salida' => ['required'],
            'tipo_tarifa' => ['required', Rule::in(array_keys(Recepcion::TIPOS_TARIFA))],
            'precio' => ['required', 'numeric', 'min:0'],
            'es_cortesia' => ['nullable', 'boolean'],
            'observacion' => ['nullable', 'string', 'max:1000'],
            'metodos_pago' => ['nullable', 'array'],
            'metodos_pago.*' => ['required_with:montos.*', Rule::in(array_keys(TipoPago::activosIndividualesParaSelect()))],
            'montos' => ['nullable', 'array'],
            'montos.*' => ['nullable', 'numeric', 'min:0'],
        ], [
            'habitacion_id.required' => 'Selecciona una habitación válida.',
            'cliente_id.required' => 'Selecciona un cliente o huésped.',
            'fecha_entrada.required' => 'Ingresa la fecha de entrada.',
            'fecha_salida.required' => 'Ingresa la fecha de salida.',
            'fecha_salida.after_or_equal' => 'La fecha de salida no puede ser anterior a la de entrada.',
            'precio.required' => 'Ingresa el precio de la estadía.',
        ]);

        $habitacion = Habitacion::findOrFail($datos['habitacion_id']);

        if ($habitacion->estado !== Habitacion::ESTADO_DISPONIBLE) {
            return redirect()
                ->route('admin.recepcion.index', ['piso' => $habitacion->piso_id])
                ->with('error', "La habitación {$habitacion->numero} ya no se encuentra disponible.");
        }

        $inicio = Carbon::parse($datos['fecha_entrada'] . ' ' . $datos['hora_entrada']);
        $fin = Carbon::parse($datos['fecha_salida'] . ' ' . $datos['hora_salida']);

        if ($fin->lessThanOrEqualTo($inicio)) {
            return redirect()
                ->route('admin.recepcion.index', ['piso' => $habitacion->piso_id])
                ->with('error', 'La fecha y hora de salida debe ser posterior a la fecha y hora de entrada.');
        }

        $esCortesia = $request->boolean('es_cortesia');
        $precio = $esCortesia ? 0.0 : round((float) $datos['precio'], 2);

        $metodos = $datos['metodos_pago'] ?? [];
        $montos = $datos['montos'] ?? [];
        $pagosValidos = [];
        $adelantoTotal = 0.0;

        if (! $esCortesia) {
            foreach ($metodos as $idx => $metodo) {
                $monto = round((float) ($montos[$idx] ?? 0), 2);
                if ($monto > 0) {
                    $pagosValidos[] = [
                        'metodo_pago' => $metodo,
                        'monto' => $monto,
                    ];
                    $adelantoTotal += $monto;
                }
            }
        }

        if ($adelantoTotal > $precio) {
            return redirect()
                ->route('admin.recepcion.index', ['piso' => $habitacion->piso_id])
                ->with('error', 'La suma del adelanto no puede superar el precio total.');
        }

        $errorCruce = DB::transaction(function () use ($datos, $habitacion, $inicio, $fin, $esCortesia, $precio, $adelantoTotal, $pagosValidos) {
            $habBloqueada = Habitacion::where('id', $habitacion->id)->lockForUpdate()->firstOrFail();

            if ($habBloqueada->estado !== Habitacion::ESTADO_DISPONIBLE) {
                return "La habitación {$habBloqueada->numero} ya no se encuentra disponible.";
            }

            $mensajeCruce = app(DisponibilidadService::class)->verificarCruce(
                $habBloqueada->id,
                $inicio,
                $fin
            );

            if ($mensajeCruce !== null) {
                return $mensajeCruce;
            }

            $recepcion = Recepcion::create([
                'habitacion_id' => $habBloqueada->id,
                'cliente_id' => $datos['cliente_id'],
                'user_id' => Auth::id(),
                'fecha_entrada' => $datos['fecha_entrada'],
                'hora_entrada' => $datos['hora_entrada'],
                'fecha_salida' => $datos['fecha_salida'],
                'hora_salida' => $datos['hora_salida'],
                'tipo_tarifa' => $datos['tipo_tarifa'],
                'precio' => $precio,
                'adelanto' => $adelantoTotal,
                'saldo' => max(0, round($precio - $adelantoTotal, 2)),
                'es_cortesia' => $esCortesia,
                'observacion' => filled($datos['observacion'] ?? null) ? trim($datos['observacion']) : null,
                'estado' => Recepcion::ESTADO_HOSPEDADO,
            ]);

            foreach ($pagosValidos as $pago) {
                RecepcionPago::create([
                    'recepcion_id' => $recepcion->id,
                    'metodo_pago' => $pago['metodo_pago'],
                    'monto' => $pago['monto'],
                ]);

                ArqueoCaja::registrarMovimientoSiHayCajaAbierta(
                    (int) Auth::id(),
                    MovimientoCaja::TIPO_INGRESO,
                    $pago['metodo_pago'],
                    "Check-In Hab. {$habBloqueada->numero} (Recepción #{$recepcion->id})",
                    (float) $pago['monto'],
                    'recepcion',
                    $recepcion->id
                );
            }

            $habBloqueada->update([
                'estado' => Habitacion::ESTADO_OCUPADO,
                'notas_estado' => null,
            ]);

            return null;
        });

        if ($errorCruce !== null) {
            return redirect()
                ->route('admin.recepcion.index', ['piso' => $habitacion->piso_id])
                ->with('error', $errorCruce);
        }

        return redirect()
            ->route('admin.recepcion.index', ['piso' => $habitacion->piso_id])
            ->with('success', "Check-In registrado correctamente en la habitación {$habitacion->numero}.");
    }

    /**
     * Finaliza el hospedaje (Check-Out) y pasa la habitación a Limpieza o Disponible.
     */
    public function checkout(Request $request, Recepcion $recepcion): RedirectResponse
    {
        if ($recepcion->estado !== Recepcion::ESTADO_HOSPEDADO) {
            return redirect()
                ->route('admin.recepcion.index')
                ->with('error', 'Esta recepción ya fue finalizada.');
        }

        $metodosActivos = TipoPago::activosParaSelect();
        $metodosIndividuales = TipoPago::activosIndividualesParaSelect();
        $metodosMixto = TipoPago::where('activo', true)->where('categoria', 'MIXTO')->pluck('nombre')->all();

        $datos = $request->validate([
            'metodo_pago_saldo' => ['nullable', Rule::in(array_keys($metodosActivos))],
            'monto_saldo' => ['nullable', 'numeric', 'min:0'],
            'metodos_pago_saldo' => ['nullable', 'array'],
            'metodos_pago_saldo.*' => ['required_with:montos_saldo.*', Rule::in(array_keys($metodosIndividuales))],
            'montos_saldo' => ['nullable', 'array'],
            'montos_saldo.*' => ['nullable', 'numeric', 'min:0'],
            'estado_posterior' => ['required', Rule::in([Habitacion::ESTADO_LIMPIEZA, Habitacion::ESTADO_DISPONIBLE])],
            'observacion_salida' => ['nullable', 'string', 'max:500'],
        ]);

        $habitacion = $recepcion->habitacion;
        $metodoPrincipal = (string) ($datos['metodo_pago_saldo'] ?? '');
        $esPagoMixto = in_array($metodoPrincipal, $metodosMixto, true)
            || mb_strtolower($metodoPrincipal, 'UTF-8') === 'pago mixto';

        $pagosCheckout = [];
        $montoSaldo = 0.0;

        if ($esPagoMixto) {
            $subMetodos = $datos['metodos_pago_saldo'] ?? [];
            $subMontos = $datos['montos_saldo'] ?? [];

            foreach ($subMetodos as $idx => $subMetodo) {
                $subMonto = round((float) ($subMontos[$idx] ?? 0), 2);
                if ($subMonto > 0 && $subMetodo !== '') {
                    $pagosCheckout[] = [
                        'metodo_pago' => $subMetodo,
                        'monto' => $subMonto,
                    ];
                    $montoSaldo += $subMonto;
                }
            }
            $montoSaldo = round($montoSaldo, 2);
        } else {
            $montoSaldo = round((float) ($datos['monto_saldo'] ?? 0), 2);
            if ($montoSaldo > 0 && $metodoPrincipal !== '') {
                $pagosCheckout[] = [
                    'metodo_pago' => $metodoPrincipal,
                    'monto' => $montoSaldo,
                ];
            }
        }

        $estadoPosterior = (int) $datos['estado_posterior'];

        DB::transaction(function () use ($recepcion, $habitacion, $datos, $pagosCheckout, $montoSaldo, $estadoPosterior): void {
            foreach ($pagosCheckout as $pagoCo) {
                RecepcionPago::create([
                    'recepcion_id' => $recepcion->id,
                    'metodo_pago' => $pagoCo['metodo_pago'],
                    'monto' => $pagoCo['monto'],
                    'referencia' => 'Pago en Check-Out',
                ]);

                ArqueoCaja::registrarMovimientoSiHayCajaAbierta(
                    (int) Auth::id(),
                    MovimientoCaja::TIPO_INGRESO,
                    $pagoCo['metodo_pago'],
                    "Check-Out Saldo Hab. {$habitacion->numero} (Recepción #{$recepcion->id})",
                    $pagoCo['monto'],
                    'recepcion',
                    $recepcion->id
                );
            }

            $nuevoAdelanto = round((float) $recepcion->adelanto + $montoSaldo, 2);
            $nuevoSaldo = max(0, round((float) $recepcion->precio - $nuevoAdelanto, 2));

            $observacionFinal = $recepcion->observacion;
            if (filled($datos['observacion_salida'] ?? null)) {
                $observacionFinal = trim(($observacionFinal ? $observacionFinal . ' | ' : '') . 'Salida: ' . trim($datos['observacion_salida']));
            }

            $recepcion->update([
                'adelanto' => $nuevoAdelanto,
                'saldo' => $nuevoSaldo,
                'estado' => Recepcion::ESTADO_FINALIZADO,
                'fecha_checkout_real' => now(),
                'observacion' => $observacionFinal,
            ]);

            $habitacion->update([
                'estado' => $estadoPosterior,
                'notas_estado' => $estadoPosterior === Habitacion::ESTADO_LIMPIEZA ? 'En proceso de desinfección' : null,
            ]);
        });

        return redirect()
            ->route('admin.recepcion.index', ['piso' => $habitacion->piso_id])
            ->with('success', "Check-Out completado para la habitación {$habitacion->numero}.");
    }

    /**
     * Marca una habitación en limpieza como disponible nuevamente.
     */
    public function terminarLimpieza(Habitacion $habitacion): RedirectResponse
    {
        $habitacion->update([
            'estado' => Habitacion::ESTADO_DISPONIBLE,
            'notas_estado' => null,
        ]);

        return redirect()
            ->route('admin.recepcion.index', ['piso' => $habitacion->piso_id])
            ->with('success', "Limpieza finalizada. Habitación {$habitacion->numero} habilitada como Disponible.");
    }

    /**
     * Cambia el estado operativo (Limpieza / Mantenimiento / Disponible) de una habitación no ocupada.
     */
    public function cambiarEstado(Request $request, Habitacion $habitacion): RedirectResponse
    {
        if ($habitacion->estado === Habitacion::ESTADO_OCUPADO) {
            return redirect()
                ->route('admin.recepcion.index', ['piso' => $habitacion->piso_id])
                ->with('error', 'No se puede cambiar el estado manualmente mientras la habitación esté ocupada.');
        }

        $datos = $request->validate([
            'estado' => ['required', Rule::in([
                Habitacion::ESTADO_DISPONIBLE,
                Habitacion::ESTADO_LIMPIEZA,
                Habitacion::ESTADO_MANTENIMIENTO,
            ])],
            'notas_estado' => ['nullable', 'string', 'max:255'],
        ]);

        $nuevoEstado = (int) $datos['estado'];
        $notaDefault = match ($nuevoEstado) {
            Habitacion::ESTADO_LIMPIEZA => 'En proceso de desinfección',
            Habitacion::ESTADO_MANTENIMIENTO => 'En revisión técnica',
            default => null,
        };

        $habitacion->update([
            'estado' => $nuevoEstado,
            'notas_estado' => filled($datos['notas_estado'] ?? null) ? trim($datos['notas_estado']) : $notaDefault,
        ]);

        return redirect()
            ->route('admin.recepcion.index', ['piso' => $habitacion->piso_id])
            ->with('success', "Estado de la habitación {$habitacion->numero} actualizado.");
    }

    /**
     * Historial / Gestión de Reservas y Hospedajes.
     */
    public function reservas(Request $request): View
    {
        $buscar = trim((string) $request->input('buscar', ''));
        $estado = $request->input('estado');

        $recepciones = Recepcion::with(['habitacion.piso', 'habitacion.categoria', 'cliente', 'usuario', 'comprobanteEmitido'])
            ->when($buscar !== '', function ($q) use ($buscar) {
                $q->whereHas('cliente', fn ($c) => $c->where('nombre', 'like', "%{$buscar}%")->orWhere('numero_documento', 'like', "%{$buscar}%"))
                    ->orWhereHas('habitacion', fn ($h) => $h->where('numero', 'like', "%{$buscar}%"));
            })
            ->when(filled($estado), fn ($q) => $q->where('estado', (int) $estado))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $estado = (string) ($estado ?? '');
        return view('admin.recepciones.lista', compact('recepciones', 'buscar', 'estado'));
    }

    /**
     * Detalle completo de una recepción / hospedaje.
     */
    public function show(Recepcion $recepcion): View
    {
        $recepcion->load(['habitacion.piso', 'habitacion.categoria', 'cliente', 'usuario', 'pagos']);

        return view('admin.recepciones.show', compact('recepcion'));
    }
}
