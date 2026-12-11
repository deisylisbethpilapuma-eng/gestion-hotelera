<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClienteRequest;
use App\Models\Cliente;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClienteController extends Controller
{
    /**
     * Muestra el listado paginado y filtrable de clientes y huéspedes.
     */
    public function index(Request $request): View
    {
        $porPagina = (int) $request->input('por_pagina', 10);
        if (! in_array($porPagina, [10, 25, 50, 100], true)) {
            $porPagina = 10;
        }

        $buscar = trim((string) $request->input('buscar', ''));
        $tipoDocumento = trim((string) $request->input('tipo_documento', ''));

        $clientes = Cliente::query()
            ->when($buscar !== '', function ($query) use ($buscar) {
                $query->where(function ($subQuery) use ($buscar) {
                    $subQuery->where('numero_documento', 'like', "%{$buscar}%")
                        ->orWhere('nombre', 'like', "%{$buscar}%")
                        ->orWhere('telefono', 'like', "%{$buscar}%")
                        ->orWhere('departamento', 'like', "%{$buscar}%");
                });
            })
            ->when($tipoDocumento !== '', function ($query) use ($tipoDocumento) {
                $query->where('tipo_documento', $tipoDocumento);
            })
            ->latest('id')
            ->paginate($porPagina)
            ->withQueryString();

        return view('admin.clientes.index', [
            'clientes' => $clientes,
            'tiposDocumento' => Cliente::TIPOS_DOCUMENTO,
            'porPagina' => $porPagina,
            'buscar' => $buscar,
            'tipoDocumentoSeleccionado' => $tipoDocumento,
        ]);
    }

    /**
     * Muestra el formulario para registrar un nuevo cliente o huésped.
     */
    public function create(): View
    {
        return view('admin.clientes.create', [
            'tiposDocumento' => Cliente::TIPOS_DOCUMENTO,
            'departamentos' => Cliente::DEPARTAMENTOS,
        ]);
    }

    /**
     * Registra un nuevo cliente o huésped en la base de datos.
     */
    public function store(ClienteRequest $request): RedirectResponse|JsonResponse
    {
        $cliente = Cliente::create($this->datosNormalizados($request));

        if ($request->expectsJson()) {
            return response()->json([
                'mensaje' => 'Cliente registrado correctamente.',
                'cliente' => $cliente,
            ], 201);
        }

        return redirect()
            ->route('admin.clientes.index')
            ->with('success', 'Cliente registrado correctamente.');
    }

    /**
     * Muestra el detalle completo de un cliente o huésped.
     */
    public function show(Cliente $cliente): View
    {
        return view('admin.clientes.show', [
            'cliente' => $cliente,
            'tiposDocumento' => Cliente::TIPOS_DOCUMENTO,
        ]);
    }

    /**
     * Muestra el formulario para editar un cliente o huésped.
     */
    public function edit(Cliente $cliente): View
    {
        return view('admin.clientes.edit', [
            'cliente' => $cliente,
            'tiposDocumento' => Cliente::TIPOS_DOCUMENTO,
            'departamentos' => Cliente::DEPARTAMENTOS,
        ]);
    }

    /**
     * Actualiza los datos de un cliente o huésped.
     */
    public function update(ClienteRequest $request, Cliente $cliente): RedirectResponse|JsonResponse
    {
        $cliente->update($this->datosNormalizados($request));

        if ($request->expectsJson()) {
            return response()->json([
                'mensaje' => 'Cliente actualizado correctamente.',
                'cliente' => $cliente,
            ]);
        }

        return redirect()
            ->route('admin.clientes.index')
            ->with('success', 'Cliente actualizado correctamente.');
    }

    /**
     * Elimina un cliente o huésped del sistema.
     */
    public function destroy(Cliente $cliente): RedirectResponse
    {
        if ($cliente->numero_documento === '00000000') {
            return redirect()
                ->route('admin.clientes.index')
                ->with('error', 'No se puede eliminar el registro general CLIENTES VARIOS.');
        }

        $cliente->delete();

        return redirect()
            ->route('admin.clientes.index')
            ->with('success', 'Cliente eliminado correctamente.');
    }

    /**
     * Busca un número de documento en el registro local de clientes.
     */
    public function buscarDocumento(Request $request): JsonResponse
    {
        $numero = trim((string) $request->input('numero_documento', ''));

        if ($numero === '') {
            return response()->json([
                'encontrado' => false,
                'mensaje' => 'Ingresa un número de documento para buscar.',
            ], 422);
        }

        $cliente = Cliente::where('numero_documento', $numero)->first();

        if ($cliente) {
            return response()->json([
                'encontrado' => true,
                'mensaje' => 'El documento ya se encuentra registrado en el sistema.',
                'cliente' => $cliente,
            ]);
        }

        return response()->json([
            'encontrado' => false,
            'mensaje' => 'Documento disponible para registrar. Completa los datos manualmente.',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function datosNormalizados(ClienteRequest $request): array
    {
        $datos = $request->validated();

        return [
            'tipo_documento' => $datos['tipo_documento'],
            'numero_documento' => trim($datos['numero_documento']),
            'nombre' => mb_strtoupper(trim($datos['nombre']), 'UTF-8'),
            'direccion' => filled($datos['direccion'] ?? null) ? trim($datos['direccion']) : null,
            'telefono' => filled($datos['telefono'] ?? null) ? trim($datos['telefono']) : null,
            'departamento' => filled($datos['departamento'] ?? null) ? $datos['departamento'] : null,
        ];
    }
}
