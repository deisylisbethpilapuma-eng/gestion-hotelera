@extends('adminlte::page')

@section('title', 'Detalle del Cliente')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="h4 mb-0 fw-bold">Detalle del Cliente</h1>
            <small class="text-secondary">Clientes &amp; Huéspedes / {{ $cliente->nombre }}</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.clientes.edit', $cliente) }}" class="btn btn-warning btn-sm">
                <i class="bi bi-pencil-square me-1"></i> Editar
            </a>
            <a href="{{ route('admin.clientes.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Volver al listado
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8 col-xl-7">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0 fw-bold">
                        <i class="bi bi-person-vcard me-2 text-primary"></i> Información del Cliente / Huésped
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="small text-secondary text-uppercase fw-semibold">Tipo Documento de Identidad</div>
                            <div class="mt-1">
                                <span class="badge text-bg-secondary">
                                    {{ $tiposDocumento[$cliente->tipo_documento] ?? $cliente->tipo_documento }}
                                </span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="small text-secondary text-uppercase fw-semibold">Número</div>
                            <div class="fs-6 fw-bold mt-1">{{ $cliente->numero_documento }}</div>
                        </div>

                        <div class="col-12">
                            <div class="small text-secondary text-uppercase fw-semibold">Nombre o Razón Social</div>
                            <div class="fs-6 fw-semibold mt-1">{{ $cliente->nombre }}</div>
                        </div>

                        <div class="col-md-6">
                            <div class="small text-secondary text-uppercase fw-semibold">Dirección</div>
                            <div class="mt-1">{{ $cliente->direccion ?? 'No registrada' }}</div>
                        </div>

                        <div class="col-md-6">
                            <div class="small text-secondary text-uppercase fw-semibold">Teléfono</div>
                            <div class="mt-1">{{ $cliente->telefono ?? 'No registrado' }}</div>
                        </div>

                        <div class="col-12">
                            <div class="small text-secondary text-uppercase fw-semibold">Departamento</div>
                            <div class="mt-1">{{ $cliente->departamento ?? 'No especificado' }}</div>
                        </div>

                        <div class="col-md-6">
                            <div class="small text-secondary text-uppercase fw-semibold">Fecha de Registro</div>
                            <div class="mt-1">{{ $cliente->created_at?->format('d/m/Y H:i') ?? '-' }}</div>
                        </div>

                        <div class="col-md-6">
                            <div class="small text-secondary text-uppercase fw-semibold">Última Actualización</div>
                            <div class="mt-1">{{ $cliente->updated_at?->format('d/m/Y H:i') ?? '-' }}</div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.clientes.index') }}" class="btn btn-secondary">Cerrar</a>
                    <a href="{{ route('admin.clientes.edit', $cliente) }}" class="btn btn-primary">
                        <i class="bi bi-pencil-square me-1"></i> Editar Cliente
                    </a>
                </div>
            </div>
        </div>
    </div>
@stop
