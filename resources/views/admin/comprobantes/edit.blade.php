@extends('adminlte::page')

@section('title', 'Editar Comprobante ' . $comprobante->numeroCompleto())

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="h4 mb-0 fw-bold">Editar Comprobante {{ $comprobante->numeroCompleto() }}</h1>
            <small class="text-secondary">Boletas &amp; Notas de Venta / Edición</small>
        </div>
        <a href="{{ route('admin.comprobantes.index') }}" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Volver al listado
        </a>
    </div>
@stop

@section('content')
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="h6 mb-0 fw-bold">Editar Boleta o Nota de Venta</h3>
            <a href="{{ route('admin.comprobantes.index') }}" class="btn-close ms-auto" aria-label="Cerrar"></a>
        </div>

        <form action="{{ route('admin.comprobantes.update', $comprobante) }}" method="POST" id="formEditarComprobante">
            @csrf
            @method('PUT')

            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="row g-3 mb-3">
                    <div class="col-md-3">
                        <label for="tipo_comprobante" class="form-label small fw-semibold">Tipo de Comprobante</label>
                        <select name="tipo_comprobante" id="tipo_comprobante" class="form-select" required>
                            @foreach ($tipos as $clave => $info)
                                <option value="{{ $clave }}" {{ old('tipo_comprobante', $comprobante->tipo_comprobante) === $clave ? 'selected' : '' }}>
                                    {{ $info['nombre'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label for="serie" class="form-label small fw-semibold">Serie</label>
                        <input type="text" name="serie" id="serie" class="form-control text-uppercase fw-bold" value="{{ old('serie', $comprobante->serie) }}" maxlength="10" required>
                    </div>

                    <div class="col-md-2">
                        <label for="correlativo" class="form-label small fw-semibold">Correlativo</label>
                        <input type="number" name="correlativo" id="correlativo" class="form-control fw-bold" value="{{ old('correlativo', $comprobante->correlativo) }}" min="1" required>
                    </div>

                    <div class="col-md-2">
                        <label for="fecha_emision" class="form-label small fw-semibold">Fecha Emisión</label>
                        <input type="date" name="fecha_emision" id="fecha_emision" class="form-control" value="{{ old('fecha_emision', $comprobante->fecha_emision?->format('Y-m-d')) }}" required>
                    </div>

                    <div class="col-md-3">
                        <label for="estado" class="form-label small fw-semibold">Estado</label>
                        <select name="estado" id="estado" class="form-select" required>
                            @foreach ($estados as $clave => $etiqueta)
                                <option value="{{ $clave }}" {{ old('estado', $comprobante->estado) === $clave ? 'selected' : '' }}>
                                    {{ $etiqueta }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="cliente_id" class="form-label small fw-semibold mb-0">Cliente / Huésped</label>
                            <button type="button" class="btn btn-link btn-sm p-0 fw-bold text-decoration-none" id="btnNuevoClienteComprobante">
                                [+ Nuevo Cliente]
                            </button>
                        </div>
                        <select name="cliente_id" id="cliente_id" class="form-select" required>
                            @foreach ($clientes as $cliente)
                                <option value="{{ $cliente->id }}" {{ (string) old('cliente_id', $comprobante->cliente_id) === (string) $cliente->id ? 'selected' : '' }}>
                                    {{ $cliente->numero_documento }} - {{ $cliente->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="recepcion_id" class="form-label small fw-semibold">Hospedaje Vinculado <span class="text-secondary fw-normal">(Opcional)</span></label>
                        <select name="recepcion_id" id="recepcion_id" class="form-select">
                            <option value="">-- Emisión libre / Sin vincular --</option>
                            @foreach ($recepciones as $rec)
                                <option value="{{ $rec->id }}" {{ (string) old('recepcion_id', $comprobante->recepcion_id) === (string) $rec->id ? 'selected' : '' }}>
                                    Recepción #{{ $rec->id }} - Hab. {{ $rec->habitacion?->numero ?? '-' }} ({{ $rec->cliente?->nombre ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label for="moneda" class="form-label small fw-semibold">Moneda</label>
                        <select name="moneda" id="moneda" class="form-select" required>
                            @foreach ($monedas as $clave => $etiqueta)
                                <option value="{{ $clave }}" {{ old('moneda', $comprobante->moneda) === $clave ? 'selected' : '' }}>{{ $etiqueta }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label for="metodo_pago" class="form-label small fw-semibold">Método de Pago</label>
                        <select name="metodo_pago" id="metodo_pago" class="form-select" required>
                            @foreach ($metodosPago as $clave => $etiqueta)
                                <option value="{{ $clave }}" {{ old('metodo_pago', $comprobante->metodo_pago) === $clave ? 'selected' : '' }}>{{ $etiqueta }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Detalle de Ítems --}}
                <div class="border rounded p-3 bg-body-tertiary mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                        <span class="small fw-bold text-primary text-uppercase">
                            <i class="bi bi-list-ul me-1"></i> Detalle de Ítems / Servicios
                        </span>
                        <button type="button" class="btn btn-outline-primary btn-sm" id="btnAgregarItemComprobante">
                            <i class="bi bi-plus-lg me-1"></i> Agregar Ítem
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Descripción del Servicio o Producto</th>
                                    <th style="width: 120px;">Cantidad</th>
                                    <th style="width: 160px;">P. Unitario</th>
                                    <th class="text-end" style="width: 140px;">Subtotal</th>
                                    <th style="width: 50px;"></th>
                                </tr>
                            </thead>
                            <tbody id="tbodyItemsComprobante">
                                @php
                                    $items = old('descripcion')
                                        ? collect(old('descripcion'))->map(fn ($d, $i) => [
                                            'descripcion' => $d,
                                            'cantidad' => old('cantidad')[$i] ?? 1,
                                            'precio_unitario' => old('precio_unitario')[$i] ?? 0,
                                        ])
                                        : $comprobante->detalles->map(fn ($d) => [
                                            'descripcion' => $d->descripcion,
                                            'cantidad' => $d->cantidad,
                                            'precio_unitario' => $d->precio_unitario,
                                        ]);
                                @endphp
                                @foreach ($items as $item)
                                    <tr class="fila-item-comp">
                                        <td>
                                            <input type="text" name="descripcion[]" class="form-control form-control-sm input-desc-item" value="{{ $item['descripcion'] }}" required>
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" min="0.01" name="cantidad[]" class="form-control form-control-sm input-cant-item" value="{{ $item['cantidad'] }}" required>
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" min="0" name="precio_unitario[]" class="form-control form-control-sm input-pu-item" value="{{ $item['precio_unitario'] }}" required>
                                        </td>
                                        <td class="text-end fw-semibold celda-subtotal-item">0.00</td>
                                        <td class="text-end">
                                            <button type="button" class="btn btn-outline-danger btn-sm btn-quitar-item" title="Quitar ítem">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="row g-3 align-items-start">
                    <div class="col-md-7">
                        <label for="observacion" class="form-label small fw-semibold">Observación <span class="text-secondary fw-normal">(Opcional)</span></label>
                        <textarea name="observacion" id="observacion" rows="3" class="form-control">{{ old('observacion', $comprobante->observacion) }}</textarea>
                    </div>

                    <div class="col-md-5">
                        <div class="border rounded p-3 bg-body-tertiary">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="small text-secondary">Subtotal:</span>
                                <strong id="comp_op_gravada">S/ 0.00</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="small text-secondary">IGV (18%):</span>
                                <strong id="comp_igv">S/ 0.00</strong>
                            </div>
                            <div class="d-flex justify-content-between border-top pt-2 mt-2">
                                <span class="fw-bold">Total:</span>
                                <strong class="text-primary fs-5" id="comp_total">S/ 0.00</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer d-flex justify-content-end gap-2">
                <a href="{{ route('admin.comprobantes.index') }}" class="btn btn-secondary text-uppercase">Cerrar</a>
                <button type="submit" class="btn btn-primary text-uppercase fw-semibold">
                    <i class="bi bi-check-lg me-1"></i> Guardar Cambios
                </button>
            </div>
        </form>
    </div>

    {{-- Modal rápido para registrar cliente --}}
    <div class="modal fade" id="modalClienteRapidoComprobante" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <form id="formClienteRapidoComprobante" class="modal-content" data-store-url="{{ route('admin.clientes.store') }}">
                @csrf
                <div class="modal-header bg-body-tertiary">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-person-plus me-2 text-primary"></i>Registrar Cliente Rápido
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body bg-body-tertiary">
                    <div class="container-fluid" style="max-width: 680px;">
                        <div class="card shadow-sm border-0">
                            <div class="card-body p-4">
                                <div id="quickCompClientErrors" class="alert alert-danger py-2 px-3 small d-none"></div>
                                <div class="row g-3">
                                    <div class="col-md-5">
                                        <label class="form-label small fw-semibold">Tipo Doc.</label>
                                        <select name="tipo_documento" class="form-select" required>
                                            @foreach ($tiposDocumento as $clave => $etiqueta)
                                                <option value="{{ $clave }}" {{ $clave === 'DNI' ? 'selected' : '' }}>{{ $etiqueta }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-7">
                                        <label class="form-label small fw-semibold">Número Doc.</label>
                                        <input type="text" name="numero_documento" class="form-control" maxlength="20" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-semibold">Nombre o Razón Social</label>
                                        <input type="text" name="nombre" class="form-control" maxlength="200" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-semibold">Dirección</label>
                                        <input type="text" name="direccion" class="form-control" maxlength="255">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Teléfono</label>
                                        <input type="text" name="telefono" class="form-control" maxlength="20">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Departamento</label>
                                        <select name="departamento" class="form-select">
                                            @foreach ($departamentos as $dep)
                                                <option value="{{ $dep }}" {{ $dep === 'Ayacucho' ? 'selected' : '' }}>{{ $dep }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-body">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary fw-semibold">Guardar Cliente</button>
                </div>
            </form>
        </div>
    </div>
@stop

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const monedaSelect = document.getElementById('moneda');
            const clienteSelect = document.getElementById('cliente_id');
            const tbodyItems = document.getElementById('tbodyItemsComprobante');
            const btnAgregarItem = document.getElementById('btnAgregarItemComprobante');

            function simbolo() {
                return monedaSelect.value === 'USD' ? 'US$ ' : 'S/ ';
            }

            function recalcularComprobante() {
                let total = 0;
                tbodyItems.querySelectorAll('.fila-item-comp').forEach(function (tr) {
                    const cant = parseFloat(tr.querySelector('.input-cant-item').value) || 0;
                    const pu = parseFloat(tr.querySelector('.input-pu-item').value) || 0;
                    const sub = cant * pu;
                    tr.querySelector('.celda-subtotal-item').textContent = sub.toFixed(2);
                    total += sub;
                });
                const opGrav = total / 1.18;
                const igv = total - opGrav;
                const pref = simbolo();
                document.getElementById('comp_op_gravada').textContent = pref + opGrav.toFixed(2);
                document.getElementById('comp_igv').textContent = pref + igv.toFixed(2);
                document.getElementById('comp_total').textContent = pref + total.toFixed(2);
            }

            monedaSelect?.addEventListener('change', recalcularComprobante);

            tbodyItems?.addEventListener('input', function (e) {
                if (e.target.classList.contains('input-cant-item') || e.target.classList.contains('input-pu-item')) {
                    recalcularComprobante();
                }
            });

            tbodyItems?.addEventListener('click', function (e) {
                const btn = e.target.closest('.btn-quitar-item');
                if (!btn) return;
                const filas = tbodyItems.querySelectorAll('.fila-item-comp');
                if (filas.length > 1) {
                    btn.closest('.fila-item-comp').remove();
                    recalcularComprobante();
                }
            });

            btnAgregarItem?.addEventListener('click', function () {
                const tr = document.createElement('tr');
                tr.className = 'fila-item-comp';
                tr.innerHTML = `
                    <td><input type="text" name="descripcion[]" class="form-control form-control-sm input-desc-item" placeholder="Descripción del servicio o producto" required></td>
                    <td><input type="number" step="0.01" min="0.01" name="cantidad[]" class="form-control form-control-sm input-cant-item" value="1" required></td>
                    <td><input type="number" step="0.01" min="0" name="precio_unitario[]" class="form-control form-control-sm input-pu-item" value="0.00" required></td>
                    <td class="text-end fw-semibold celda-subtotal-item">0.00</td>
                    <td class="text-end"><button type="button" class="btn btn-outline-danger btn-sm btn-quitar-item" title="Quitar ítem"><i class="bi bi-x-lg"></i></button></td>
                `;
                tbodyItems.appendChild(tr);
            });

            recalcularComprobante();

            const modalClienteEl = document.getElementById('modalClienteRapidoComprobante');
            const formClienteRapido = document.getElementById('formClienteRapidoComprobante');
            const quickErrors = document.getElementById('quickCompClientErrors');

            document.getElementById('btnNuevoClienteComprobante')?.addEventListener('click', function () {
                quickErrors.classList.add('d-none');
                formClienteRapido.reset();
                bootstrap.Modal.getOrCreateInstance(modalClienteEl).show();
            });

            formClienteRapido?.addEventListener('submit', async function (e) {
                e.preventDefault();
                quickErrors.classList.add('d-none');
                const formData = new FormData(formClienteRapido);

                try {
                    const res = await fetch(formClienteRapido.dataset.storeUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': formData.get('_token')
                        },
                        body: formData
                    });
                    const data = await res.json();

                    if (!res.ok) {
                        const msgs = data.errors ? Object.values(data.errors).flat() : [data.message || 'Error al guardar cliente.'];
                        quickErrors.innerHTML = msgs.join('<br>');
                        quickErrors.classList.remove('d-none');
                        return;
                    }

                    const opt = new Option(`${data.cliente.numero_documento} - ${data.cliente.nombre}`, data.cliente.id, true, true);
                    clienteSelect.add(opt);
                    bootstrap.Modal.getInstance(modalClienteEl)?.hide();
                } catch (err) {
                    quickErrors.textContent = 'No se pudo registrar el cliente.';
                    quickErrors.classList.remove('d-none');
                }
            });
        });
    </script>
@stop
