<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoriaController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = trim((string) $request->input('buscar', ''));

        $categorias = Categoria::withCount('habitaciones')
            ->when($buscar !== '', fn ($q) => $q->where('nombre', 'like', "%{$buscar}%"))
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.categorias.index', compact('categorias', 'buscar'));
    }

    public function create(): View
    {
        return view('admin.categorias.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validar($request);

        Categoria::create([
            'nombre' => mb_strtoupper(trim($datos['nombre']), 'UTF-8'),
            'descripcion' => filled($datos['descripcion'] ?? null) ? trim($datos['descripcion']) : null,
            'precio_noche' => $datos['precio_noche'],
            'capacidad' => $datos['capacidad'],
            'activo' => $request->boolean('activo', true),
        ]);

        return redirect()->route('admin.categorias.index')->with('success', 'Categoría registrada correctamente.');
    }

    public function show(Categoria $categoria): View
    {
        $categoria->load('habitaciones.piso');

        return view('admin.categorias.show', compact('categoria'));
    }

    public function edit(Categoria $categoria): View
    {
        return view('admin.categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria): RedirectResponse
    {
        $datos = $this->validar($request, $categoria->id);

        $categoria->update([
            'nombre' => mb_strtoupper(trim($datos['nombre']), 'UTF-8'),
            'descripcion' => filled($datos['descripcion'] ?? null) ? trim($datos['descripcion']) : null,
            'precio_noche' => $datos['precio_noche'],
            'capacidad' => $datos['capacidad'],
            'activo' => $request->boolean('activo'),
        ]);

        return redirect()->route('admin.categorias.index')->with('success', 'Categoría actualizada correctamente.');
    }

    public function destroy(Categoria $categoria): RedirectResponse
    {
        if ($categoria->habitaciones()->exists()) {
            return redirect()
                ->route('admin.categorias.index')
                ->with('error', 'No se puede eliminar la categoría porque tiene habitaciones asignadas.');
        }

        $categoria->delete();

        return redirect()->route('admin.categorias.index')->with('success', 'Categoría eliminada correctamente.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validar(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:100', Rule::unique('categorias_habitacion', 'nombre')->ignore($ignoreId)],
            'descripcion' => ['nullable', 'string', 'max:255'],
            'precio_noche' => ['required', 'numeric', 'min:0'],
            'capacidad' => ['required', 'integer', 'min:1', 'max:20'],
        ], [
            'nombre.required' => 'Ingresa el nombre de la categoría.',
            'nombre.unique' => 'Ya existe una categoría con ese nombre.',
            'precio_noche.required' => 'Ingresa el precio base por noche.',
            'precio_noche.numeric' => 'El precio debe ser numérico.',
            'capacidad.required' => 'Ingresa la capacidad de huéspedes.',
        ]);
    }
}
