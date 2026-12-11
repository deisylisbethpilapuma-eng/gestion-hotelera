<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Habitacion;
use App\Models\Piso;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HabitacionController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = trim((string) $request->input('buscar', ''));
        $pisoId = $request->input('piso_id');
        $estado = $request->input('estado');

        $habitaciones = Habitacion::with(['piso', 'categoria'])
            ->when($buscar !== '', function ($q) use ($buscar) {
                $q->where(function ($sub) use ($buscar) {
                    $sub->where('numero', 'like', "%{$buscar}%")
                        ->orWhere('detalle', 'like', "%{$buscar}%");
                });
            })
            ->when(filled($pisoId), fn ($q) => $q->where('piso_id', $pisoId))
            ->when(filled($estado), fn ($q) => $q->where('estado', (int) $estado))
            ->orderBy('piso_id')
            ->orderBy('numero')
            ->paginate(10)
            ->withQueryString();

        return view('admin.habitaciones.index', [
            'habitaciones' => $habitaciones,
            'pisos' => Piso::orderBy('id')->get(),
            'estados' => Habitacion::ESTADOS,
            'buscar' => $buscar,
            'pisoSeleccionado' => $pisoId,
            'estadoSeleccionado' => $estado,
        ]);
    }

    public function create(): View
    {
        return view('admin.habitaciones.create', [
            'pisos' => Piso::where('activo', true)->orderBy('id')->get(),
            'categorias' => Categoria::where('activo', true)->orderBy('nombre')->get(),
            'estados' => Habitacion::ESTADOS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validar($request);

        Habitacion::create([
            'piso_id' => $datos['piso_id'],
            'categoria_habitacion_id' => $datos['categoria_habitacion_id'],
            'numero' => mb_strtoupper(trim($datos['numero']), 'UTF-8'),
            'detalle' => filled($datos['detalle'] ?? null) ? trim($datos['detalle']) : null,
            'precio_noche' => filled($datos['precio_noche'] ?? null) ? $datos['precio_noche'] : null,
            'estado' => (int) $datos['estado'],
            'notas_estado' => filled($datos['notas_estado'] ?? null) ? trim($datos['notas_estado']) : null,
        ]);

        return redirect()->route('admin.habitaciones.index')->with('success', 'Habitación registrada correctamente.');
    }

    public function show(Habitacion $habitacion): View
    {
        $habitacion->load(['piso', 'categoria', 'recepcionActiva.cliente']);

        return view('admin.habitaciones.show', [
            'habitacion' => $habitacion,
            'estados' => Habitacion::ESTADOS,
        ]);
    }

    public function edit(Habitacion $habitacion): View
    {
        return view('admin.habitaciones.edit', [
            'habitacion' => $habitacion,
            'pisos' => Piso::orderBy('id')->get(),
            'categorias' => Categoria::orderBy('nombre')->get(),
            'estados' => Habitacion::ESTADOS,
        ]);
    }

    public function update(Request $request, Habitacion $habitacion): RedirectResponse
    {
        $datos = $this->validar($request, $habitacion->id);

        $habitacion->update([
            'piso_id' => $datos['piso_id'],
            'categoria_habitacion_id' => $datos['categoria_habitacion_id'],
            'numero' => mb_strtoupper(trim($datos['numero']), 'UTF-8'),
            'detalle' => filled($datos['detalle'] ?? null) ? trim($datos['detalle']) : null,
            'precio_noche' => filled($datos['precio_noche'] ?? null) ? $datos['precio_noche'] : null,
            'estado' => (int) $datos['estado'],
            'notas_estado' => filled($datos['notas_estado'] ?? null) ? trim($datos['notas_estado']) : null,
        ]);

        return redirect()->route('admin.habitaciones.index')->with('success', 'Habitación actualizada correctamente.');
    }

    public function destroy(Habitacion $habitacion): RedirectResponse
    {
        if ($habitacion->estado === Habitacion::ESTADO_OCUPADO || $habitacion->recepciones()->exists()) {
            return redirect()
                ->route('admin.habitaciones.index')
                ->with('error', 'No se puede eliminar la habitación porque tiene recepciones asociadas o está ocupada.');
        }

        $habitacion->delete();

        return redirect()->route('admin.habitaciones.index')->with('success', 'Habitación eliminada correctamente.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validar(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'piso_id' => ['required', 'exists:pisos,id'],
            'categoria_habitacion_id' => ['required', 'exists:categorias_habitacion,id'],
            'numero' => ['required', 'string', 'max:30', Rule::unique('habitaciones', 'numero')->ignore($ignoreId)],
            'detalle' => ['nullable', 'string', 'max:255'],
            'precio_noche' => ['nullable', 'numeric', 'min:0'],
            'estado' => ['required', Rule::in(array_keys(Habitacion::ESTADOS))],
            'notas_estado' => ['nullable', 'string', 'max:255'],
        ], [
            'piso_id.required' => 'Selecciona el piso o nivel.',
            'categoria_habitacion_id.required' => 'Selecciona la categoría de habitación.',
            'numero.required' => 'Ingresa el número o nombre de la habitación.',
            'numero.unique' => 'Ya existe una habitación con ese número.',
            'precio_noche.numeric' => 'El precio por noche debe ser numérico.',
            'estado.required' => 'Selecciona el estado inicial.',
        ]);
    }
}
