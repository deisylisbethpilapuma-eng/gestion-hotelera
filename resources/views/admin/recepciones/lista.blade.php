@extends('adminlte::page')

@section('title', 'Gestión de Reservas')

@section('content_header')
    <div class="card w-100 mb-0 shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded bg-primary bg-opacity-10 text-primary p-2 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                    <i class="bi bi-journal-check fs-4"></i>
                </div>
                <div>
                    <h1 class="h4 mb-0 fw-bold">Gestión de Reservas y Hospedajes</h1>
                    <small class="text-secondary">Historial de check-in, estadías activas y check-out</small>
                </div>
            </div>
            <div class="ms-auto">
                <a href="{{ route('admin.recepcion.index') }}" class="btn btn-primary px-3">
                    <i class="bi bi-grid me-1"></i> Ir a Recepción
                </a>
            </div>
        </div>
    </div>
@stop

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <form method="GET" action="{{ route('admin.recepciones.index') }}" class="row g-2 align-items-center">
                <div class="col-12 col-md-auto me-md-auto">
                    <h3 class="h6 mb-0 fw-semibold">Listado de Hospedajes</h3>
                </div>
                <div class="col-12 col-sm-auto">
                    <select name="estado" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Todos los estados</option>
                        <option value="0" {{ (string) $estado === '0' ? 'selected' : '' }}>Hospedado</option>
                        <option value="1" {{ (string) $estado === '1' ? 'selected' : '' }}>Finalizado</option>
                    </select>
                </div>
                <div class="col-12 col-sm-auto">
                    <div class="input-group input-group-sm">
                        <input type="text" name="buscar" class="form-control" value="{{ $buscar }}" placeholder="Buscar huésped o habitación...">
                        <button type="submit" class="btn btn-primary" title="Buscar"><i class="bi bi-search"></i></button>
                        @if ($buscar !== '' || $estado !== '')
                            <a href="{{ route('admin.recepciones.index') }}" class="btn btn-outline-secondary" title="Limpiar"><i class="bi bi-x-lg"></i></a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Habitación</th>
                        <th>Cliente / Huésped</th>
                        <th>Entrada</th>
                        <th>Salida</th>
                        <th class="text-end">Total</th>
                        <th class="text-end">Adelanto</th>
                        <th class="text-end">Saldo</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center text-nowrap" style="width: 110px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recepciones as $indice => $rec)
                        <tr>
                            <td>{{ $recepciones->firstItem() + $indice }}</td>
                            <td class="fw-bold">{{ $rec->habitacion?->numero }} <small class="text-secondary fw-normal">({{ $rec->habitacion?->categoria?->nombre }})</small></td>
                            <td>{{ $rec->cliente?->nombre }}</td>
                            <td>{{ $rec->fecha_entrada?->format('d/m/Y') }} {{ substr($rec->hora_entrada, 0, 5) }}</td>
                            <td>{{ $rec->fecha_salida?->format('d/m/Y') }} {{ substr($rec->hora_salida, 0, 5) }}</td>
                            <td class="text-end">S/ {{ number_format((float) $rec->precio, 2) }}</td>
                            <td class="text-end text-success">S/ {{ number_format((float) $rec->adelanto, 2) }}</td>
                            <td class="text-end {{ (float) $rec->saldo > 0 ? 'text-danger fw-bold' : '' }}">S/ {{ number_format((float) $rec->saldo, 2) }}</td>
                            <td class="text-center">
                                @if ($rec->estado === \App\Models\Recepcion::ESTADO_HOSPEDADO)
                                    <span class="badge text-bg-danger">Hospedado</span>
                                @else
                                    <span class="badge text-bg-success">Finalizado</span>
                                @endif
                            </td>
                            <td class="text-center text-nowrap">
                                <div class="d-inline-flex align-items-center justify-content-start gap-1" style="width: 72px;">
                                    <a href="{{ route('admin.recepciones.show', $rec) }}" class="btn btn-info btn-sm text-white d-inline-flex align-items-center justify-content-center p-0" style="width: 32px; height: 32px;" title="Ver detalle">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if ($rec->comprobanteEmitido)
                                        <a href="{{ route('admin.comprobantes.show', $rec->comprobanteEmitido) }}" class="btn btn-success btn-sm d-inline-flex align-items-center justify-content-center p-0" style="width: 32px; height: 32px;" title="Ver comprobante {{ $rec->comprobanteEmitido->numeroCompleto() }}">
                                            <i class="bi bi-file-earmark-check"></i>
                                        </a>
                                    @else
                                        <a href="{{ route('admin.comprobantes.create', ['recepcion_id' => $rec->id]) }}" class="btn btn-primary btn-sm d-inline-flex align-items-center justify-content-center p-0" style="width: 32px; height: 32px;" title="Emitir comprobante">
                                            <i class="bi bi-receipt-cutoff"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-4 text-secondary">No hay recepciones registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($recepciones->hasPages())
            <div class="card-footer d-flex justify-content-end">{{ $recepciones->links() }}</div>
        @endif
    </div>
@stop
