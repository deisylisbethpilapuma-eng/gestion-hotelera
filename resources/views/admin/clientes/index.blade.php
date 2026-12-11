@extends('adminlte::page')

@section('title', 'Clientes & Huéspedes')

@section('content_header')
    <div class="card w-100 mb-0 shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded bg-primary bg-opacity-10 text-primary p-2 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                    <i class="bi bi-people fs-4"></i>
                </div>
                <div>
                    <h1 class="h4 mb-0 fw-bold">Clientes &amp; Huéspedes</h1>
                    <small class="text-secondary">Gestión y registro de clientes y huéspedes del hotel</small>
                </div>
            </div>
            <div class="ms-auto">
                <a href="{{ route('admin.clientes.create') }}" class="btn btn-primary px-3">
                    <i class="bi bi-plus-lg me-1"></i> Nuevo
                </a>
            </div>
        </div>
    </div>
@stop

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header">
            <form method="GET" action="{{ route('admin.clientes.index') }}" class="row g-2 align-items-center">
                <div class="col-12 col-md-auto me-md-auto">
                    <h3 class="h6 mb-0 fw-semibold">Listado de Clientes</h3>
                </div>

                <div class="col-auto d-flex align-items-center gap-2">
                    <label for="por_pagina" class="form-label mb-0 small text-secondary">Mostrar</label>
                    <select name="por_pagina" id="por_pagina" class="form-select form-select-sm" onchange="this.form.submit()">
                        @foreach ([10, 25, 50, 100] as $cantidad)
                            <option value="{{ $cantidad }}" {{ $porPagina === $cantidad ? 'selected' : '' }}>{{ $cantidad }}</option>
                        @endforeach
                    </select>
                    <span class="small text-secondary">registros</span>
                </div>

                <div class="col-12 col-sm-auto">
                    <select name="tipo_documento" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Todos los documentos</option>
                        @foreach ($tiposDocumento as $clave => $etiqueta)
                            <option value="{{ $clave }}" {{ $tipoDocumentoSeleccionado === $clave ? 'selected' : '' }}>
                                {{ $etiqueta }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-sm-auto">
                    <div class="input-group input-group-sm">
                        <input
                            type="text"
                            name="buscar"
                            class="form-control"
                            value="{{ $buscar }}"
                            placeholder="Buscar por nombre o doc..."
                        >
                        <button type="submit" class="btn btn-primary" title="Buscar">
                            <i class="bi bi-search"></i>
                        </button>
                        @if ($buscar !== '' || $tipoDocumentoSeleccionado !== '')
                            <a href="{{ route('admin.clientes.index') }}" class="btn btn-outline-secondary" title="Limpiar filtros">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th>Tipo Doc.</th>
                        <th>Número</th>
                        <th>Nombre o Razón Social</th>
                        <th>Dirección</th>
                        <th>Teléfono</th>
                        <th>Departamento</th>
                        <th class="text-center text-nowrap" style="width: 130px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($clientes as $indice => $cliente)
                        <tr>
                            <td>{{ $clientes->firstItem() + $indice }}</td>
                            <td><span class="badge text-bg-secondary">{{ $cliente->tipo_documento }}</span></td>
                            <td class="fw-semibold">{{ $cliente->numero_documento }}</td>
                            <td>{{ $cliente->nombre }}</td>
                            <td>{{ $cliente->direccion ?? '-' }}</td>
                            <td>{{ $cliente->telefono ?? '-' }}</td>
                            <td>{{ $cliente->departamento ?? '-' }}</td>
                            <td class="text-center text-nowrap">
                                <div class="d-inline-flex align-items-center justify-content-start gap-1" style="width: 104px;">
                                    <a
                                        href="{{ route('admin.clientes.show', $cliente) }}"
                                        class="btn btn-info btn-sm text-white d-inline-flex align-items-center justify-content-center p-0"
                                        style="width: 32px; height: 32px;"
                                        title="Ver detalle"
                                    >
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a
                                        href="{{ route('admin.clientes.edit', $cliente) }}"
                                        class="btn btn-warning btn-sm d-inline-flex align-items-center justify-content-center p-0"
                                        style="width: 32px; height: 32px;"
                                        title="Editar cliente"
                                    >
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    @if ($cliente->numero_documento !== '00000000')
                                        <button
                                            type="button"
                                            class="btn btn-danger btn-sm btn-eliminar-cliente d-inline-flex align-items-center justify-content-center p-0"
                                            style="width: 32px; height: 32px;"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEliminarCliente"
                                            data-action="{{ route('admin.clientes.destroy', $cliente) }}"
                                            data-nombre="{{ $cliente->nombre }}"
                                            title="Eliminar cliente"
                                        >
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-secondary">
                                <i class="bi bi-inbox fs-4 d-block mb-1"></i>
                                No se encontraron clientes registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($clientes->hasPages())
            <div class="card-footer d-flex justify-content-end">
                {{ $clientes->links() }}
            </div>
        @endif
    </div>

    <div class="modal fade" id="modalEliminarCliente" tabindex="-1" aria-labelledby="modalEliminarClienteLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <form id="formEliminarCliente" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="modalEliminarClienteLabel">Confirmar Eliminación</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-0">
                            ¿Estás seguro de eliminar al cliente <strong id="nombreClienteEliminar"></strong>?
                        </p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.btn-eliminar-cliente').forEach(function (boton) {
                boton.addEventListener('click', function () {
                    document.getElementById('formEliminarCliente').action = this.dataset.action;
                    document.getElementById('nombreClienteEliminar').textContent = this.dataset.nombre;
                });
            });
        });
    </script>
@stop
