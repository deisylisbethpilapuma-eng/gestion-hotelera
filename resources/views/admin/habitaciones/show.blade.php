@extends('adminlte::page')

@section('title', 'Detalle de Habitación')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="h4 mb-0 fw-bold">Detalle de Habitación {{ $habitacion->numero }}</h1>
            <small class="text-secondary">Habitaciones / Información completa</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.habitaciones.edit', $habitacion) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square me-1"></i> Editar</a>
            <a href="{{ route('admin.habitaciones.index') }}" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i> Volver</a>
        </div>
    </div>
@stop

@section('content')
    @php($info = $habitacion->infoEstado())
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8 col-xl-7">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="h6 mb-0 fw-bold">Habitación {{ $habitacion->numero }}</h3>
                    <span class="badge text-bg-{{ $info['color'] }}">{{ $info['nombre'] }}</span>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="small text-secondary text-uppercase fw-semibold">Piso / Nivel</div>
                            <div class="fw-semibold mt-1">{{ $habitacion->piso?->nombre ?? '-' }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="small text-secondary text-uppercase fw-semibold">Categoría</div>
                            <div class="fw-semibold mt-1">{{ $habitacion->categoria?->nombre ?? '-' }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="small text-secondary text-uppercase fw-semibold">Detalle / Equipamiento</div>
                            <div class="mt-1">{{ $habitacion->detalle ?? 'Sin detalle' }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="small text-secondary text-uppercase fw-semibold">Precio por Noche</div>
                            <div class="fw-bold text-primary mt-1">S/ {{ number_format($habitacion->precioEfectivo(), 2) }}</div>
                        </div>
                        @if ($habitacion->notas_estado)
                            <div class="col-12">
                                <div class="small text-secondary text-uppercase fw-semibold">Nota Operativa</div>
                                <div class="mt-1">{{ $habitacion->notas_estado }}</div>
                            </div>
                        @endif
                    </div>

                    @if ($habitacion->recepcionActiva)
                        <hr>
                        <h6 class="fw-bold mb-2">Hospedaje Activo</h6>
                        <p class="mb-1"><strong>Huésped:</strong> {{ $habitacion->recepcionActiva->cliente?->nombre }}</p>
                        <p class="mb-0">
                            <strong>Salida programada:</strong>
                            {{ $habitacion->recepcionActiva->fecha_salida?->format('d/m/Y') }} {{ substr($habitacion->recepcionActiva->hora_salida, 0, 5) }}
                        </p>
                    @endif
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.recepcion.index', ['piso' => $habitacion->piso_id]) }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-grid me-1"></i> Ver en Recepción
                    </a>
                </div>
            </div>
        </div>
    </div>
@stop
