<?php

namespace App\Http\Controllers;

use App\Models\ArqueoCaja;
use App\Models\Caja;
use App\Models\MovimientoCaja;
use App\Models\TipoPago;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ArqueoCajaController extends Controller
{
    /**
     * Listado principal de Control de Cajas (Arqueos & Aperturas).
     */
    public function index(Request $request): View
    {
        $porPagina = (int) $request->input('por_pagina', 10);
        if (! in_array($porPagina, [10, 25, 50, 100], true)) {
            $porPagina = 10;
        }

        $buscar = trim((string) $request->input('buscar', ''));
        $estado = $request->input('estado');

        $arqueos = ArqueoCaja::with(['caja', 'responsable', 'movimientos'])
            ->when($buscar !== '', function ($q) use ($buscar) {
                $q->whereHas('responsable', fn ($u) => $u->where('name', 'like', "%{$buscar}%"))
                    ->orWhereHas('caja', fn ($c) => $c->where('nombre', 'like', "%{$buscar}%"));
            })
            ->when(filled($estado), fn ($q) => $q->where('estado', $estado))
            ->latest('id')
            ->paginate($porPagina)
            ->withQueryString();

        $cajaAbierta = ArqueoCaja::with('caja')
            ->where('estado', ArqueoCaja::ESTADO_ABIERTO)
            ->latest('id')
            ->first();

        return view('admin.arqueos_caja.index', [
            'arqueos' => $arqueos,
            'cajaAbierta' => $cajaAbierta,
            'porPagina' => $porPagina,
            'buscar' => $buscar,
            'estadoSeleccionado' => (string) ($estado ?? ''),
        ]);
    }

    /**
     * Formulario de apertura de caja.
     */
    public function create(): View
    {
        $cajas = Caja::where('activo', true)->orderBy('id')->get();

        return view('admin.arqueos_caja.create', compact('cajas'));
    }

    /**
     * Registra una nueva apertura de caja.
     */
    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'caja_id' => ['required', 'exists:cajas,id'],
            'monto_apertura' => ['required', 'numeric', 'min:0'],
            'observacion' => ['nullable', 'string', 'max:1000'],
        ], [
            'caja_id.required' => 'Selecciona una caja.',
            'monto_apertura.required' => 'Ingresa el monto de apertura.',
            'monto_apertura.numeric' => 'El monto de apertura debe ser numérico.',
            'monto_apertura.min' => 'El monto de apertura no puede ser negativo.',
        ]);

        $existeAbierta = ArqueoCaja::where('caja_id', $datos['caja_id'])
            ->where('estado', ArqueoCaja::ESTADO_ABIERTO)
            ->exists();

        if ($existeAbierta) {
            return back()
                ->withInput()
                ->with('error', 'La caja seleccionada ya tiene un turno abierto. Cierra el turno actual antes de aperturar otro.');
        }

        $montoApertura = round((float) $datos['monto_apertura'], 2);

        ArqueoCaja::create([
            'caja_id' => $datos['caja_id'],
            'user_id' => Auth::id(),
            'fecha_apertura' => now(),
            'monto_apertura' => $montoApertura,
            'total_ingresos' => 0,
            'total_egresos' => 0,
            'monto_esperado_efectivo' => $montoApertura,
            'estado' => ArqueoCaja::ESTADO_ABIERTO,
            'observacion' => filled($datos['observacion'] ?? null) ? trim($datos['observacion']) : null,
        ]);

        return redirect()
            ->route('admin.control_cajas.index')
            ->with('success', 'Caja aperturada correctamente.');
    }

    /**
     * Muestra el detalle completo, resumen por método de pago y movimientos (o vista de impresión).
     */
    public function show(Request $request, ArqueoCaja $arqueo): View
    {
        $arqueo->load(['caja', 'responsable', 'movimientos.usuario']);
        $resumen = $arqueo->resumenCalculado();

        return view('admin.arqueos_caja.show', [
            'arqueo' => $arqueo,
            'resumen' => $resumen,
            'metodosPago' => TipoPago::activosIndividualesParaSelect(),
            'autoImprimir' => $request->boolean('imprimir'),
        ]);
    }

    /**
     * Formulario para editar notas o monto inicial de un turno abierto.
     */
    public function edit(ArqueoCaja $arqueo): View
    {
        $cajas = Caja::orderBy('id')->get();

        return view('admin.arqueos_caja.edit', compact('arqueo', 'cajas'));
    }

    /**
     * Actualiza los datos editables del arqueo de caja.
     */
    public function update(Request $request, ArqueoCaja $arqueo): RedirectResponse
    {
        $datos = $request->validate([
            'monto_apertura' => ['required', 'numeric', 'min:0'],
            'observacion' => ['nullable', 'string', 'max:1000'],
        ], [
            'monto_apertura.required' => 'Ingresa el monto de apertura.',
            'monto_apertura.numeric' => 'El monto de apertura debe ser numérico.',
        ]);

        $montoApertura = $arqueo->estaAbierto()
            ? round((float) $datos['monto_apertura'], 2)
            : (float) $arqueo->monto_apertura;

        $arqueo->monto_apertura = $montoApertura;
        $arqueo->observacion = filled($datos['observacion'] ?? null) ? trim($datos['observacion']) : null;

        if ($arqueo->estaAbierto()) {
            $resumen = $arqueo->resumenCalculado();
            $arqueo->monto_esperado_efectivo = $resumen['efectivo_esperado'];
        }

        $arqueo->save();

        return redirect()
            ->route('admin.control_cajas.index')
            ->with('success', 'Registro de caja actualizado correctamente.');
    }

    /**
     * Elimina un arqueo de caja cerrado o vacío.
     */
    public function destroy(ArqueoCaja $arqueo): RedirectResponse
    {
        if ($arqueo->estaAbierto() && $arqueo->movimientos()->exists()) {
            return redirect()
                ->route('admin.control_cajas.index')
                ->with('error', 'No se puede eliminar una caja abierta con movimientos registrados.');
        }

        $arqueo->delete();

        return redirect()
            ->route('admin.control_cajas.index')
            ->with('success', 'Registro de caja eliminado correctamente.');
    }

    /**
     * Cierra el turno de caja calculando el cuadre (Cuadrada / Sobrante / Faltante).
     */
    public function cerrar(Request $request, ArqueoCaja $arqueo): RedirectResponse
    {
        if (! $arqueo->estaAbierto()) {
            return redirect()
                ->route('admin.control_cajas.index')
                ->with('error', 'Esta caja ya se encuentra cerrada.');
        }

        $datos = $request->validate([
            'monto_declarado_efectivo' => ['required', 'numeric', 'min:0'],
            'observacion' => ['nullable', 'string', 'max:1000'],
        ], [
            'monto_declarado_efectivo.required' => 'Ingresa el monto de efectivo contado al cierre.',
            'monto_declarado_efectivo.numeric' => 'El monto declarado debe ser numérico.',
        ]);

        DB::transaction(function () use ($arqueo, $datos): void {
            $resumen = $arqueo->resumenCalculado();
            $esperado = $resumen['efectivo_esperado'];
            $declarado = round((float) $datos['monto_declarado_efectivo'], 2);
            $diferencia = round($declarado - $esperado, 2);

            $estadoCuadre = 'CUADRADA';
            if ($diferencia > 0.009) {
                $estadoCuadre = 'SOBRANTE';
            } elseif ($diferencia < -0.009) {
                $estadoCuadre = 'FALTANTE';
            }

            $obsFinal = $arqueo->observacion;
            if (filled($datos['observacion'] ?? null)) {
                $obsFinal = trim(($obsFinal ? $obsFinal . ' | ' : '') . 'Cierre: ' . trim($datos['observacion']));
            }

            $arqueo->update([
                'fecha_cierre' => now(),
                'total_ingresos' => $resumen['total_ingresos'],
                'total_egresos' => $resumen['total_egresos'],
                'monto_esperado_efectivo' => $esperado,
                'monto_declarado_efectivo' => $declarado,
                'diferencia' => $diferencia,
                'estado_cuadre' => $estadoCuadre,
                'estado' => ArqueoCaja::ESTADO_CERRADO,
                'observacion' => $obsFinal,
            ]);
        });

        return redirect()
            ->route('admin.control_cajas.index')
            ->with('success', 'Caja cerrada y arqueada correctamente.');
    }

    /**
     * Registra un ingreso o egreso manual dentro de una caja abierta.
     */
    public function registrarMovimiento(Request $request, ArqueoCaja $arqueo): RedirectResponse
    {
        if (! $arqueo->estaAbierto()) {
            return redirect()
                ->route('admin.control_cajas.show', $arqueo)
                ->with('error', 'No se pueden registrar movimientos en una caja cerrada.');
        }

        $datos = $request->validate([
            'tipo' => ['required', Rule::in([MovimientoCaja::TIPO_INGRESO, MovimientoCaja::TIPO_EGRESO])],
            'metodo_pago' => ['required', Rule::in(array_keys(TipoPago::activosIndividualesParaSelect()))],
            'concepto' => ['required', 'string', 'max:255'],
            'monto' => ['required', 'numeric', 'min:0.01'],
        ], [
            'concepto.required' => 'Ingresa el concepto del movimiento.',
            'monto.required' => 'Ingresa el monto.',
            'monto.min' => 'El monto debe ser mayor a cero.',
        ]);

        DB::transaction(function () use ($arqueo, $datos): void {
            MovimientoCaja::create([
                'arqueo_caja_id' => $arqueo->id,
                'user_id' => Auth::id(),
                'tipo' => $datos['tipo'],
                'metodo_pago' => $datos['metodo_pago'],
                'concepto' => trim($datos['concepto']),
                'monto' => round((float) $datos['monto'], 2),
                'referencia_tipo' => 'manual',
            ]);

            $resumen = $arqueo->resumenCalculado();
            $arqueo->update([
                'total_ingresos' => $resumen['total_ingresos'],
                'total_egresos' => $resumen['total_egresos'],
                'monto_esperado_efectivo' => $resumen['efectivo_esperado'],
            ]);
        });

        return redirect()
            ->route('admin.control_cajas.show', $arqueo)
            ->with('success', 'Movimiento registrado correctamente en caja.');
    }
}
