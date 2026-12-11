<?php

namespace App\Http\Controllers;

use App\Models\Piso;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PisoController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = trim((string) $request->input('buscar', ''));

        $pisos = Piso::withCount('habitaciones')
            ->when($buscar !== '', fn ($q) => $q->where('nombre', 'like', "%{$buscar}%"))
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pisos.index', compact('pisos', 'buscar'));
    }

    public function create(): View
    {
        return view('admin.pisos.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:80', 'unique:pisos,nombre'],
            'descripcion' => ['nullable', 'string', 'max:255'],
            'activo' => ['nullable', 'boolean'],
        ], [
            'nombre.required' => 'Ingresa el nombre del piso o nivel.',
            'nombre.unique' => 'Ya existe un piso con ese nombre.',
        ]);

        Piso::create([
            'nombre' => mb_strtoupper(trim($datos['nombre']), 'UTF-8'),
            'descripcion' => filled($datos['descripcion'] ?? null) ? trim($datos['descripcion']) : null,
            'activo' => $request->boolean('activo', true),
        ]);

        return redirect()->route('admin.pisos.index')->with('success', 'Piso registrado correctamente.');
    }

    public function show(Piso $piso): View
    {
        $piso->load('habitaciones.categoria');

        return view('admin.pisos.show', compact('piso'));
    }

    public function edit(Piso $piso): View
    {
        return view('admin.pisos.edit', compact('piso'));
    }

    public function update(Request $request, Piso $piso): RedirectResponse
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:80', Rule::unique('pisos', 'nombre')->ignore($piso->id)],
            'descripcion' => ['nullable', 'string', 'max:255'],
            'activo' => ['nullable', 'boolean'],
        ], [
            'nombre.required' => 'Ingresa el nombre del piso o nivel.',
            'nombre.unique' => 'Ya existe un piso con ese nombre.',
        ]);

        $piso->update([
            'nombre' => mb_strtoupper(trim($datos['nombre']), 'UTF-8'),
            'descripcion' => filled($datos['descripcion'] ?? null) ? trim($datos['descripcion']) : null,
            'activo' => $request->boolean('activo'),
        ]);

        return redirect()->route('admin.pisos.index')->with('success', 'Piso actualizado correctamente.');
    }

    public function destroy(Piso $piso): RedirectResponse
    {
        if ($piso->habitaciones()->exists()) {
            return redirect()
                ->route('admin.pisos.index')
                ->with('error', 'No se puede eliminar el piso porque tiene habitaciones asignadas.');
        }

        $piso->delete();

        return redirect()->route('admin.pisos.index')->with('success', 'Piso eliminado correctamente.');
    }
}
