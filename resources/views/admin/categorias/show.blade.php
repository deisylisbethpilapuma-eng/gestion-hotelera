@extends('adminlte::page')

@section('title', 'Detalle de Categoría')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="h4 mb-0 fw-bold">Detalle de Categoría</h1>
            <small class="text-secondary">Categorías / {{ $categoria->nombre }}</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.categorias.edit', $categoria) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square me-1"></i> Editar</a>
            <a href="{{ route('admin.categorias.index') }}" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i> Volver</a>
        </div>
    </div>
@stop

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h3 class="h6 mb-0 fw-bold">{{ $categoria->nombre }}</h3>
        </div>
        <div class="card-body">
            <div class="row g-3 mb-3">
                <div class="col-md-4"><strong>Precio base / noche:</strong> S/ {{ number_format((float) $categoria->precio_noche, 2) }}</div>
                <div class="col-md-4"><strong>Capacidad:</strong> {{ $categoria->capacidad }} huéspedes</div>
                <div class="col-md-4">
                    <strong>Estado:</strong>
                    <span class="badge {{ $categoria->activo ? 'text-bg-success' : 'text-bg-secondary' }}">
                        {{ $categoria->activo ? 'Activa' : 'Inactiva' }}
                    </span>
                </div>
                <div class="col-12"><strong>Descripción:</strong> {{ $categoria->descripcion ?? 'Sin descripción' }}</div>
            </div>

            <h6 class="fw-bold">Habitaciones en esta categoría ({{ $categoria->habitaciones->count() }})</h6>
            <div class="table-responsive">
                <table class="table table-sm table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>Número</th>
                            <th>Piso</th>
                            <th>Detalle</th>
                            <th>Precio efectivo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categoria->habitaciones as $hab)
                            <tr>
                                <td class="fw-semibold">{{ $hab->numero }}</td>
                                <td>{{ $hab->piso?->nombre ?? '-' }}</td>
                                <td>{{ $hab->detalle ?? '-' }}</td>
                                <td>S/ {{ number_format($hab->precioEfectivo(), 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-secondary py-2">No hay habitaciones asignadas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@stop
