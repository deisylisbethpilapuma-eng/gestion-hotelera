<?php

namespace App\Http\Controllers;

use App\Models\ArqueoCaja;
use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\Habitacion;
use App\Models\MovimientoCaja;
use App\Models\Piso;
use App\Models\Recepcion;
use App\Models\RecepcionPago;
use App\Models\Reserva;
use App\Services\DisponibilidadService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReservaController extends Controller
{
    public function __construct(
        private readonly DisponibilidadService $disponibilidadService
    ) {}

    /**
     * Cuadro de Distribución Mensual / Calendario de Ocupación de Habitaciones.
     */
    public function calendario(Request $request): View
    {
        $mesParam = (string) $request->input('mes', now()->format('Y-m'));
        try {
            $fechaMes = Carbon::createFromFormat('Y-m', $mesParam)->startOfMonth();
        } catch (\Throwable) {
            $fechaMes = now()->startOfMonth();
        }

        $inicioMes = $fechaMes->copy()->startOfMonth();
        $finMes = $fechaMes->copy()->endOfMonth();

        $pisoId = $request->input('piso_id');
        $categoriaId = $request->input('categoria_id');
        $buscar = trim((string) $request->input('buscar', ''));

        $habitaciones = Habitacion::with(['piso', 'categoria'])
            ->when(filled($pisoId), fn ($q) => $q->where('piso_id', (int) $pisoId))
            ->when(filled($categoriaId), fn ($q) => $q->where('categoria_habitacion_id', (int) $categoriaId))
            ->orderBy('piso_id')
            ->orderBy('numero')
            ->get();

        // Días del mes para las columnas del cuadro
        $diasMes = [];
        $mesesCortos = [1 => 'Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
        $diasCortos = ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'];

        for ($d = $inicioMes->copy(); $d->lte($finMes); $d->addDay()) {
            $diasMes[] = [
                'fecha' => $d->format('Y-m-d'),
                'etiqueta' => $d->format('d') . '-' . $mesesCortos[(int) $d->format('n')],
                'diaSemana' => $diasCortos[(int) $d->format('w')],
                'esHoy' => $d->isToday(),
            ];
        }

        // Reservas activas que intersectan el mes
        $reservas = Reserva::with('cliente')
            ->whereIn('estado', [Reserva::ESTADO_PENDIENTE, Reserva::ESTADO_CONFIRMADA])
            ->where('fecha_entrada', '<=', $finMes->format('Y-m-d'))
            ->where('fecha_salida', '>=', $inicioMes->format('Y-m-d'))
            ->get();

        // Recepciones (hospedajes activos o finalizados en el mes)
        $recepciones = Recepcion::with('cliente')
            ->whereIn('estado', [Recepcion::ESTADO_HOSPEDADO, Recepcion::ESTADO_FINALIZADO])
            ->where('fecha_entrada', '<=', $finMes->format('Y-m-d'))
            ->where('fecha_salida', '>=', $inicioMes->format('Y-m-d'))
            ->get();

        // Construir matriz [habitacion_id][fecha] => bloque ocupante
        $matriz = [];

        $asignarRango = function (
            int $habId,
            Carbon $entrada,
            Carbon $salida,
            array $bloque
        ) use (&$matriz, $inicioMes, $finMes, $buscar): void {
            if ($buscar !== '' && stripos($bloque['cliente'] . ' ' . ($bloque['habitacion'] ?? ''), $buscar) === false) {
                return;
            }

            $esMismoDia = $entrada->isSameDay($salida);
            $cursor = $entrada->copy()->max($inicioMes);
            $limite = $esMismoDia
                ? $salida->copy()->min($finMes)
                : $salida->copy()->subDay()->min($finMes);

            while ($cursor->lte($limite)) {
                $fechaKey = $cursor->format('Y-m-d');
                // Dar prioridad visual al hospedaje activo sobre reservas si coincidieran
                if (! isset($matriz[$habId][$fechaKey]) || $bloque['tipo'] === 'hospedado') {
                    $matriz[$habId][$fechaKey] = $bloque;
                }
                $cursor->addDay();
            }
        };

        $mapaHabitaciones = $habitaciones->keyBy('id');

        foreach ($reservas as $res) {
            if (! $mapaHabitaciones->has($res->habitacion_id)) {
                continue;
            }
            $habNum = $mapaHabitaciones[$res->habitacion_id]->numero;
            $asignarRango(
                $res->habitacion_id,
                $res->fecha_entrada->copy()->startOfDay(),
                $res->fecha_salida->copy()->startOfDay(),
                [
                    'tipo' => $res->estado === Reserva::ESTADO_PENDIENTE ? 'pendiente' : 'reserva',
                    'id' => $res->id,
                    'cliente' => $res->cliente?->nombre ?? 'Cliente',
                    'habitacion' => $habNum,
                    'color' => $res->color ?: Reserva::colorParaCliente($res->cliente_id),
                    'url' => route('admin.reservas.show', $res),
                    'tooltip' => sprintf(
                        'Reserva (%s) - %s | Entrada: %s %s | Salida: %s %s',
                        Reserva::ESTADOS[$res->estado]['titulo'] ?? $res->estado,
                        $res->cliente?->nombre ?? '-',
                        $res->fecha_entrada->format('d/m'),
                        substr($res->hora_entrada, 0, 5),
                        $res->fecha_salida->format('d/m'),
                        substr($res->hora_salida, 0, 5)
                    ),
                ]
            );
        }

        foreach ($recepciones as $rec) {
            if (! $mapaHabitaciones->has($rec->habitacion_id)) {
                continue;
            }
            $habNum = $mapaHabitaciones[$rec->habitacion_id]->numero;
            $esActivo = $rec->estado === Recepcion::ESTADO_HOSPEDADO;
            $asignarRango(
                $rec->habitacion_id,
                $rec->fecha_entrada->copy()->startOfDay(),
                $rec->fecha_salida->copy()->startOfDay(),
                [
                    'tipo' => $esActivo ? 'hospedado' : 'finalizado',
                    'id' => $rec->id,
                    'cliente' => $rec->cliente?->nombre ?? 'Huésped',
                    'habitacion' => $habNum,
                    'color' => $esActivo ? '#dc3545' : '#e2e8f0',
                    'textoClaro' => $esActivo,
                    'url' => route('admin.recepciones.show', $rec),
                    'tooltip' => sprintf(
                        '%s - %s | Entrada: %s %s | Salida: %s %s',
                        $esActivo ? 'Hospedado (Check-In)' : 'Estadía finalizada',
                        $rec->cliente?->nombre ?? '-',
                        $rec->fecha_entrada->format('d/m'),
                        substr($rec->hora_entrada, 0, 5),
                        $rec->fecha_salida->format('d/m'),
                        substr($rec->hora_salida, 0, 5)
                    ),
                ]
            );
        }

        $mesesCompletos = [1 => 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
        $tituloMes = $mesesCompletos[(int) $fechaMes->format('n')] . ' ' . $fechaMes->format('Y');

        return view('admin.reservas.calendario', [
            'habitaciones' => $habitaciones,
            'diasMes' => $diasMes,
            'matriz' => $matriz,
            'mesActual' => $fechaMes->format('Y-m'),
            'mesAnterior' => $fechaMes->copy()->subMonth()->format('Y-m'),
            'mesSiguiente' => $fechaMes->copy()->addMonth()->format('Y-m'),
            'tituloMes' => $tituloMes,
            'pisos' => Piso::where('activo', true)->orderBy('id')->get(),
            'categorias' => Categoria::where('activo', true)->orderBy('nombre')->get(),
            'pisoId' => (string) ($pisoId ?? ''),
            'categoriaId' => (string) ($categoriaId ?? ''),
            'buscar' => $buscar,
        ]);
    }

    /**
     * Listado general de reservas.
     */
    public function index(Request $request): View
    {
        $buscar = trim((string) $request->input('buscar', ''));
        $estado = $request->input('estado');

        $reservas = Reserva::with(['habitacion.piso', 'habitacion.categoria', 'cliente', 'usuario'])
            ->when($buscar !== '', function ($q) use ($buscar) {
                $q->whereHas('cliente', fn ($c) => $c->where('nombre', 'like', "%{$buscar}%")->orWhere('numero_documento', 'like', "%{$buscar}%"))
                    ->orWhereHas('habitacion', fn ($h) => $h->where('numero', 'like', "%{$buscar}%"));
            })
            ->when(filled($estado), fn ($q) => $q->where('estado', $estado))
            ->orderBy('inicio_programado', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.reservas.index', [
            'reservas' => $reservas,
            'estados' => Reserva::ESTADOS,
            'buscar' => $buscar,
            'estadoSeleccionado' => (string) ($estado ?? ''),
        ]);
    }

    /**
     * Formulario para registrar una nueva reserva (con soporte de prellenado desde el calendario).
     */
    public function create(Request $request): View
    {
        $fechaEntrada = $request->input('fecha_entrada', date('Y-m-d'));
        $fechaSalida = $request->input('fecha_salida', Carbon::parse($fechaEntrada)->addDay()->format('Y-m-d'));

        return view('admin.reservas.create', [
            'habitaciones' => Habitacion::with(['piso', 'categoria'])->orderBy('piso_id')->orderBy('numero')->get(),
            'clientes' => Cliente::orderByRaw("CASE WHEN numero_documento = '00000000' THEN 0 ELSE 1 END")->orderBy('nombre')->get(),
            'tiposTarifa' => Recepcion::TIPOS_TARIFA,
            'tiposDocumento' => Cliente::TIPOS_DOCUMENTO,
            'departamentos' => Cliente::DEPARTAMENTOS,
            'estados' => [
                Reserva::ESTADO_CONFIRMADA => Reserva::ESTADOS[Reserva::ESTADO_CONFIRMADA],
                Reserva::ESTADO_PENDIENTE => Reserva::ESTADOS[Reserva::ESTADO_PENDIENTE],
            ],
            'habitacionPreseleccionada' => $request->input('habitacion_id', ''),
            'fechaEntradaDefault' => $fechaEntrada,
            'fechaSalidaDefault' => $fechaSalida,
            'volverA' => $request->input('origen', 'calendario'),
        ]);
    }

    /**
     * Guarda una reserva validando estrictamente que no haya cruces de horario.
     */
    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validarDatos($request);

        $inicio = Carbon::parse($datos['fecha_entrada'] . ' ' . $datos['hora_entrada']);
        $fin = Carbon::parse($datos['fecha_salida'] . ' ' . $datos['hora_salida']);

        $errorCruce = DB::transaction(function () use ($datos, $inicio, $fin) {
            Habitacion::where('id', $datos['habitacion_id'])->lockForUpdate()->firstOrFail();

            $mensajeCruce = $this->disponibilidadService->verificarCruce(
                (int) $datos['habitacion_id'],
                $inicio,
                $fin
            );

            if ($mensajeCruce !== null) {
                return $mensajeCruce;
            }

            $reservaCreada = Reserva::create([
                'habitacion_id' => $datos['habitacion_id'],
                'cliente_id' => $datos['cliente_id'],
                'user_id' => Auth::id(),
                'fecha_entrada' => $datos['fecha_entrada'],
                'hora_entrada' => $datos['hora_entrada'],
                'fecha_salida' => $datos['fecha_salida'],
                'hora_salida' => $datos['hora_salida'],
                'inicio_programado' => $inicio,
                'fin_programado' => $fin,
                'tipo_tarifa' => $datos['tipo_tarifa'],
                'precio_estimado' => $datos['precio_estimado'],
                'adelanto' => $datos['adelanto'] ?? 0,
                'color' => Reserva::colorParaCliente((int) $datos['cliente_id']),
                'estado' => $datos['estado'],
                'observacion' => filled($datos['observacion'] ?? null) ? trim($datos['observacion']) : null,
            ]);

            if ((float) ($datos['adelanto'] ?? 0) > 0) {
                ArqueoCaja::registrarMovimientoSiHayCajaAbierta(
                    (int) Auth::id(),
                    MovimientoCaja::TIPO_INGRESO,
                    'Efectivo',
                    "Adelanto Reserva #{$reservaCreada->id}",
                    (float) $datos['adelanto'],
                    'reserva',
                    $reservaCreada->id
                );
            }

            return null;
        });

        if ($errorCruce !== null) {
            return back()->withInput()->with('error', $errorCruce);
        }

        if ($request->input('origen') === 'calendario') {
            return redirect()
                ->route('admin.calendario', ['mes' => $inicio->format('Y-m')])
                ->with('success', 'Reserva registrada sin cruces correctamente.');
        }

        return redirect()
            ->route('admin.reservas.index')
            ->with('success', 'Reserva registrada sin cruces correctamente.');
    }

    /**
     * Detalle completo de una reserva.
     */
    public function show(Reserva $reserva): View
    {
        $reserva->load(['habitacion.piso', 'habitacion.categoria', 'cliente', 'usuario', 'recepcion']);

        return view('admin.reservas.show', [
            'reserva' => $reserva,
            'estados' => Reserva::ESTADOS,
        ]);
    }

    /**
     * Formulario de edición de una reserva.
     */
    public function edit(Reserva $reserva): View
    {
        return view('admin.reservas.edit', [
            'reserva' => $reserva,
            'habitaciones' => Habitacion::with(['piso', 'categoria'])->orderBy('piso_id')->orderBy('numero')->get(),
            'clientes' => Cliente::orderByRaw("CASE WHEN numero_documento = '00000000' THEN 0 ELSE 1 END")->orderBy('nombre')->get(),
            'tiposTarifa' => Recepcion::TIPOS_TARIFA,
            'tiposDocumento' => Cliente::TIPOS_DOCUMENTO,
            'departamentos' => Cliente::DEPARTAMENTOS,
            'estados' => Reserva::ESTADOS,
        ]);
    }

    /**
     * Actualiza la reserva verificando que el nuevo rango no genere cruces.
     */
    public function update(Request $request, Reserva $reserva): RedirectResponse
    {
        $datos = $this->validarDatos($request);

        $inicio = Carbon::parse($datos['fecha_entrada'] . ' ' . $datos['hora_entrada']);
        $fin = Carbon::parse($datos['fecha_salida'] . ' ' . $datos['hora_salida']);

        $estadosActivos = [Reserva::ESTADO_PENDIENTE, Reserva::ESTADO_CONFIRMADA];
        $validarCruce = in_array($datos['estado'], $estadosActivos, true);

        $errorCruce = DB::transaction(function () use ($datos, $inicio, $fin, $reserva, $validarCruce) {
            Habitacion::where('id', $datos['habitacion_id'])->lockForUpdate()->firstOrFail();

            if ($validarCruce) {
                $mensajeCruce = $this->disponibilidadService->verificarCruce(
                    (int) $datos['habitacion_id'],
                    $inicio,
                    $fin,
                    $reserva->id
                );

                if ($mensajeCruce !== null) {
                    return $mensajeCruce;
                }
            }

            $reserva->update([
                'habitacion_id' => $datos['habitacion_id'],
                'cliente_id' => $datos['cliente_id'],
                'fecha_entrada' => $datos['fecha_entrada'],
                'hora_entrada' => $datos['hora_entrada'],
                'fecha_salida' => $datos['fecha_salida'],
                'hora_salida' => $datos['hora_salida'],
                'inicio_programado' => $inicio,
                'fin_programado' => $fin,
                'tipo_tarifa' => $datos['tipo_tarifa'],
                'precio_estimado' => $datos['precio_estimado'],
                'adelanto' => $datos['adelanto'] ?? 0,
                'color' => Reserva::colorParaCliente((int) $datos['cliente_id']),
                'estado' => $datos['estado'],
                'observacion' => filled($datos['observacion'] ?? null) ? trim($datos['observacion']) : null,
            ]);

            return null;
        });

        if ($errorCruce !== null) {
            return back()->withInput()->with('error', $errorCruce);
        }

        return redirect()
            ->route('admin.reservas.index')
            ->with('success', 'Reserva actualizada correctamente.');
    }

    /**
     * Elimina una reserva que aún no pasó a Check-In.
     */
    public function destroy(Reserva $reserva): RedirectResponse
    {
        if ($reserva->estado === Reserva::ESTADO_CHECKIN) {
            return redirect()
                ->route('admin.reservas.index')
                ->with('error', 'No se puede eliminar una reserva que ya realizó Check-In.');
        }

        $reserva->delete();

        return redirect()
            ->route('admin.reservas.index')
            ->with('success', 'Reserva eliminada correctamente.');
    }

    /**
     * Convierte una reserva activa en un Check-In en Recepción.
     */
    public function pasarACheckIn(Reserva $reserva): RedirectResponse
    {
        if (! $reserva->estaActiva()) {
            return redirect()
                ->route('admin.reservas.show', $reserva)
                ->with('error', 'Solo las reservas pendientes o confirmadas pueden pasar a Check-In.');
        }

        $error = DB::transaction(function () use ($reserva) {
            $habitacion = Habitacion::where('id', $reserva->habitacion_id)->lockForUpdate()->firstOrFail();

            if ($habitacion->estado !== Habitacion::ESTADO_DISPONIBLE) {
                return "La habitación {$habitacion->numero} actualmente no está disponible (verifique si sigue ocupada o en limpieza).";
            }

            $mensajeCruce = $this->disponibilidadService->verificarCruce(
                $habitacion->id,
                $reserva->inicio_programado,
                $reserva->fin_programado,
                $reserva->id
            );

            if ($mensajeCruce !== null) {
                return $mensajeCruce;
            }

            $precio = (float) $reserva->precio_estimado;
            $adelanto = min($precio, (float) $reserva->adelanto);

            $recepcion = Recepcion::create([
                'habitacion_id' => $habitacion->id,
                'cliente_id' => $reserva->cliente_id,
                'user_id' => Auth::id(),
                'fecha_entrada' => $reserva->fecha_entrada->format('Y-m-d'),
                'hora_entrada' => $reserva->hora_entrada,
                'fecha_salida' => $reserva->fecha_salida->format('Y-m-d'),
                'hora_salida' => $reserva->hora_salida,
                'tipo_tarifa' => $reserva->tipo_tarifa,
                'precio' => $precio,
                'adelanto' => $adelanto,
                'saldo' => max(0, round($precio - $adelanto, 2)),
                'es_cortesia' => false,
                'observacion' => $reserva->observacion ? 'Desde Reserva #' . $reserva->id . ': ' . $reserva->observacion : 'Desde Reserva #' . $reserva->id,
                'estado' => Recepcion::ESTADO_HOSPEDADO,
            ]);

            if ($adelanto > 0) {
                RecepcionPago::create([
                    'recepcion_id' => $recepcion->id,
                    'metodo_pago' => 'Efectivo',
                    'monto' => $adelanto,
                    'referencia' => 'Adelanto de Reserva #' . $reserva->id,
                ]);
            }

            $reserva->update([
                'estado' => Reserva::ESTADO_CHECKIN,
                'recepcion_id' => $recepcion->id,
            ]);

            $habitacion->update([
                'estado' => Habitacion::ESTADO_OCUPADO,
                'notas_estado' => null,
            ]);

            return null;
        });

        if ($error !== null) {
            return redirect()->route('admin.reservas.show', $reserva)->with('error', $error);
        }

        return redirect()
            ->route('admin.recepcion.index', ['piso' => $reserva->habitacion->piso_id])
            ->with('success', "Check-In realizado desde la Reserva #{$reserva->id}.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validarDatos(Request $request): array
    {
        return $request->validate([
            'habitacion_id' => ['required', 'exists:habitaciones,id'],
            'cliente_id' => ['required', 'exists:clientes,id'],
            'fecha_entrada' => ['required', 'date'],
            'hora_entrada' => ['required'],
            'fecha_salida' => ['required', 'date', 'after_or_equal:fecha_entrada'],
            'hora_salida' => ['required'],
            'tipo_tarifa' => ['required', Rule::in(array_keys(Recepcion::TIPOS_TARIFA))],
            'precio_estimado' => ['required', 'numeric', 'min:0'],
            'adelanto' => ['nullable', 'numeric', 'min:0', 'lte:precio_estimado'],
            'estado' => ['required', Rule::in(array_keys(Reserva::ESTADOS))],
            'observacion' => ['nullable', 'string', 'max:1000'],
        ], [
            'habitacion_id.required' => 'Selecciona una habitación.',
            'cliente_id.required' => 'Selecciona un cliente o empresa.',
            'fecha_entrada.required' => 'Ingresa la fecha de entrada.',
            'fecha_salida.required' => 'Ingresa la fecha de salida.',
            'fecha_salida.after_or_equal' => 'La fecha de salida debe ser igual o posterior a la entrada.',
            'precio_estimado.required' => 'Ingresa el precio estimado.',
            'adelanto.lte' => 'El adelanto no puede superar el precio estimado.',
        ]);
    }
}
