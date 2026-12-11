@extends('adminlte::page')

@section('title', 'Boletas & Notas de Venta')

@section('content_header')
    <div class="card w-100 mb-0 shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded bg-primary bg-opacity-10 text-primary p-2 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                    <i class="bi bi-receipt-cutoff fs-4"></i>
                </div>
                <div>
                    <h1 class="h4 mb-0 fw-bold">Boletas &amp; Notas de Venta</h1>
                    <small class="text-secondary">Emisión, control de series e impresión de boletas y notas de venta</small>
                </div>
            </div>
            <div class="ms-auto">
                <a href="{{ route('admin.comprobantes.create') }}" class="btn btn-primary px-3">
                    <i class="bi bi-plus-lg me-1"></i> Nuevo Comprobante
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

    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3">
            <div class="card shadow-sm h-100 mb-0">
                <div class="card-body">
                    <small class="text-secondary d-block">Total Emitidos</small>
                    <h4 class="fw-bold mb-0">{{ $resumen['total_emitidos'] }}</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm h-100 mb-0">
                <div class="card-body">
                    <small class="text-secondary d-block">Boletas de Venta</small>
                    <h4 class="fw-bold text-info-emphasis mb-0">{{ $resumen['boletas'] }}</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm h-100 mb-0">
                <div class="card-body">
                    <small class="text-secondary d-block">Notas de Venta</small>
                    <h4 class="fw-bold text-secondary mb-0">{{ $resumen['notas_venta'] }}</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm h-100 mb-0">
                <div class="card-body">
                    <small class="text-secondary d-block">Total Cobrado (S/)</small>
                    <h4 class="fw-bold text-primary mb-0">S/ {{ number_format($resumen['monto_total_soles'], 2) }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">
            <form method="GET" action="{{ route('admin.comprobantes.index') }}" class="row g-2 align-items-center">
                <div class="col-12 col-md-auto me-md-auto">
                    <h3 class="h6 mb-0 fw-semibold">Listado de Boletas &amp; Notas de Venta</h3>
                </div>

                <div class="col-auto d-flex align-items-center gap-2">
                    <label for="por_pagina" class="form-label mb-0 small text-secondary">Mostrar</label>
                    <select name="por_pagina" id="por_pagina" class="form-select form-select-sm" onchange="this.form.submit()">
                        @foreach ([10, 25, 50, 100] as $cantidad)
                            <option value="{{ $cantidad }}" {{ $porPagina === $cantidad ? 'selected' : '' }}>{{ $cantidad }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-sm-auto">
                    <select name="tipo_comprobante" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Todos los tipos</option>
                        @foreach ($tipos as $clave => $info)
                            <option value="{{ $clave }}" {{ $tipoSeleccionado === $clave ? 'selected' : '' }}>
                                {{ $info['nombre'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-sm-auto">
                    <select name="estado" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Todos los estados</option>
                        @foreach ($estados as $clave => $etiqueta)
                            <option value="{{ $clave }}" {{ $estadoSeleccionado === $clave ? 'selected' : '' }}>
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
                            placeholder="Buscar serie, número o cliente..."
                        >
                        <button type="submit" class="btn btn-primary" title="Buscar">
                            <i class="bi bi-search"></i>
                        </button>
                        @if ($buscar !== '' || $tipoSeleccionado !== '' || $estadoSeleccionado !== '')
                            <a href="{{ route('admin.comprobantes.index') }}" class="btn btn-outline-secondary" title="Limpiar filtros">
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
                        <th style="width: 55px;">#</th>
                        <th>Documento</th>
                        <th>Fecha Emisión</th>
                        <th>Cliente / Documento</th>
                        <th>Método de Pago</th>
                        <th class="text-end">Subtotal</th>
                        <th class="text-end">IGV (18%)</th>
                        <th class="text-end">Total</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center text-nowrap" style="width: 150px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($comprobantes as $indice => $comp)
                        @php
                            $badgeEstado = $comp->estado === 'ANULADO' ? 'text-bg-danger' : 'text-bg-success';
                            $badgeTipo = $comp->tipo_comprobante === 'BOLETA' ? 'text-bg-info' : 'text-bg-secondary';
                            $etiquetaTipo = $comp->tipo_comprobante === 'BOLETA' ? 'BOLETA' : 'NOTA DE VENTA';
                            $simbolo = $comp->simboloMoneda();
                        @endphp
                        <tr>
                            <td>{{ $comprobantes->firstItem() + $indice }}</td>
                            <td class="text-nowrap">
                                <span class="badge {{ $badgeTipo }} me-1">
                                    {{ $etiquetaTipo }}
                                </span>
                                <span class="fw-bold">{{ $comp->numeroCompleto() }}</span>
                            </td>
                            <td class="text-nowrap">{{ $comp->fecha_emision?->format('d/m/Y') }}</td>
                            <td>
                                <div class="fw-semibold">{{ $comp->cliente?->nombre ?? '-' }}</div>
                                <small class="text-secondary">
                                    {{ $comp->cliente?->tipo_documento }}: {{ $comp->cliente?->numero_documento }}
                                </small>
                            </td>
                            <td>
                                <span class="small">{{ $comp->metodo_pago }}</span>
                                @if ($comp->afectar_caja)
                                    <span class="badge text-bg-light border text-secondary ms-1" title="Registrado en Caja">Caja</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">{{ $simbolo }} {{ number_format((float) $comp->op_gravadas, 2) }}</td>
                            <td class="text-end text-nowrap">{{ $simbolo }} {{ number_format((float) $comp->igv, 2) }}</td>
                            <td class="text-end fw-bold text-nowrap">{{ $simbolo }} {{ number_format((float) $comp->total, 2) }}</td>
                            <td class="text-center">
                                <span class="badge {{ $badgeEstado }}">
                                    {{ $estados[$comp->estado] ?? $comp->estado }}
                                </span>
                            </td>
                            <td class="text-center text-nowrap">
                                <div class="d-inline-flex align-items-center justify-content-start gap-1" style="width: 136px;">
                                    <a
                                        href="{{ route('admin.comprobantes.show', $comp) }}"
                                        class="btn btn-info btn-sm text-white d-inline-flex align-items-center justify-content-center p-0"
                                        style="width: 32px; height: 32px;"
                                        title="Ver / Detalle"
                                    >
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a
                                        href="{{ route('admin.comprobantes.show', ['comprobante' => $comp, 'imprimir' => 1]) }}"
                                        class="btn btn-secondary btn-sm d-inline-flex align-items-center justify-content-center p-0"
                                        style="width: 32px; height: 32px;"
                                        title="Imprimir"
                                    >
                                        <i class="bi bi-printer"></i>
                                    </a>
                                    <a
                                        href="{{ route('admin.comprobantes.edit', $comp) }}"
                                        class="btn btn-warning btn-sm d-inline-flex align-items-center justify-content-center p-0"
                                        style="width: 32px; height: 32px;"
                                        title="Editar"
                                    >
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <button
                                        type="button"
                                        class="btn btn-danger btn-sm btn-eliminar-item d-inline-flex align-items-center justify-content-center p-0"
                                        style="width: 32px; height: 32px;"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEliminarComprobante"
                                        data-action="{{ route('admin.comprobantes.destroy', $comp) }}"
                                        data-nombre="{{ $comp->numeroCompleto() }}"
                                        title="Eliminar comprobante"
                                    >
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-4 text-secondary">
                                No hay registros aún. Haz clic en <strong>Nuevo Comprobante</strong> para emitir una Boleta o Nota de Venta.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($comprobantes->hasPages())
            <div class="card-footer d-flex justify-content-end">
                {{ $comprobantes->links() }}
            </div>
        @endif
    </div>

    <div class="modal fade" id="modalEliminarComprobante" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <form id="formEliminarComprobante" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Confirmar Eliminación</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-0">¿Deseas eliminar el comprobante <strong id="nombreEliminarComprobante"></strong>?</p>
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
                    document.getElementById('formEliminarComprobante').action = this.dataset.action;
                    document.getElementById('nombreEliminarComprobante').textContent = this.dataset.nombre;
                });
            });
        });
    </script>
@stop
