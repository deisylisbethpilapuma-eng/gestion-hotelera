@extends('adminlte::page')

@section('title', 'Recepción & Ocupación')

@section('css')
    <style>
        .room-card {
            border-radius: 16px;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .room-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.5rem 1.25rem rgba(0, 0, 0, 0.08) !important;
        }
        .room-circle {
            width: 112px;
            height: 112px;
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.85rem;
            color: #fff;
            position: relative;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.12);
        }
        .room-circle-number {
            font-size: 1.55rem;
            font-weight: 800;
            line-height: 1.05;
        }
        .room-circle-cat {
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            background: rgba(0, 0, 0, 0.35);
            color: #fff;
            padding: 2px 8px;
            border-radius: 999px;
            max-width: 96px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            margin-top: 4px;
        }
        .legend-pill {
            cursor: pointer;
            transition: opacity 0.15s ease;
        }
        .room-circle.bg-info {
            background-color: #0284c7 !important;
            color: #fff !important;
        }
    </style>
@stop

@section('content_header')
    <div class="card w-100 mb-0 shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3 py-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded bg-warning bg-opacity-10 text-warning p-2 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                    <i class="bi bi-calendar2-check fs-4"></i>
                </div>
                <div>
                    <h1 class="h4 mb-0 fw-bold">Recepción y Reservaciones</h1>
                    <small class="text-secondary">
                        Control de ocupación en tiempo real, registro de check-in, cobro en check-out y limpieza
                    </small>
                </div>
            </div>

            <div class="ms-auto d-flex flex-wrap align-items-center gap-2">
                @foreach ($estados as $codigo => $info)
                    <a
                        href="{{ route('admin.recepcion.index', array_filter(['piso' => $pisoActivoId, 'estado' => (string) $estadoFiltro === (string) $codigo ? null : $codigo])) }}"
                        class="btn btn-sm {{ (string) $estadoFiltro === (string) $codigo ? 'btn-' . $info['color'] : 'btn-outline-' . $info['color'] }} rounded-pill px-3 legend-pill"
                    >
                        <i class="bi bi-circle-fill me-1" style="font-size: 0.55rem;"></i>
                        {{ $info['titulo'] }} ({{ $conteosEstado[$codigo] ?? 0 }})
                    </a>
                @endforeach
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

    {{-- Selector de Pisos / Niveles --}}
    <div class="d-flex align-items-center flex-wrap gap-2 mb-3">
        <span class="small fw-bold text-secondary text-uppercase me-2">Seleccionar Habitación:</span>
        @foreach ($pisos as $piso)
            <a
                href="{{ route('admin.recepcion.index', array_filter(['piso' => $piso->id, 'estado' => $estadoFiltro ?: null])) }}"
                class="btn btn-sm {{ (int) $pisoActivoId === (int) $piso->id ? 'btn-primary fw-semibold' : 'btn-outline-secondary' }} px-3"
            >
                {{ $piso->nombre }}
            </a>
        @endforeach
    </div>

    {{-- Tarjetas de Habitaciones --}}
    @php
        $habitacionesFiltradas = $habitaciones->filter(function ($hab) use ($pisoActivoId, $estadoFiltro) {
            if ($pisoActivoId > 0 && (int) $hab->piso_id !== (int) $pisoActivoId) {
                return false;
            }
            if (filled($estadoFiltro) && (int) $hab->estado !== (int) $estadoFiltro) {
                return false;
            }
            return true;
        });
    @endphp

    <div class="row g-3">
        @forelse ($habitacionesFiltradas as $hab)
            @php
                $info = $hab->infoEstado();
                $precioEfectivo = $hab->precioEfectivo();
                $activa = $hab->recepcionActiva;
            @endphp

            <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2" style="min-width: 235px;">
                <div class="card room-card shadow-sm h-100 position-relative">
                    {{-- Menú rápido de estado para habitaciones no ocupadas --}}
                    @if ($hab->estado !== \App\Models\Habitacion::ESTADO_OCUPADO)
                        <div class="dropdown position-absolute top-0 end-0 m-2">
                            <button class="btn btn-link btn-sm text-secondary p-1" type="button" data-bs-toggle="dropdown" title="Cambiar estado">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                @if ($hab->estado !== \App\Models\Habitacion::ESTADO_DISPONIBLE)
                                    <li>
                                        <form action="{{ route('admin.recepcion.cambiar_estado', $hab) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="estado" value="{{ \App\Models\Habitacion::ESTADO_DISPONIBLE }}">
                                            <button type="submit" class="dropdown-item text-success">
                                                <i class="bi bi-door-open me-1"></i> Marcar Disponible
                                            </button>
                                        </form>
                                    </li>
                                @endif
                                @if ($hab->estado !== \App\Models\Habitacion::ESTADO_LIMPIEZA)
                                    <li>
                                        <form action="{{ route('admin.recepcion.cambiar_estado', $hab) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="estado" value="{{ \App\Models\Habitacion::ESTADO_LIMPIEZA }}">
                                            <button type="submit" class="dropdown-item text-info">
                                                <i class="bi bi-stars me-1"></i> Enviar a Limpieza
                                            </button>
                                        </form>
                                    </li>
                                @endif
                                @if ($hab->estado !== \App\Models\Habitacion::ESTADO_MANTENIMIENTO)
                                    <li>
                                        <form action="{{ route('admin.recepcion.cambiar_estado', $hab) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="estado" value="{{ \App\Models\Habitacion::ESTADO_MANTENIMIENTO }}">
                                            <button type="submit" class="dropdown-item text-secondary">
                                                <i class="bi bi-tools me-1"></i> Enviar a Mantenimiento
                                            </button>
                                        </form>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column text-center pt-4 pb-3 px-3">
                        {{-- Círculo con número, cama y categoría --}}
                        <div class="room-circle bg-{{ $info['color'] }}">
                            <div class="room-circle-number">{{ $hab->numero }}</div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M20 9V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v3a2 2 0 0 0-2 2v6h2v-2h16v2h2v-6a2 2 0 0 0-2-2ZM6 6h5v3H6V6Zm7 0h5v3h-5V6Zm7 7H4v-2h16v2Z"/>
                            </svg>
                            <span class="room-circle-cat" title="{{ $hab->categoria?->nombre }}">
                                {{ $hab->categoria?->nombre ?? 'ESTÁNDAR' }}
                            </span>
                        </div>

                        {{-- Badge estado --}}
                        <div class="mb-2">
                            <span class="badge text-bg-{{ $info['color'] }} bg-opacity-75 px-3 py-1">
                                {{ $info['nombre'] }}
                            </span>
                        </div>

                        {{-- Detalle / Huésped / Nota --}}
                        @if ($hab->estado === \App\Models\Habitacion::ESTADO_OCUPADO && $activa)
                            <div class="small fw-semibold text-truncate mb-1" title="{{ $activa->cliente?->nombre }}">
                                <i class="bi bi-person me-1"></i>{{ $activa->cliente?->nombre ?? 'Huésped' }}
                            </div>
                            <div class="small text-secondary mb-1">
                                Salida: {{ $activa->fecha_salida?->format('d/m/Y') }} {{ substr($activa->hora_salida, 0, 5) }}
                            </div>
                            <div class="small fw-bold mb-3 {{ (float) $activa->saldo > 0 ? 'text-danger' : 'text-success' }}">
                                {{ (float) $activa->saldo > 0 ? 'Saldo: S/ ' . number_format((float) $activa->saldo, 2) : 'Pagado completo' }}
                            </div>
                        @elseif ($hab->estado === \App\Models\Habitacion::ESTADO_LIMPIEZA)
                            <div class="small text-info-emphasis fw-medium mb-3">
                                {{ $hab->notas_estado ?: 'En proceso de desinfección' }}
                            </div>
                        @elseif ($hab->estado === \App\Models\Habitacion::ESTADO_MANTENIMIENTO)
                            <div class="small text-secondary fw-medium mb-3">
                                {{ $hab->notas_estado ?: 'En mantenimiento' }}
                            </div>
                        @else
                            <div class="small text-secondary mb-1">
                                {{ $hab->detalle ?: 'Habitación ' . $hab->numero }}
                            </div>
                            <div class="small fw-bold text-primary mb-2">
                                S/ {{ number_format($precioEfectivo, 2) }} / noche
                            </div>
                            @if ($hab->proximaReserva)
                                <div class="small text-warning-emphasis bg-warning bg-opacity-10 border border-warning-subtle rounded px-2 py-1 mb-2" title="{{ $hab->proximaReserva->cliente?->nombre }}">
                                    <i class="bi bi-calendar-event me-1"></i>Próx: {{ $hab->proximaReserva->fecha_entrada?->format('d/m') }} {{ substr($hab->proximaReserva->hora_entrada, 0, 5) }}
                                </div>
                            @else
                                <div class="mb-2"></div>
                            @endif
                        @endif

                        {{-- Botón de acción inferior --}}
                        <div class="mt-auto d-grid">
                            @if ($hab->estado === \App\Models\Habitacion::ESTADO_DISPONIBLE)
                                <button
                                    type="button"
                                    class="btn btn-outline-success btn-sm fw-bold py-2 btn-abrir-checkin"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalCheckIn"
                                    data-id="{{ $hab->id }}"
                                    data-numero="{{ $hab->numero }}"
                                    data-categoria="{{ $hab->categoria?->nombre ?? '-' }}"
                                    data-detalle="{{ $hab->detalle ?? '-' }}"
                                    data-piso="{{ $hab->piso?->nombre ?? '-' }}"
                                    data-precio="{{ number_format($precioEfectivo, 2, '.', '') }}"
                                >
                                    <i class="bi bi-box-arrow-in-right me-1"></i> CHECK-IN
                                </button>
                            @elseif ($hab->estado === \App\Models\Habitacion::ESTADO_OCUPADO && $activa)
                                <button
                                    type="button"
                                    class="btn btn-outline-danger btn-sm fw-bold py-2 btn-abrir-checkout"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalCheckOut"
                                    data-action="{{ route('admin.recepcion.checkout', $activa) }}"
                                    data-room="{{ $hab->numero }} ({{ $hab->categoria?->nombre }})"
                                    data-guest="{{ $activa->cliente?->nombre ?? 'Huésped' }}"
                                    data-total="{{ number_format((float) $activa->precio, 2, '.', '') }}"
                                    data-adelanto="{{ number_format((float) $activa->adelanto, 2, '.', '') }}"
                                    data-saldo="{{ number_format((float) $activa->saldo, 2, '.', '') }}"
                                >
                                    <i class="bi bi-box-arrow-right me-1"></i> CHECK-OUT
                                </button>
                            @elseif ($hab->estado === \App\Models\Habitacion::ESTADO_LIMPIEZA)
                                <form action="{{ route('admin.recepcion.terminar_limpieza', $hab) }}" method="POST" class="d-grid">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-info btn-sm fw-bold py-2">
                                        <i class="bi bi-check-lg me-1"></i> TERMINAR LIMPIEZA
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('admin.recepcion.terminar_limpieza', $hab) }}" method="POST" class="d-grid">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-secondary btn-sm fw-bold py-2">
                                        <i class="bi bi-check-lg me-1"></i> HABILITAR
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body text-center py-5 text-secondary">
                        <i class="bi bi-door-closed fs-2 d-block mb-2"></i>
                        No hay habitaciones que coincidan con el filtro seleccionado.
                        <div class="mt-2">
                            <a href="{{ route('admin.habitaciones.create') }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-plus-lg me-1"></i> Registrar Habitación
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    @include('admin.recepciones._modal_checkin')
    @include('admin.recepciones._modal_checkout')
@stop

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const precioInput = document.getElementById('ci_precio');
            const adelantoTotalInput = document.getElementById('ci_adelanto_total');
            const cortesiaCheck = document.getElementById('ci_es_cortesia');
            const contenedorPagos = document.getElementById('contenedorPagosMixtos');
            const btnAgregarMetodo = document.getElementById('btnAgregarMetodoPago');
            const plantillaMetodos = JSON.parse(contenedorPagos?.dataset.metodosPago || '{}');

            function recalcularAdelanto() {
                if (cortesiaCheck.checked) {
                    adelantoTotalInput.value = '0.00';
                    return;
                }
                let suma = 0;
                contenedorPagos.querySelectorAll('.input-monto-pago').forEach(function (inp) {
                    suma += parseFloat(inp.value) || 0;
                });
                adelantoTotalInput.value = suma.toFixed(2);
            }

            contenedorPagos.addEventListener('input', function (e) {
                if (e.target.classList.contains('input-monto-pago')) {
                    recalcularAdelanto();
                }
            });

            contenedorPagos.addEventListener('click', function (e) {
                const btnQuitar = e.target.closest('.btn-quitar-pago');
                if (!btnQuitar) return;
                const filas = contenedorPagos.querySelectorAll('.fila-pago-mixto');
                if (filas.length > 1) {
                    btnQuitar.closest('.fila-pago-mixto').remove();
                } else {
                    filas[0].querySelector('.input-monto-pago').value = '0.00';
                }
                recalcularAdelanto();
            });

            btnAgregarMetodo?.addEventListener('click', function () {
                const opciones = Object.entries(plantillaMetodos)
                    .map(([k, v]) => `<option value="${k}">${v}</option>`)
                    .join('');
                const fila = document.createElement('div');
                fila.className = 'row g-2 align-items-center fila-pago-mixto';
                fila.innerHTML = `
                    <div class="col-6 col-sm-7">
                        <select name="metodos_pago[]" class="form-select form-select-sm">${opciones}</select>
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
                `;
                contenedorPagos.appendChild(fila);
            });

            cortesiaCheck?.addEventListener('change', function () {
                if (this.checked) {
                    precioInput.dataset.prev = precioInput.value;
                    precioInput.value = '0.00';
                    precioInput.readOnly = true;
                } else {
                    precioInput.value = precioInput.dataset.prev || '0.00';
                    precioInput.readOnly = false;
                }
                recalcularAdelanto();
            });

            document.querySelectorAll('.btn-abrir-checkin').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    document.getElementById('ci_habitacion_id').value = this.dataset.id;
                    document.getElementById('ci_room_numero').textContent = this.dataset.numero;
                    document.getElementById('ci_room_categoria').textContent = this.dataset.categoria;
                    document.getElementById('ci_room_detalle').textContent = this.dataset.detalle;
                    document.getElementById('ci_room_piso').textContent = this.dataset.piso;

                    cortesiaCheck.checked = false;
                    precioInput.readOnly = false;
                    precioInput.value = this.dataset.precio || '0.00';
                    precioInput.dataset.prev = precioInput.value;

                    const primerMonto = contenedorPagos.querySelector('.input-monto-pago');
                    if (primerMonto) primerMonto.value = '0.00';
                    recalcularAdelanto();
                });
            });

            const coMetodoSelect = document.getElementById('co_metodo_pago');
            const coMontoSaldoInput = document.getElementById('co_monto_saldo');
            const coPanelMixto = document.getElementById('co_panel_mixto');
            const coContenedorMixto = document.getElementById('co_contenedor_mixto');
            const btnAgregarMetodoCheckout = document.getElementById('btnAgregarMetodoCheckout');
            const coMetodosIndividuales = JSON.parse(coContenedorMixto?.dataset.metodosIndividuales || '{}');

            function recalcularCheckoutMixto() {
                if (!coContenedorMixto) return;
                let suma = 0;
                coContenedorMixto.querySelectorAll('.co-monto-mixto').forEach(function (inp) {
                    suma += parseFloat(inp.value) || 0;
                });
                coMontoSaldoInput.value = suma.toFixed(2);
            }

            function crearFilaCheckoutMixto(metodoPreseleccionado, montoInicial) {
                const opciones = Object.entries(coMetodosIndividuales)
                    .map(([k, v]) => `<option value="${k}" ${k === metodoPreseleccionado ? 'selected' : ''}>${v}</option>`)
                    .join('');
                const fila = document.createElement('div');
                fila.className = 'row g-2 align-items-center co-fila-mixto';
                fila.innerHTML = `
                    <div class="col-6 col-sm-7">
                        <select name="metodos_pago_saldo[]" class="form-select form-select-sm">${opciones}</select>
                    </div>
                    <div class="col-4 col-sm-4">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text">S/</span>
                            <input type="number" step="0.01" min="0" name="montos_saldo[]" class="form-control co-monto-mixto" value="${montoInicial}">
                        </div>
                    </div>
                    <div class="col-2 col-sm-1 text-end">
                        <button type="button" class="btn btn-outline-danger btn-sm btn-co-quitar-pago" title="Quitar método">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                `;
                return fila;
            }

            function alternarCheckoutMixto() {
                const selectedOpt = coMetodoSelect?.options[coMetodoSelect.selectedIndex];
                const esMixto = selectedOpt?.dataset.esMixto === '1';

                if (esMixto) {
                    coPanelMixto?.classList.remove('d-none');
                    coMontoSaldoInput.readOnly = true;

                    if (coContenedorMixto && coContenedorMixto.children.length === 0) {
                        const claves = Object.keys(coMetodosIndividuales);
                        const saldoActual = (parseFloat(coMontoSaldoInput.value) || 0).toFixed(2);
                        coContenedorMixto.appendChild(crearFilaCheckoutMixto(claves[0] || '', saldoActual));
                        if (claves.length > 1) {
                            coContenedorMixto.appendChild(crearFilaCheckoutMixto(claves[1], '0.00'));
                        }
                    }

                    coContenedorMixto?.querySelectorAll('select, input').forEach(function (el) {
                        el.disabled = false;
                    });
                    recalcularCheckoutMixto();
                } else {
                    coPanelMixto?.classList.add('d-none');
                    coMontoSaldoInput.readOnly = false;
                    coContenedorMixto?.querySelectorAll('select, input').forEach(function (el) {
                        el.disabled = true;
                    });
                }
            }

            coMetodoSelect?.addEventListener('change', alternarCheckoutMixto);

            coContenedorMixto?.addEventListener('input', function (e) {
                if (e.target.classList.contains('co-monto-mixto')) {
                    recalcularCheckoutMixto();
                }
            });

            coContenedorMixto?.addEventListener('click', function (e) {
                const btnQuitar = e.target.closest('.btn-co-quitar-pago');
                if (!btnQuitar) return;
                const filas = coContenedorMixto.querySelectorAll('.co-fila-mixto');
                if (filas.length > 1) {
                    btnQuitar.closest('.co-fila-mixto').remove();
                } else {
                    filas[0].querySelector('.co-monto-mixto').value = '0.00';
                }
                recalcularCheckoutMixto();
            });

            btnAgregarMetodoCheckout?.addEventListener('click', function () {
                const claves = Object.keys(coMetodosIndividuales);
                coContenedorMixto?.appendChild(crearFilaCheckoutMixto(claves[0] || '', '0.00'));
            });

            document.querySelectorAll('.btn-abrir-checkout').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    document.getElementById('formCheckOut').action = this.dataset.action;
                    document.getElementById('co_room').textContent = this.dataset.room;
                    document.getElementById('co_guest').textContent = this.dataset.guest;
                    document.getElementById('co_total').textContent = 'S/ ' + this.dataset.total;
                    document.getElementById('co_adelanto').textContent = 'S/ ' + this.dataset.adelanto;
                    document.getElementById('co_saldo').textContent = 'S/ ' + this.dataset.saldo;
                    coMontoSaldoInput.value = this.dataset.saldo;
                    if (coMetodoSelect && coMetodoSelect.options.length > 0) {
                        coMetodoSelect.selectedIndex = 0;
                    }
                    if (coContenedorMixto) {
                        coContenedorMixto.innerHTML = '';
                    }
                    alternarCheckoutMixto();
                });
            });

            // Registro rápido de cliente desde Check-In
            const modalCheckInEl = document.getElementById('modalCheckIn');
            const modalClienteEl = document.getElementById('modalClienteRapido');
            const formClienteRapido = document.getElementById('formClienteRapido');
            const quickClientErrors = document.getElementById('quickClientErrors');

            document.getElementById('btnAbrirNuevoClienteRapido')?.addEventListener('click', function () {
                quickClientErrors.classList.add('d-none');
                formClienteRapido.reset();
                bootstrap.Modal.getOrCreateInstance(modalClienteEl).show();
            });

            formClienteRapido?.addEventListener('submit', async function (e) {
                e.preventDefault();
                quickClientErrors.classList.add('d-none');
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
                        const msgs = data.errors ? Object.values(data.errors).flat() : [data.message || 'Error al registrar cliente.'];
                        quickClientErrors.innerHTML = msgs.join('<br>');
                        quickClientErrors.classList.remove('d-none');
                        return;
                    }

                    const selectCliente = document.getElementById('ci_cliente_id');
                    const opt = new Option(`${data.cliente.numero_documento} - ${data.cliente.nombre}`, data.cliente.id, true, true);
                    selectCliente.add(opt);
                    bootstrap.Modal.getInstance(modalClienteEl)?.hide();
                    bootstrap.Modal.getOrCreateInstance(modalCheckInEl).show();
                } catch (err) {
                    quickClientErrors.textContent = 'No se pudo guardar el cliente.';
                    quickClientErrors.classList.remove('d-none');
                }
            });
        });
    </script>
@stop
