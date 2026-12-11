@extends('adminlte::page')

@section('title', 'Control de Cajas (Arqueos)')

@section('content_header')
    <div class="card w-100 mb-0 shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded bg-warning bg-opacity-10 text-warning p-2 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                    <i class="bi bi-cash-coin fs-4"></i>
                </div>
                <div>
                    <h1 class="h4 mb-0 fw-bold">Control de Cajas (Arqueos &amp; control)</h1>
                    <small class="text-secondary">Gestión de turnos de caja, apertura con fondo inicial y arqueo de cierres</small>
                </div>
            </div>
            <div class="ms-auto d-flex align-items-center gap-2">
                @if ($cajaAbierta)
                    <span class="badge text-bg-success px-3 py-2">
                        <i class="bi bi-unlock me-1"></i> {{ $cajaAbierta->caja?->nombre }} ABIERTA (S/ {{ number_format((float) $cajaAbierta->monto_esperado_efectivo, 2) }})
                    </span>
                @endif
                <a href="{{ route('admin.control_cajas.create') }}" class="btn btn-primary px-3">
                    <i class="bi bi-plus-lg me-1"></i> Nuevo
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

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0 ps-3 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header">
            <form method="GET" action="{{ route('admin.control_cajas.index') }}" class="row g-2 align-items-center">
                <div class="col-12 col-md-auto me-md-auto">
                    <h3 class="h6 mb-0 fw-semibold">Arqueo de Cajas</h3>
                </div>

                <div class="col-auto d-flex align-items-center gap-2">
                    <label for="por_pagina" class="form-label mb-0 small text-secondary">Mostrar</label>
                    <select name="por_pagina" id="por_pagina" class="form-select form-select-sm" onchange="this.form.submit()">
                        @foreach ([10, 25, 50, 100] as $cantidad)
                            <option value="{{ $cantidad }}" {{ $porPagina === $cantidad ? 'selected' : '' }}>{{ $cantidad }}</option>
                        @endforeach
                    </select>
                    <span class="small text-secondary">Registros</span>
                </div>

                <div class="col-12 col-sm-auto">
                    <div class="input-group input-group-sm">
                        <input
                            type="text"
                            name="buscar"
                            class="form-control"
                            value="{{ $buscar }}"
                            placeholder="Buscar por responsable..."
                        >
                        <button type="submit" class="btn btn-primary" title="Buscar">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>

                <div class="col-12 col-sm-auto">
                    <select name="estado" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Todos los estados</option>
                        <option value="ABIERTO" {{ $estadoSeleccionado === 'ABIERTO' ? 'selected' : '' }}>Abierto</option>
                        <option value="CERRADO" {{ $estadoSeleccionado === 'CERRADO' ? 'selected' : '' }}>Cerrado</option>
                    </select>
                </div>

                @if ($buscar !== '' || $estadoSeleccionado !== '')
                    <div class="col-auto">
                        <a href="{{ route('admin.control_cajas.index') }}" class="btn btn-outline-secondary btn-sm" title="Limpiar filtros">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    </div>
                @endif
            </form>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 55px;">#</th>
                        <th>Fecha</th>
                        <th>Caja</th>
                        <th>Responsable</th>
                        <th class="text-end">Monto Apertura</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center text-nowrap" style="width: 390px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($arqueos as $indice => $arqueo)
                        @php($resumen = $arqueo->resumenCalculado())
                        <tr>
                            <td>{{ $arqueos->firstItem() + $indice }}</td>
                            <td>
                                <div class="fw-semibold">{{ $arqueo->fecha_apertura?->format('d-m-Y') }}</div>
                                <small class="text-secondary">{{ $arqueo->fecha_apertura?->format('H:i') }}</small>
                            </td>
                            <td class="fw-bold text-primary">{{ $arqueo->caja?->nombre ?? '-' }}</td>
                            <td class="text-uppercase fw-semibold">{{ $arqueo->responsable?->name ?? '-' }}</td>
                            <td class="text-end fw-bold text-success">S/ {{ number_format((float) $arqueo->monto_apertura, 2) }}</td>
                            <td class="text-center">
                                @if ($arqueo->estaAbierto())
                                    <span class="badge text-bg-success px-3">ABIERTO</span>
                                @else
                                    <span class="badge text-bg-secondary px-3">CERRADO</span>
                                @endif
                            </td>
                            <td class="text-center text-nowrap">
                                <div class="d-inline-flex align-items-center justify-content-start gap-1">
                                    <a
                                        href="{{ route('admin.control_cajas.show', $arqueo) }}"
                                        class="btn btn-outline-warning btn-sm"
                                        title="Ver detalle y movimientos"
                                    >
                                        <i class="bi bi-eye me-1"></i>Detalle
                                    </a>

                                    <button
                                        type="button"
                                        class="btn btn-outline-primary btn-sm btn-ver-resumen"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalResumenCaja"
                                        data-caja="{{ $arqueo->caja?->nombre }}"
                                        data-responsable="{{ $arqueo->responsable?->name }}"
                                        data-apertura="{{ number_format((float) $arqueo->monto_apertura, 2) }}"
                                        data-ingresos="{{ number_format($resumen['total_ingresos'], 2) }}"
                                        data-egresos="{{ number_format($resumen['total_egresos'], 2) }}"
                                        data-esperado="{{ number_format($resumen['efectivo_esperado'], 2) }}"
                                        data-declarado="{{ $arqueo->monto_declarado_efectivo !== null ? number_format((float) $arqueo->monto_declarado_efectivo, 2) : '-' }}"
                                        data-cuadre="{{ $arqueo->estado_cuadre ?? 'EN CURSO' }}"
                                        data-metodos='@json($resumen["ingresos_por_metodo"])'
                                    >
                                        <i class="bi bi-card-list me-1"></i>Resumen
                                    </button>

                                    <a
                                        href="{{ route('admin.control_cajas.show', ['arqueo' => $arqueo, 'imprimir' => 1]) }}"
                                        target="_blank"
                                        class="btn btn-outline-success btn-sm"
                                        title="Imprimir / Guardar Reporte PDF"
                                    >
                                        <i class="bi bi-file-earmark-pdf me-1"></i>Reporte PDF
                                    </a>

                                    @if ($arqueo->estaAbierto())
                                        <button
                                            type="button"
                                            class="btn btn-outline-danger btn-sm btn-abrir-cierre"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalCerrarCaja"
                                            data-action="{{ route('admin.control_cajas.cerrar', $arqueo) }}"
                                            data-caja="{{ $arqueo->caja?->nombre }}"
                                            data-apertura="{{ number_format((float) $arqueo->monto_apertura, 2, '.', '') }}"
                                            data-ingresos="{{ number_format($resumen['total_ingresos'], 2, '.', '') }}"
                                            data-egresos="{{ number_format($resumen['total_egresos'], 2, '.', '') }}"
                                            data-esperado="{{ number_format($resumen['efectivo_esperado'], 2, '.', '') }}"
                                        >
                                            <i class="bi bi-lock me-1"></i>Cerrar Caja
                                        </button>
                                    @else
                                        <a
                                            href="{{ route('admin.control_cajas.edit', $arqueo) }}"
                                            class="btn btn-outline-secondary btn-sm"
                                            title="Editar observación"
                                        >
                                            <i class="bi bi-pencil-square me-1"></i>Editar
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-secondary">
                                <i class="bi bi-cash-coin fs-4 d-block mb-1"></i>
                                No hay aperturas ni arqueos de caja registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($arqueos->hasPages())
            <div class="card-footer d-flex justify-content-end">{{ $arqueos->links() }}</div>
        @endif
    </div>

    {{-- Modal Resumen de Caja --}}
    <div class="modal fade" id="modalResumenCaja" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">
                <div class="modal-header bg-body-tertiary">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-card-list me-2 text-primary"></i>Resumen y Cuadre de Caja
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body bg-body-tertiary">
                    <div class="container-fluid" style="max-width: 720px;">
                        <div class="card shadow-sm border-0">
                            <div class="card-body p-4">
                                <div class="mb-3 small text-secondary">
                                    <strong class="text-dark" id="res_caja">-</strong> &bull; Responsable: <strong class="text-dark" id="res_responsable">-</strong>
                                </div>

                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <div class="border rounded p-2 bg-body-tertiary">
                                            <small class="text-secondary d-block">Monto Apertura</small>
                                            <strong id="res_apertura">S/ 0.00</strong>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="border rounded p-2 bg-body-tertiary">
                                            <small class="text-secondary d-block">Total Ingresos</small>
                                            <strong class="text-success" id="res_ingresos">S/ 0.00</strong>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="border rounded p-2 bg-body-tertiary">
                                            <small class="text-secondary d-block">Total Egresos</small>
                                            <strong class="text-danger" id="res_egresos">S/ 0.00</strong>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="border rounded p-2 bg-body-tertiary">
                                            <small class="text-secondary d-block">Efectivo Esperado</small>
                                            <strong class="text-primary" id="res_esperado">S/ 0.00</strong>
                                        </div>
                                    </div>
                                </div>

                                <h6 class="small fw-bold text-uppercase text-secondary">Ingresos por Medio de Pago</h6>
                                <ul class="list-group list-group-flush mb-3" id="res_lista_metodos"></ul>

                                <div class="d-flex justify-content-between align-items-center border-top pt-2">
                                    <span class="small">Efectivo Declarado al Cierre: <strong id="res_declarado">-</strong></span>
                                    <span class="badge text-bg-info" id="res_cuadre">EN CURSO</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-body">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Cerrar Caja (Cuadre) --}}
    <div class="modal fade" id="modalCerrarCaja" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <form id="formCerrarCaja" class="modal-content" method="POST" action="">
                @csrf
                <div class="modal-header bg-body-tertiary">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-lock me-2 text-danger"></i>Cerrar Caja y Cuadre
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body bg-body-tertiary">
                    <div class="container-fluid" style="max-width: 720px;">
                        <div class="card shadow-sm border-0">
                            <div class="card-body p-4">
                                <div class="row g-2 mb-3">
                                    <div class="col-6">
                                        <div class="border rounded p-2 bg-body-tertiary text-center">
                                            <small class="text-secondary d-block">Apertura</small>
                                            <strong id="cc_apertura">S/ 0.00</strong>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="border rounded p-2 bg-body-tertiary text-center">
                                            <small class="text-secondary d-block">Ingresos / Egresos</small>
                                            <strong id="cc_movs">S/ 0.00 / S/ 0.00</strong>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="border rounded p-2 bg-primary bg-opacity-10 text-center">
                                            <small class="text-secondary d-block">Efectivo Esperado en Caja</small>
                                            <strong class="text-primary fs-5" id="cc_esperado_lbl">S/ 0.00</strong>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="cc_declarado" class="form-label small fw-semibold">Efectivo Contado / Declarado (S/)</label>
                                    <input type="number" step="0.01" min="0" name="monto_declarado_efectivo" id="cc_declarado" class="form-control fw-bold" required>
                                </div>

                                <div class="alert alert-info py-2 px-3 small mb-3" id="cc_diferencia_box">
                                    Diferencia: <strong id="cc_diferencia_txt">S/ 0.00 (CUADRADA)</strong>
                                </div>

                                <div class="mb-0">
                                    <label for="cc_observacion" class="form-label small fw-semibold">Observación de Cierre <span class="text-secondary fw-normal">(Opcional)</span></label>
                                    <textarea name="observacion" id="cc_observacion" rows="3" class="form-control" placeholder="Notas del cierre de turno..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-body">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger fw-semibold px-4">
                        <i class="bi bi-lock me-1"></i> Confirmar Cierre de Caja
                    </button>
                </div>
            </form>
        </div>
    </div>
@stop

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.btn-ver-resumen').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    document.getElementById('res_caja').textContent = this.dataset.caja || '-';
                    document.getElementById('res_responsable').textContent = this.dataset.responsable || '-';
                    document.getElementById('res_apertura').textContent = 'S/ ' + this.dataset.apertura;
                    document.getElementById('res_ingresos').textContent = 'S/ ' + this.dataset.ingresos;
                    document.getElementById('res_egresos').textContent = 'S/ ' + this.dataset.egresos;
                    document.getElementById('res_esperado').textContent = 'S/ ' + this.dataset.esperado;
                    document.getElementById('res_declarado').textContent = this.dataset.declarado === '-' ? '-' : 'S/ ' + this.dataset.declarado;
                    document.getElementById('res_cuadre').textContent = this.dataset.cuadre || 'EN CURSO';

                    const lista = document.getElementById('res_lista_metodos');
                    lista.innerHTML = '';
                    const metodos = JSON.parse(this.dataset.metodos || '{}');
                    Object.entries(metodos).forEach(function ([nombre, monto]) {
                        const li = document.createElement('li');
                        li.className = 'list-group-item px-0 py-1 d-flex justify-content-between';
                        li.innerHTML = `<span>${nombre}</span><strong>S/ ${parseFloat(monto).toFixed(2)}</strong>`;
                        lista.appendChild(li);
                    });
                });
            });

            let esperadoActual = 0;
            const inputDeclarado = document.getElementById('cc_declarado');
            const difBox = document.getElementById('cc_diferencia_box');
            const difTxt = document.getElementById('cc_diferencia_txt');

            function actualizarDiferencia() {
                const declarado = parseFloat(inputDeclarado.value) || 0;
                const dif = declarado - esperadoActual;
                difBox.classList.remove('alert-success', 'alert-info', 'alert-danger');

                if (Math.abs(dif) < 0.01) {
                    difBox.classList.add('alert-success');
                    difTxt.textContent = 'S/ 0.00 (CUADRADA)';
                } else if (dif > 0) {
                    difBox.classList.add('alert-info');
                    difTxt.textContent = `+S/ ${dif.toFixed(2)} (SOBRANTE)`;
                } else {
                    difBox.classList.add('alert-danger');
                    difTxt.textContent = `-S/ ${Math.abs(dif).toFixed(2)} (FALTANTE)`;
                }
            }

            document.querySelectorAll('.btn-abrir-cierre').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    document.getElementById('formCerrarCaja').action = this.dataset.action;
                    document.getElementById('cc_apertura').textContent = 'S/ ' + parseFloat(this.dataset.apertura).toFixed(2);
                    document.getElementById('cc_movs').textContent = `S/ ${parseFloat(this.dataset.ingresos).toFixed(2)} / S/ ${parseFloat(this.dataset.egresos).toFixed(2)}`;
                    esperadoActual = parseFloat(this.dataset.esperado) || 0;
                    document.getElementById('cc_esperado_lbl').textContent = 'S/ ' + esperadoActual.toFixed(2);
                    inputDeclarado.value = esperadoActual.toFixed(2);
                    actualizarDiferencia();
                });
            });

            inputDeclarado?.addEventListener('input', actualizarDiferencia);
        });
    </script>
@stop
