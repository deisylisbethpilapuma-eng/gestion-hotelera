<?php

namespace App\Http\Controllers;

use App\Models\TipoPago;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TipoPagoController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = trim((string) $request->input('buscar', ''));
        $categoria = $request->input('categoria');

        $tiposPago = TipoPago::query()
            ->when($buscar !== '', function ($q) use ($buscar) {
                $q->where(function ($sub) use ($buscar) {
                    $sub->where('nombre', 'like', "%{$buscar}%")
                        ->orWhere('titular', 'like', "%{$buscar}%")
                        ->orWhere('numero_cuenta', 'like', "%{$buscar}%")
                        ->orWhere('banco', 'like', "%{$buscar}%");
                });
            })
            ->when(filled($categoria), fn ($q) => $q->where('categoria', $categoria))
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.tipos_pago.index', [
            'tiposPago' => $tiposPago,
            'categorias' => TipoPago::CATEGORIAS,
            'buscar' => $buscar,
            'categoriaSeleccionada' => (string) ($categoria ?? ''),
        ]);
    }

    public function create(): View
    {
        return view('admin.tipos_pago.create', [
            'categorias' => TipoPago::CATEGORIAS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validar($request);
        $qrRuta = $this->guardarQr($request);

        TipoPago::create([
            'nombre' => trim($datos['nombre']),
            'categoria' => $datos['categoria'],
            'titular' => filled($datos['titular'] ?? null) ? mb_strtoupper(trim($datos['titular']), 'UTF-8') : null,
            'numero_cuenta' => filled($datos['numero_cuenta'] ?? null) ? trim($datos['numero_cuenta']) : null,
            'banco' => filled($datos['banco'] ?? null) ? trim($datos['banco']) : null,
            'instrucciones' => filled($datos['instrucciones'] ?? null) ? trim($datos['instrucciones']) : null,
            'qr_ruta' => $qrRuta,
            'activo' => $request->boolean('activo', true),
        ]);

        return redirect()->route('admin.tipos_pago.index')->with('success', 'Tipo de pago registrado correctamente.');
    }

    public function show(TipoPago $tipoPago): View
    {
        return view('admin.tipos_pago.show', [
            'tipoPago' => $tipoPago,
            'categorias' => TipoPago::CATEGORIAS,
        ]);
    }

    public function edit(TipoPago $tipoPago): View
    {
        return view('admin.tipos_pago.edit', [
            'tipoPago' => $tipoPago,
            'categorias' => TipoPago::CATEGORIAS,
        ]);
    }

    public function update(Request $request, TipoPago $tipoPago): RedirectResponse
    {
        $datos = $this->validar($request, $tipoPago->id);
        $qrRuta = $tipoPago->qr_ruta;

        if ($request->boolean('eliminar_qr') && $qrRuta) {
            $this->eliminarArchivoQr($qrRuta);
            $qrRuta = null;
        }

        if ($request->hasFile('qr_imagen')) {
            if ($qrRuta) {
                $this->eliminarArchivoQr($qrRuta);
            }
            $qrRuta = $this->guardarQr($request);
        }

        $tipoPago->update([
            'nombre' => trim($datos['nombre']),
            'categoria' => $datos['categoria'],
            'titular' => filled($datos['titular'] ?? null) ? mb_strtoupper(trim($datos['titular']), 'UTF-8') : null,
            'numero_cuenta' => filled($datos['numero_cuenta'] ?? null) ? trim($datos['numero_cuenta']) : null,
            'banco' => filled($datos['banco'] ?? null) ? trim($datos['banco']) : null,
            'instrucciones' => filled($datos['instrucciones'] ?? null) ? trim($datos['instrucciones']) : null,
            'qr_ruta' => $qrRuta,
            'activo' => $request->boolean('activo'),
        ]);

        return redirect()->route('admin.tipos_pago.index')->with('success', 'Tipo de pago actualizado correctamente.');
    }

    public function destroy(TipoPago $tipoPago): RedirectResponse
    {
        if (mb_strtolower($tipoPago->nombre, 'UTF-8') === 'efectivo') {
            return redirect()
                ->route('admin.tipos_pago.index')
                ->with('error', 'No se puede eliminar el método base Efectivo.');
        }

        if ($tipoPago->qr_ruta) {
            $this->eliminarArchivoQr($tipoPago->qr_ruta);
        }

        $tipoPago->delete();

        return redirect()->route('admin.tipos_pago.index')->with('success', 'Tipo de pago eliminado correctamente.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validar(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:80', Rule::unique('tipos_pago', 'nombre')->ignore($ignoreId)],
            'categoria' => ['required', Rule::in(array_keys(TipoPago::CATEGORIAS))],
            'titular' => ['nullable', 'string', 'max:150'],
            'numero_cuenta' => ['nullable', 'string', 'max:80'],
            'banco' => ['nullable', 'string', 'max:80'],
            'instrucciones' => ['nullable', 'string', 'max:255'],
            'qr_imagen' => ['nullable', 'image', 'max:2048'],
        ], [
            'nombre.required' => 'Ingresa el nombre del tipo de pago.',
            'nombre.unique' => 'Ya existe un tipo de pago con ese nombre.',
            'categoria.required' => 'Selecciona una categoría.',
            'qr_imagen.image' => 'El archivo de QR debe ser una imagen válida (JPG, PNG, WEBP).',
            'qr_imagen.max' => 'La imagen del QR no debe superar los 2 MB.',
        ]);
    }

    private function guardarQr(Request $request): ?string
    {
        if (! $request->hasFile('qr_imagen')) {
            return null;
        }

        $carpeta = public_path('uploads/qr_pagos');
        File::ensureDirectoryExists($carpeta);

        $archivo = $request->file('qr_imagen');
        $nombreArchivo = Str::uuid() . '.' . $archivo->getClientOriginalExtension();
        $archivo->move($carpeta, $nombreArchivo);

        return 'uploads/qr_pagos/' . $nombreArchivo;
    }

    private function eliminarArchivoQr(string $rutaRelativa): void
    {
        $rutaCompleta = public_path($rutaRelativa);
        if (File::exists($rutaCompleta)) {
            File::delete($rutaCompleta);
        }
    }
}
