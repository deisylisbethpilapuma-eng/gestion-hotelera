@extends('adminlte::page')

@section('title', 'Detalle de Recepción')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="h4 mb-0 fw-bold">Detalle de Hospedaje #{{ $recepcion->id }}</h1>
            <small class="text-secondary">Habitación {{ $recepcion->habitacion?->numero }}</small>
        </div>
        <a href="{{ route('admin.recepciones.index') }}" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Volver
        </a>
    </div>
@stop

@section('content')
    <div class="row g-3">
        <div class="col-12 col-lg-7">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="h6 mb-0 fw-bold">Información de Estadía</h3>
                    <span class="badge {{ $recepcion->estado === 0 ? 'text-bg-danger' : 'text-bg-success' }}">
                        {{ $recepcion->estado === 0 ? 'Hospedado' : 'Finalizado' }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6"><strong>Habitación:</strong> {{ $recepcion->habitacion?->numero }} ({{ $recepcion->habitacion?->categoria?->nombre }})</div>
                        <div class="col-md-6"><strong>Piso:</strong> {{ $recepcion->habitacion?->piso?->nombre }}</div>
                        <div class="col-md-6"><strong>Huésped:</strong> {{ $recepcion->cliente?->nombre }}</div>
                        <div class="col-md-6"><strong>Documento:</strong> {{ $recepcion->cliente?->tipo_documento }} {{ $recepcion->cliente?->numero_documento }}</div>
                        <div class="col-md-6"><strong>Entrada:</strong> {{ $recepcion->fecha_entrada?->format('d/m/Y') }} {{ substr($recepcion->hora_entrada, 0, 5) }}</div>
                        <div class="col-md-6"><strong>Salida Programada:</strong> {{ $recepcion->fecha_salida?->format('d/m/Y') }} {{ substr($recepcion->hora_salida, 0, 5) }}</div>
                        <div class="col-md-6"><strong>Tipo de Tarifa:</strong> {{ $recepcion->tipo_tarifa }} {{ $recepcion->es_cortesia ? '(Cortesía)' : '' }}</div>
                        <div class="col-md-6"><strong>Registrado por:</strong> {{ $recepcion->usuario?->name }}</div>
                        @if ($recepcion->observacion)
                            <div class="col-12"><strong>Observación:</strong> {{ $recepcion->observacion }}</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h3 class="h6 mb-0 fw-bold">Resumen y Pagos</h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-1"><span>Precio Total:</span><strong>S/ {{ number_format((float) $recepcion->precio, 2) }}</strong></div>
                    <div class="d-flex justify-content-between mb-1"><span>Adelanto / Pagado:</span><strong class="text-success">S/ {{ number_format((float) $recepcion->adelanto, 2) }}</strong></div>
                    <div class="d-flex justify-content-between border-top pt-2 mb-3"><span>Saldo Pendiente:</span><strong class="text-danger">S/ {{ number_format((float) $recepcion->saldo, 2) }}</strong></div>

                    <h6 class="small text-uppercase fw-bold text-secondary">Desglose de Pagos</h6>
                    <ul class="list-group list-group-flush">
                        @forelse ($recepcion->pagos as $pago)
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                <span>{{ $pago->metodo_pago }} @if($pago->referencia)<small class="text-secondary">({{ $pago->referencia }})</small>@endif</span>
                                <strong>S/ {{ number_format((float) $pago->monto, 2) }}</strong>
                            </li>
                        @empty
                            <li class="list-group-item px-0 text-secondary small">Sin pagos registrados.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
@stop
