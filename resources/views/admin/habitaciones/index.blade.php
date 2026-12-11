@extends('adminlte::page')

@section('title', 'Habitaciones')

@section('content_header')
    <div class="card w-100 mb-0 shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded bg-primary bg-opacity-10 text-primary p-2 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                    <i class="bi bi-door-closed fs-4"></i>
                </div>
                <div>
                    <h1 class="h4 mb-0 fw-bold">Habitaciones</h1>
                    <small class="text-secondary">Gestión de habitaciones, pisos, categorías y tarifas</small>
                </div>
            </div>
            <div class="ms-auto">
                <a href="{{ route('admin.habitaciones.create') }}" class="btn btn-primary px-3">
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
            <form method="GET" action="{{ route('admin.habitaciones.index') }}" class="row g-2 align-items-center">
                <div class="col-12 col-md-auto me-md-auto">
                    <h3 class="h6 mb-0 fw-semibold">Listado de Habitaciones</h3>
                </div>

                <div class="col-12 col-sm-auto">
                    <select name="piso_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Todos los pisos</option>
                        @foreach ($pisos as $piso)
                            <option value="{{ $piso->id }}" {{ (string) $pisoSeleccionado === (string) $piso->id ? 'selected' : '' }}>
                                {{ $piso->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-sm-auto">
                    <select name="estado" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Todos los estados</option>
                        @foreach ($estados as $codigo => $info)
                            <option value="{{ $codigo }}" {{ (string) $estadoSeleccionado === (string) $codigo ? 'selected' : '' }}>
                                {{ $info['titulo'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-sm-auto">
                    <div class="input-group input-group-sm">
                        <input type="text" name="buscar" class="form-control" value="{{ $buscar }}" placeholder="Buscar número o detalle...">
                        <button type="submit" class="btn btn-primary" title="Buscar"><i class="bi bi-search"></i></button>
                        @if ($buscar !== '' || filled($pisoSeleccionado) || filled($estadoSeleccionado))
                            <a href="{{ route('admin.habitaciones.index') }}" class="btn btn-outline-secondary" title="Limpiar"><i class="bi bi-x-lg"></i></a>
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
                        <th>Habitación</th>
                        <th>Piso / Nivel</th>
                        <th>Categoría</th>
                        <th>Detalle</th>
                        <th class="text-end">Precio / Noche</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center text-nowrap" style="width: 130px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($habitaciones as $indice => $hab)
                        @php($info = $hab->infoEstado())
                        <tr>
                            <td>{{ $habitaciones->firstItem() + $indice }}</td>
                            <td class="fw-bold">{{ $hab->numero }}</td>
                            <td>{{ $hab->piso?->nombre ?? '-' }}</td>
                            <td>{{ $hab->categoria?->nombre ?? '-' }}</td>
                            <td>{{ $hab->detalle ?? '-' }}</td>
                            <td class="text-end fw-semibold">S/ {{ number_format($hab->precioEfectivo(), 2) }}</td>
                            <td class="text-center">
                                <span class="badge text-bg-{{ $info['color'] }}">{{ $info['nombre'] }}</span>
                            </td>
                            <td class="text-center text-nowrap">
                                <div class="d-inline-flex align-items-center justify-content-start gap-1" style="width: 104px;">
                                    <a href="{{ route('admin.habitaciones.show', $hab) }}" class="btn btn-info btn-sm text-white d-inline-flex align-items-center justify-content-center p-0" style="width: 32px; height: 32px;" title="Ver detalle">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.habitaciones.edit', $hab) }}" class="btn btn-warning btn-sm d-inline-flex align-items-center justify-content-center p-0" style="width: 32px; height: 32px;" title="Editar habitación">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <button type="button" class="btn btn-danger btn-sm btn-eliminar-item d-inline-flex align-items-center justify-content-center p-0" style="width: 32px; height: 32px;" data-bs-toggle="modal" data-bs-target="#modalEliminarHab" data-action="{{ route('admin.habitaciones.destroy', $hab) }}" data-nombre="Habitación {{ $hab->numero }}" title="Eliminar habitación">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-secondary">No hay habitaciones registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($habitaciones->hasPages())
            <div class="card-footer d-flex justify-content-end">{{ $habitaciones->links() }}</div>
        @endif
    </div>

    <div class="modal fade" id="modalEliminarHab" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <form id="formEliminarHab" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Confirmar Eliminación</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-0">¿Deseas eliminar la <strong id="nombreEliminarHab"></strong>?</p>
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
                    document.getElementById('formEliminarHab').action = this.dataset.action;
                    document.getElementById('nombreEliminarHab').textContent = this.dataset.nombre;
                });
            });
        });
    </script>
@stop
