@extends('adminlte::page')

@section('title', 'Detalle del Piso')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="h4 mb-0 fw-bold">Detalle del Piso</h1>
            <small class="text-secondary">Pisos / Niveles / {{ $piso->nombre }}</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.pisos.edit', $piso) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square me-1"></i> Editar</a>
            <a href="{{ route('admin.pisos.index') }}" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i> Volver</a>
        </div>
    </div>
@stop

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h3 class="h6 mb-0 fw-bold">{{ $piso->nombre }}</h3>
        </div>
        <div class="card-body">
            <p class="mb-2"><strong>Descripción:</strong> {{ $piso->descripcion ?? 'Sin descripción' }}</p>
            <p class="mb-3">
                <strong>Estado:</strong>
                <span class="badge {{ $piso->activo ? 'text-bg-success' : 'text-bg-secondary' }}">
                    {{ $piso->activo ? 'Activo' : 'Inactivo' }}
                </span>
            </p>
            <h6 class="fw-bold">Habitaciones asignadas ({{ $piso->habitaciones->count() }})</h6>
            <div class="table-responsive">
                <table class="table table-sm table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>Número</th>
                            <th>Categoría</th>
                            <th>Detalle</th>
                            <th>Precio / noche</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($piso->habitaciones as $hab)
                            <tr>
                                <td class="fw-semibold">{{ $hab->numero }}</td>
                                <td>{{ $hab->categoria?->nombre ?? '-' }}</td>
                                <td>{{ $hab->detalle ?? '-' }}</td>
                                <td>S/ {{ number_format($hab->precioEfectivo(), 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-secondary py-2">No hay habitaciones en este piso.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@stop
