@extends('adminlte::page')

@section('title', 'Detalle de Caja #' . $arqueo->id)

@section('css')
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
@stop

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="h4 mb-0 fw-bold">Arqueo de Caja #{{ $arqueo->id }} &mdash; {{ $arqueo->caja?->nombre }}</h1>
            <small class="text-secondary">
                Responsable: <strong>{{ $arqueo->responsable?->name }}</strong> &bull;
                Apertura: {{ $arqueo->fecha_apertura?->format('d/m/Y H:i') }}
                @if ($arqueo->fecha_cierre)
                    &bull; Cierre: {{ $arqueo->fecha_cierre->format('d/m/Y H:i') }}
                @endif
            </small>
        </div>
        <div class="d-flex gap-2 no-print">
            <button type="button" class="btn btn-success btn-sm" onclick="window.print()">
                <i class="bi bi-printer me-1"></i> Imprimir / PDF
            </button>
            <a href="{{ route('admin.control_cajas.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Volver
            </a>
        </div>
    </div>
@stop

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show no-print" role="alert">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show no-print" role="alert">
            <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3">
            <div class="card shadow-sm h-100 mb-0">
                <div class="card-body">
                    <small class="text-secondary d-block">Monto Apertura</small>
                    <h4 class="fw-bold mb-0">S/ {{ number_format((float) $arqueo->monto_apertura, 2) }}</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm h-100 mb-0">
                <div class="card-body">
                    <small class="text-secondary d-block">Total Ingresos</small>
                    <h4 class="fw-bold text-success mb-0">S/ {{ number_format($resumen['total_ingresos'], 2) }}</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm h-100 mb-0">
                <div class="card-body">
                    <small class="text-secondary d-block">Total Egresos</small>
                    <h4 class="fw-bold text-danger mb-0">S/ {{ number_format($resumen['total_egresos'], 2) }}</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm h-100 mb-0">
                <div class="card-body">
                    <small class="text-secondary d-block">Efectivo Esperado</small>
                    <h4 class="fw-bold text-primary mb-0">S/ {{ number_format($resumen['efectivo_esperado'], 2) }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="h6 mb-0 fw-bold">Movimientos de Caja ({{ $arqueo->movimientos->count() }})</h3>
                    <span class="badge {{ $arqueo->estaAbierto() ? 'text-bg-success' : 'text-bg-secondary' }}">
                        {{ $arqueo->estado }}
                    </span>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Fecha / Hora</th>
                                <th>Tipo</th>
                                <th>Método</th>
                                <th>Concepto</th>
                                <th class="text-end">Monto</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($arqueo->movimientos as $idx => $mov)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td>{{ $mov->created_at?->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <span class="badge {{ $mov->tipo === 'INGRESO' ? 'text-bg-success' : 'text-bg-danger' }}">
                                            {{ $mov->tipo }}
                                        </span>
                                    </td>
                                    <td>{{ $mov->metodo_pago }}</td>
                                    <td>{{ $mov->concepto }}</td>
                                    <td class="text-end fw-semibold {{ $mov->tipo === 'INGRESO' ? 'text-success' : 'text-danger' }}">
                                        {{ $mov->tipo === 'INGRESO' ? '+' : '-' }} S/ {{ number_format((float) $mov->monto, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-secondary">
                                        Aún no hay movimientos registrados en este turno.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card shadow-sm mb-3">
                <div class="card-header">
                    <h3 class="h6 mb-0 fw-bold">Ingresos por Medio de Pago</h3>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @foreach ($resumen['ingresos_por_metodo'] as $metodo => $monto)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>{{ $metodo }}</span>
                                <strong>S/ {{ number_format($monto, 2) }}</strong>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            @if ($arqueo->estaAbierto())
                <div class="card shadow-sm no-print">
                    <div class="card-header">
                        <h3 class="h6 mb-0 fw-bold">Registrar Ingreso / Egreso Manual</h3>
                    </div>
                    <form action="{{ route('admin.control_cajas.movimiento', $arqueo) }}" method="POST">
                        @csrf
                        <div class="card-body">
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="form-label small fw-semibold">Tipo</label>
                                    <select name="tipo" class="form-select form-select-sm" required>
                                        <option value="INGRESO">Ingreso</option>
                                        <option value="EGRESO">Gasto / Egreso</option>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-semibold">Método</label>
                                    <select name="metodo_pago" class="form-select form-select-sm" required>
                                        @foreach ($metodosPago as $clave => $etiqueta)
                                            <option value="{{ $clave }}">{{ $etiqueta }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-semibold">Concepto</label>
                                    <input type="text" name="concepto" class="form-control form-control-sm" placeholder="Ej. Compra de artículos de limpieza" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-semibold">Monto (S/)</label>
                                    <input type="number" step="0.01" min="0.01" name="monto" class="form-control form-control-sm" placeholder="0.00" required>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer d-grid">
                            <button type="submit" class="btn btn-primary btn-sm">Registrar Movimiento</button>
                        </div>
                    </form>
                </div>
            @elseif ($arqueo->estado_cuadre)
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h3 class="h6 mb-0 fw-bold">Resultado de Cierre</h3>
                    </div>
                    <div class="card-body">
                        <p class="mb-1"><strong>Efectivo Declarado:</strong> S/ {{ number_format((float) $arqueo->monto_declarado_efectivo, 2) }}</p>
                        <p class="mb-1"><strong>Diferencia:</strong> S/ {{ number_format((float) $arqueo->diferencia, 2) }}</p>
                        <p class="mb-0"><strong>Cuadre:</strong> <span class="badge text-bg-info">{{ $arqueo->estado_cuadre }}</span></p>
                    </div>
                </div>
            @endif
        </div>
    </div>
@stop

@if ($autoImprimir)
    @section('js')
        <script>
            window.addEventListener('load', function () {
                window.print();
            });
        </script>
    @stop
@endif
