<div class="modal fade" id="modalCheckIn" tabindex="-1" aria-labelledby="modalCheckInLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <form action="{{ route('admin.recepcion.checkin') }}" method="POST" id="formCheckIn" class="modal-content">
            @csrf
            <input type="hidden" name="habitacion_id" id="ci_habitacion_id">

            <div class="modal-header bg-body-tertiary">
                <h5 class="modal-title fw-bold" id="modalCheckInLabel">
                    <i class="bi bi-door-open me-2 text-primary"></i>Registrar Check-In / Reservación
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body bg-body-tertiary">
                <div class="container-fluid" style="max-width: 1200px;">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4">
                            <div class="row g-4">
                        {{-- Panel izquierdo: Detalles de la habitación --}}
                        <div class="col-12 col-lg-4">
                            <div class="card bg-body-tertiary border h-100 mb-0">
                                <div class="card-body">
                                    <h6 class="text-primary fw-bold text-uppercase small mb-3">
                                        Detalles de la Habitación
                                    </h6>
                                    <table class="table table-sm table-borderless mb-0">
                                        <tbody>
                                            <tr class="border-bottom">
                                                <th class="text-secondary small fw-semibold py-2">NOMBRE</th>
                                                <td class="text-end fw-bold py-2" id="ci_room_numero">-</td>
                                            </tr>
                                            <tr class="border-bottom">
                                                <th class="text-secondary small fw-semibold py-2">TIPO HABITACIÓN</th>
                                                <td class="text-end fw-bold text-warning-emphasis py-2" id="ci_room_categoria">-</td>
                                            </tr>
                                            <tr class="border-bottom">
                                                <th class="text-secondary small fw-semibold py-2">DETALLE</th>
                                                <td class="text-end py-2" id="ci_room_detalle">-</td>
                                            </tr>
                                            <tr>
                                                <th class="text-secondary small fw-semibold py-2">NIVEL</th>
                                                <td class="text-end fw-semibold py-2" id="ci_room_piso">-</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        {{-- Panel derecho: Cliente, fechas y desglose de pago --}}
                        <div class="col-12 col-lg-8">
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label for="ci_cliente_id" class="form-label small fw-bold text-primary text-uppercase mb-0">
                                        Cliente
                                    </label>
                                    <button type="button" class="btn btn-link btn-sm p-0 fw-bold text-decoration-none" id="btnAbrirNuevoClienteRapido">
                                        [+ Nuevo]
                                    </button>
                                </div>
                                <select name="cliente_id" id="ci_cliente_id" class="form-select" required>
                                    @foreach ($clientes as $cliente)
                                        <option value="{{ $cliente->id }}">
                                            {{ $cliente->numero_documento }} - {{ $cliente->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <h6 class="text-primary fw-bold text-uppercase small mt-3 mb-2">
                                Detalle Reservación
                            </h6>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="ci_fecha_entrada" class="form-label small fw-semibold">Fecha Entrada</label>
                                    <input type="date" name="fecha_entrada" id="ci_fecha_entrada" class="form-control" value="{{ date('Y-m-d') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="ci_fecha_salida" class="form-label small fw-semibold">Fecha Salida</label>
                                    <input type="date" name="fecha_salida" id="ci_fecha_salida" class="form-control" value="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="ci_hora_entrada" class="form-label small fw-semibold">Hora Entrada</label>
                                    <input type="time" name="hora_entrada" id="ci_hora_entrada" class="form-control" value="{{ date('H:i') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="ci_hora_salida" class="form-label small fw-semibold">Hora Salida</label>
                                    <input type="time" name="hora_salida" id="ci_hora_salida" class="form-control" value="12:00" required>
                                </div>

                                <div class="col-md-4">
                                    <label for="ci_tipo_tarifa" class="form-label small fw-semibold">Tipo de Tarifa</label>
                                    <select name="tipo_tarifa" id="ci_tipo_tarifa" class="form-select" required>
                                        @foreach ($tiposTarifa as $clave => $etiqueta)
                                            <option value="{{ $clave }}">{{ $etiqueta }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="ci_precio" class="form-label small fw-semibold">Precio (S/)</label>
                                    <input type="number" step="0.01" min="0" name="precio" id="ci_precio" class="form-control fw-bold" value="0.00" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="ci_adelanto_total" class="form-label small fw-semibold">Adelanto Total (S/)</label>
                                    <input type="text" id="ci_adelanto_total" class="form-control fw-bold bg-body-secondary" value="0.00" readonly>
                                </div>

                                {{-- Desglose de pago modo mixto --}}
                                <div class="col-12">
                                    <div class="border rounded p-3 bg-body-tertiary">
                                        <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                                            <span class="small fw-bold text-primary text-uppercase">
                                                <i class="bi bi-wallet2 me-1"></i> Desglose de Pago (Modo Mixto)
                                            </span>
                                            <button type="button" class="btn btn-outline-primary btn-sm" id="btnAgregarMetodoPago">
                                                <i class="bi bi-plus-lg me-1"></i> Agregar Método
                                            </button>
                                        </div>

                                        <div id="contenedorPagosMixtos" class="d-flex flex-column gap-2" data-metodos-pago='@json($metodosIndividuales)'>
                                            <div class="row g-2 align-items-center fila-pago-mixto">
                                                <div class="col-6 col-sm-7">
                                                    <select name="metodos_pago[]" class="form-select form-select-sm">
                                                        @foreach ($metodosIndividuales as $clave => $etiqueta)
                                                            <option value="{{ $clave }}" {{ $clave === 'Efectivo' ? 'selected' : '' }}>
                                                                {{ $etiqueta }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-4 col-sm-4">
                                                    <div class="input-group input-group-sm">
                                                        <span class="input-group-text">S/</span>
                                                        <input type="number" step="0.01" min="0" name="montos[]" class="form-control input-monto-pago" value="0.00">
                                                    </div>
                                                </div>
                                                <div class="col-2 col-sm-1 text-end">
                                                    <button type="button" class="btn btn-outline-danger btn-sm btn-quitar-pago" title="Quitar método">
                                                        <i class="bi bi-x-lg"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="es_cortesia" id="ci_es_cortesia" value="1">
                                        <label class="form-check-label small fw-semibold" for="ci_es_cortesia">
                                            Habitación gratis (Cortesía)
                                        </label>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label for="ci_observacion" class="form-label small fw-semibold">Observación</label>
                                    <textarea name="observacion" id="ci_observacion" rows="2" class="form-control" placeholder="Observaciones adicionales del hospedaje..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-body">
                <button type="button" class="btn btn-secondary text-uppercase" data-bs-dismiss="modal">Cerrar</button>
                <button type="submit" class="btn btn-success text-uppercase fw-semibold px-4">
                    <i class="bi bi-check-lg me-1"></i> Registrar Check-In
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal rápido para crear cliente desde Check-In --}}
<div class="modal fade" id="modalClienteRapido" tabindex="-1" aria-hidden="true" style="z-index: 1065;">
    <div class="modal-dialog modal-fullscreen">
        <form id="formClienteRapido" class="modal-content" data-store-url="{{ route('admin.clientes.store') }}">
            @csrf
            <div class="modal-header bg-body-tertiary">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-person-plus me-2 text-primary"></i>Registrar Cliente
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body bg-body-tertiary">
                <div class="container-fluid" style="max-width: 720px;">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4">
                            <div id="quickClientErrors" class="alert alert-danger d-none py-2 px-3 small mb-3"></div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Tipo Documento de Identidad</label>
                                    <select name="tipo_documento" class="form-select" required>
                                        @foreach ($tiposDocumento as $clave => $etiqueta)
                                            <option value="{{ $clave }}">{{ $etiqueta }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Número</label>
                                    <input type="text" name="numero_documento" class="form-control" placeholder="Número doc." required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-semibold">Nombre o Razón Social</label>
                                    <input type="text" name="nombre" class="form-control" placeholder="Ej. JUAN CARLOS PÉREZ" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Dirección</label>
                                    <input type="text" name="direccion" class="form-control" placeholder="Dirección del cliente">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Teléfono <span class="text-danger fw-normal">(Opcional)</span></label>
                                    <input type="text" name="telefono" class="form-control" placeholder="Número telefónico">
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-semibold">Departamento</label>
                                    <select name="departamento" class="form-select">
                                        <option value="">[SELECCIONE]</option>
                                        @foreach ($departamentos as $dep)
                                            <option value="{{ $dep }}">{{ $dep }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-body">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">CERRAR</button>
                <button type="submit" class="btn btn-primary px-4" id="btnGuardarClienteRapido">GUARDAR</button>
            </div>
        </form>
    </div>
</div>
