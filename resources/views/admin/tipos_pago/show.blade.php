@extends('adminlte::page')

@section('title', 'Detalle de Tipo de Pago')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="h4 mb-0 fw-bold">Detalle de Tipo de Pago</h1>
            <small class="text-secondary">Tipos de Pago / {{ $tipoPago->nombre }}</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.tipos_pago.edit', $tipoPago) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square me-1"></i> Editar</a>
            <a href="{{ route('admin.tipos_pago.index') }}" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i> Volver</a>
        </div>
    </div>
@stop

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8 col-xl-7">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="h6 mb-0 fw-bold">{{ $tipoPago->nombre }}</h3>
                    <span class="badge {{ $tipoPago->activo ? 'text-bg-success' : 'text-bg-secondary' }}">
                        {{ $tipoPago->activo ? 'Activo' : 'Inactivo' }}
                    </span>
                </div>

                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="small text-secondary text-uppercase fw-semibold">Categoría</div>
                            <div class="mt-1 fw-semibold">{{ $categorias[$tipoPago->categoria] ?? $tipoPago->categoria }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="small text-secondary text-uppercase fw-semibold">Banco / Entidad</div>
                            <div class="mt-1">{{ $tipoPago->banco ?? 'No registrado' }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="small text-secondary text-uppercase fw-semibold">Titular</div>
                            <div class="mt-1">{{ $tipoPago->titular ?? 'No registrado' }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="small text-secondary text-uppercase fw-semibold">Celular / Cuenta / CCI</div>
                            <div class="mt-1 fw-bold">{{ $tipoPago->numero_cuenta ?? 'No registrado' }}</div>
                        </div>
                        <div class="col-12">
                            <div class="small text-secondary text-uppercase fw-semibold">Instrucciones</div>
                            <div class="mt-1">{{ $tipoPago->instrucciones ?? 'Sin instrucciones' }}</div>
                        </div>
                        @if ($tipoPago->qr_ruta)
                            <div class="col-12 text-center pt-2">
                                <div class="small text-secondary text-uppercase fw-semibold mb-2">Código QR</div>
                                <img src="{{ asset($tipoPago->qr_ruta) }}" alt="QR {{ $tipoPago->nombre }}" class="img-thumbnail shadow-sm" style="max-height: 220px;">
                            </div>
                        @endif
                    </div>
                </div>

                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.tipos_pago.index') }}" class="btn btn-secondary">Cerrar</a>
                    <a href="{{ route('admin.tipos_pago.edit', $tipoPago) }}" class="btn btn-primary">
                        <i class="bi bi-pencil-square me-1"></i> Editar
                    </a>
                </div>
            </div>
        </div>
    </div>
@stop
