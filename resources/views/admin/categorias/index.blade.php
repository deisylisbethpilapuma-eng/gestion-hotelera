@extends('adminlte::page')

@section('title', 'Categorías')

@section('content_header')
    <div class="card w-100 mb-0 shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded bg-primary bg-opacity-10 text-primary p-2 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                    <i class="bi bi-tags fs-4"></i>
                </div>
                <div>
                    <h1 class="h4 mb-0 fw-bold">Categorías</h1>
                    <small class="text-secondary">Tipos de habitación y tarifas base por noche</small>
                </div>
            </div>
            <div class="ms-auto">
                <a href="{{ route('admin.categorias.create') }}" class="btn btn-primary px-3">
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
            <form method="GET" action="{{ route('admin.categorias.index') }}" class="row g-2 align-items-center">
                <div class="col-12 col-md-auto me-md-auto">
                    <h3 class="h6 mb-0 fw-semibold">Listado de Categorías</h3>
                </div>
                <div class="col-12 col-sm-auto">
                    <div class="input-group input-group-sm">
                        <input type="text" name="buscar" class="form-control" value="{{ $buscar }}" placeholder="Buscar categoría...">
                        <button type="submit" class="btn btn-primary" title="Buscar"><i class="bi bi-search"></i></button>
                        @if ($buscar !== '')
                            <a href="{{ route('admin.categorias.index') }}" class="btn btn-outline-secondary" title="Limpiar"><i class="bi bi-x-lg"></i></a>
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
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th class="text-end">Precio / Noche</th>
                        <th class="text-center">Capacidad</th>
                        <th class="text-center">Habitaciones</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center text-nowrap" style="width: 130px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categorias as $indice => $categoria)
                        <tr>
                            <td>{{ $categorias->firstItem() + $indice }}</td>
                            <td class="fw-semibold">{{ $categoria->nombre }}</td>
                            <td>{{ $categoria->descripcion ?? '-' }}</td>
                            <td class="text-end fw-semibold">S/ {{ number_format((float) $categoria->precio_noche, 2) }}</td>
                            <td class="text-center">{{ $categoria->capacidad }} pers.</td>
                            <td class="text-center"><span class="badge text-bg-info">{{ $categoria->habitaciones_count }}</span></td>
                            <td class="text-center">
                                <span class="badge {{ $categoria->activo ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $categoria->activo ? 'Activa' : 'Inactiva' }}
                                </span>
                            </td>
                            <td class="text-center text-nowrap">
                                <div class="d-inline-flex align-items-center justify-content-start gap-1" style="width: 104px;">
                                    <a href="{{ route('admin.categorias.show', $categoria) }}" class="btn btn-info btn-sm text-white d-inline-flex align-items-center justify-content-center p-0" style="width: 32px; height: 32px;" title="Ver detalle">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.categorias.edit', $categoria) }}" class="btn btn-warning btn-sm d-inline-flex align-items-center justify-content-center p-0" style="width: 32px; height: 32px;" title="Editar categoría">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <button type="button" class="btn btn-danger btn-sm btn-eliminar-item d-inline-flex align-items-center justify-content-center p-0" style="width: 32px; height: 32px;" data-bs-toggle="modal" data-bs-target="#modalEliminarCategoria" data-action="{{ route('admin.categorias.destroy', $categoria) }}" data-nombre="{{ $categoria->nombre }}" title="Eliminar categoría">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-secondary">No hay categorías registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($categorias->hasPages())
            <div class="card-footer d-flex justify-content-end">{{ $categorias->links() }}</div>
        @endif
    </div>

    <div class="modal fade" id="modalEliminarCategoria" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <form id="formEliminarCategoria" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Confirmar Eliminación</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-0">¿Deseas eliminar la categoría <strong id="nombreEliminarCategoria"></strong>?</p>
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
            document.querySelectorAll('.btn-eliminar-item').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    document.getElementById('formEliminarCategoria').action = this.dataset.action;
                    document.getElementById('nombreEliminarCategoria').textContent = this.dataset.nombre;
                });
            });
        });
    </script>
@stop
