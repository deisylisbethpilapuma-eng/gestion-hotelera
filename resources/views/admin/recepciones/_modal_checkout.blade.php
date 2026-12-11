<div class="modal fade" id="modalCheckOut" tabindex="-1" aria-labelledby="modalCheckOutLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <form id="formCheckOut" class="modal-content" method="POST" action="">
            @csrf
            <div class="modal-header bg-body-tertiary">
                <h5 class="modal-title fw-bold" id="modalCheckOutLabel">
                    <i class="bi bi-box-arrow-right me-2 text-danger"></i>Registrar Check-Out / Salida
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body bg-body-tertiary">
                <div class="container-fluid" style="max-width: 760px;">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4">
                            <div class="border rounded p-3 bg-body-tertiary mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-secondary small">Habitación:</span>
                                    <strong id="co_room">-</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-secondary small">Huésped:</span>
                                    <strong id="co_guest">-</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-secondary small">Precio Total:</span>
                                    <strong id="co_total">S/ 0.00</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-secondary small">Adelanto Pagado:</span>
                                    <strong class="text-success" id="co_adelanto">S/ 0.00</strong>
                                </div>
                                <div class="d-flex justify-content-between border-top pt-2 mt-2">
                                    <span class="fw-bold">Saldo Pendiente:</span>
                                    <strong class="text-danger fs-5" id="co_saldo">S/ 0.00</strong>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="co_metodo_pago" class="form-label small fw-semibold">Método de Pago (Saldo)</label>
                                    <select name="metodo_pago_saldo" id="co_metodo_pago" class="form-select">
                                        @foreach ($metodosPago as $clave => $etiqueta)
                                            <option value="{{ $clave }}" data-es-mixto="{{ in_array($clave, $metodosMixtoKeys ?? [], true) || mb_strtolower($clave, 'UTF-8') === 'pago mixto' ? '1' : '0' }}">
                                                {{ $etiqueta }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="co_monto_saldo" class="form-label small fw-semibold">Monto a Cobrar (S/)</label>
                                    <input type="number" step="0.01" min="0" name="monto_saldo" id="co_monto_saldo" class="form-control fw-bold" value="0.00">
                                </div>

                                <div class="col-12 d-none" id="co_panel_mixto">
                                    <div class="border rounded p-3 bg-body-tertiary">
                                        <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                                            <span class="small fw-bold text-primary text-uppercase">
                                                <i class="bi bi-wallet2 me-1"></i> Desglose Pago Mixto (Saldo)
                                            </span>
                                            <button type="button" class="btn btn-outline-primary btn-sm" id="btnAgregarMetodoCheckout">
                                                <i class="bi bi-plus-lg me-1"></i> Agregar Método
                                            </button>
                                        </div>
                                        <div id="co_contenedor_mixto" class="d-flex flex-column gap-2" data-metodos-individuales='@json($metodosIndividuales)'></div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label for="co_estado_posterior" class="form-label small fw-semibold">Estado posterior de la habitación</label>
                                    <select name="estado_posterior" id="co_estado_posterior" class="form-select" required>
                                        <option value="{{ \App\Models\Habitacion::ESTADO_LIMPIEZA }}" selected>Pasar a Limpieza</option>
                                        <option value="{{ \App\Models\Habitacion::ESTADO_DISPONIBLE }}">Dejar Disponible directamente</option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label for="co_observacion" class="form-label small fw-semibold">Observación de Salida <span class="text-secondary fw-normal">(Opcional)</span></label>
                                    <textarea name="observacion_salida" id="co_observacion" rows="3" class="form-control" placeholder="Novedades al entregar la habitación..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-body">
                <button type="button" class="btn btn-secondary text-uppercase" data-bs-dismiss="modal">Cerrar</button>
                <button type="submit" class="btn btn-danger text-uppercase fw-semibold px-4">
                    <i class="bi bi-box-arrow-right me-1"></i> Confirmar Check-Out
                </button>
            </div>
        </form>
    </div>
</div>
