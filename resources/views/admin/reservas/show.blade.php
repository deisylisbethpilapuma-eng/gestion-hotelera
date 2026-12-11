@extends('adminlte::page')

@section('title', 'Detalle de Reserva')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="h4 mb-0 fw-bold">Reserva #{{ $reserva->id }}</h1>
            <small class="text-secondary">Habitación {{ $reserva->habitacion?->numero }} &bull; {{ $reserva->cliente?->nombre }}</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.calendario', ['mes' => $reserva->fecha_entrada?->format('Y-m')]) }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-calendar3 me-1"></i> Ver en Calendario
            </a>
            <a href="{{ route('admin.reservas.edit', $reserva) }}" class="btn btn-warning btn-sm">
                <i class="bi bi-pencil-square me-1"></i> Editar
            </a>
            <a href="{{ route('admin.reservas.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Listado
            </a>
        </div>
    </div>
@stop

@section('content')
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    @php($info = $estados[$reserva->estado] ?? ['titulo' => $reserva->estado, 'color' => 'secondary'])

    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="h6 mb-0 fw-bold">Información de la Reserva</h3>
                    <span class="badge text-bg-{{ $info['color'] }}">{{ $info['titulo'] }}</span>
                </div>

                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6"><strong>Habitación:</strong> {{ $reserva->habitacion?->numero }} ({{ $reserva->habitacion?->categoria?->nombre }})</div>
                        <div class="col-md-6"><strong>Piso:</strong> {{ $reserva->habitacion?->piso?->nombre }}</div>
                        <div class="col-md-6"><strong>Cliente / Empresa:</strong> {{ $reserva->cliente?->nombre }}</div>
                        <div class="col-md-6"><strong>Documento:</strong> {{ $reserva->cliente?->tipo_documento }} {{ $reserva->cliente?->numero_documento }}</div>
                        <div class="col-md-6"><strong>Entrada Programada:</strong> {{ $reserva->fecha_entrada?->format('d/m/Y') }} {{ substr($reserva->hora_entrada, 0, 5) }}</div>
                        <div class="col-md-6"><strong>Salida Programada:</strong> {{ $reserva->fecha_salida?->format('d/m/Y') }} {{ substr($reserva->hora_salida, 0, 5) }}</div>
                        <div class="col-md-4"><strong>Tarifa:</strong> {{ $reserva->tipo_tarifa }}</div>
                        <div class="col-md-4"><strong>Precio Estimado:</strong> S/ {{ number_format((float) $reserva->precio_estimado, 2) }}</div>
                        <div class="col-md-4"><strong>Adelanto:</strong> <span class="text-success fw-bold">S/ {{ number_format((float) $reserva->adelanto, 2) }}</span></div>
                        @if ($reserva->observacion)
                            <div class="col-12"><strong>Observación:</strong> {{ $reserva->observacion }}</div>
                        @endif
                    </div>
                </div>

                <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <span class="small text-secondary">Registrada por {{ $reserva->usuario?->name ?? 'Sistema' }}</span>

                    <div class="d-flex gap-2">
                        @if ($reserva->estaActiva())
                            <form action="{{ route('admin.reservas.checkin', $reserva) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-box-arrow-in-right me-1"></i> Pasar a Check-In
                                </button>
                            </form>
                        @elseif ($reserva->recepcion_id)
                            <a href="{{ route('admin.recepciones.show', $reserva->recepcion_id) }}" class="btn btn-outline-primary">
                                <i class="bi bi-receipt me-1"></i> Ver Hospedaje #{{ $reserva->recepcion_id }}
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
