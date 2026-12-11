@extends('adminlte::page')

@section('title', 'Editar Reserva')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="h4 mb-0 fw-bold">Editar Reserva #{{ $reserva->id }}</h1>
            <small class="text-secondary">Validación automática anti-cruces por fecha y hora</small>
        </div>
        <a href="{{ route('admin.reservas.index') }}" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Volver al listado
        </a>
    </div>
@stop

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-9 col-xl-8">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="h6 mb-0 fw-bold">Editar Reserva</h3>
                    <a href="{{ route('admin.reservas.index') }}" class="btn-close ms-auto" aria-label="Cerrar"></a>
                </div>

                <form action="{{ route('admin.reservas.update', $reserva) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="card-body">
                        @if (session('error'))
                            <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
                                <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="habitacion_id" class="form-label small fw-semibold">Habitación</label>
                                <select name="habitacion_id" id="habitacion_id" class="form-select" required>
                                    @foreach ($habitaciones as $hab)
                                        <option value="{{ $hab->id }}" {{ (string) old('habitacion_id', $reserva->habitacion_id) === (string) $hab->id ? 'selected' : '' }}>
                                            {{ $hab->numero }} - {{ $hab->categoria?->nombre }} ({{ $hab->piso?->nombre }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label for="cliente_id" class="form-label small fw-semibold mb-0">Cliente / Empresa</label>
                                    <button type="button" class="btn btn-outline-primary btn-sm py-0 px-2" data-bs-toggle="modal" data-bs-target="#modalClienteRapidoReserva">
                                        <i class="bi bi-person-plus me-1"></i> Nuevo Cliente
                                    </button>
                                </div>
                                <select name="cliente_id" id="cliente_id" class="form-select" required>
                                    @foreach ($clientes as $cliente)
                                        <option value="{{ $cliente->id }}" {{ (string) old('cliente_id', $reserva->cliente_id) === (string) $cliente->id ? 'selected' : '' }}>
                                            {{ $cliente->numero_documento }} - {{ $cliente->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label for="fecha_entrada" class="form-label small fw-semibold">Fecha Entrada</label>
                                <input type="date" name="fecha_entrada" id="fecha_entrada" class="form-control" value="{{ old('fecha_entrada', $reserva->fecha_entrada?->format('Y-m-d')) }}" required>
                            </div>

                            <div class="col-md-3">
                                <label for="hora_entrada" class="form-label small fw-semibold">Hora Entrada</label>
                                <input type="time" name="hora_entrada" id="hora_entrada" class="form-control" value="{{ old('hora_entrada', substr($reserva->hora_entrada, 0, 5)) }}" required>
                            </div>

                            <div class="col-md-3">
                                <label for="fecha_salida" class="form-label small fw-semibold">Fecha Salida</label>
                                <input type="date" name="fecha_salida" id="fecha_salida" class="form-control" value="{{ old('fecha_salida', $reserva->fecha_salida?->format('Y-m-d')) }}" required>
                            </div>

                            <div class="col-md-3">
                                <label for="hora_salida" class="form-label small fw-semibold">Hora Salida</label>
                                <input type="time" name="hora_salida" id="hora_salida" class="form-control" value="{{ old('hora_salida', substr($reserva->hora_salida, 0, 5)) }}" required>
                            </div>

                            <div class="col-md-3">
                                <label for="tipo_tarifa" class="form-label small fw-semibold">Tipo de Tarifa</label>
                                <select name="tipo_tarifa" id="tipo_tarifa" class="form-select" required>
                                    @foreach ($tiposTarifa as $clave => $etiqueta)
                                        <option value="{{ $clave }}" {{ old('tipo_tarifa', $reserva->tipo_tarifa) === $clave ? 'selected' : '' }}>{{ $etiqueta }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label for="precio_estimado" class="form-label small fw-semibold">Precio Estimado (S/)</label>
                                <input type="number" step="0.01" min="0" name="precio_estimado" id="precio_estimado" class="form-control fw-bold" value="{{ old('precio_estimado', $reserva->precio_estimado) }}" required>
                            </div>

                            <div class="col-md-3">
                                <label for="adelanto" class="form-label small fw-semibold">Adelanto (S/)</label>
                                <input type="number" step="0.01" min="0" name="adelanto" id="adelanto" class="form-control" value="{{ old('adelanto', $reserva->adelanto) }}">
                            </div>

                            <div class="col-md-3">
                                <label for="estado" class="form-label small fw-semibold">Estado</label>
                                <select name="estado" id="estado" class="form-select" required>
                                    @foreach ($estados as $clave => $info)
                                        <option value="{{ $clave }}" {{ old('estado', $reserva->estado) === $clave ? 'selected' : '' }}>{{ $info['titulo'] }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12">
                                <label for="observacion" class="form-label small fw-semibold">Observación</label>
                                <textarea name="observacion" id="observacion" rows="2" class="form-control">{{ old('observacion', $reserva->observacion) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.reservas.index') }}" class="btn btn-secondary text-uppercase">Cerrar</a>
                        <button type="submit" class="btn btn-primary text-uppercase">Guardar Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalClienteRapidoReserva" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <form id="formClienteRapidoReserva" class="modal-content" data-store-url="{{ route('admin.clientes.store') }}">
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
                    <button type="submit" class="btn btn-primary px-4">GUARDAR</button>
                </div>
            </form>
        </div>
    </div>
@stop

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modalClienteEl = document.getElementById('modalClienteRapidoReserva');
            const formClienteRapido = document.getElementById('formClienteRapidoReserva');
            const quickClientErrors = document.getElementById('quickClientErrors');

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

                    const selectCliente = document.getElementById('cliente_id');
                    const opt = new Option(`${data.cliente.numero_documento} - ${data.cliente.nombre}`, data.cliente.id, true, true);
                    selectCliente.add(opt);
                    formClienteRapido.reset();
                    bootstrap.Modal.getInstance(modalClienteEl)?.hide();
                } catch (err) {
                    quickClientErrors.textContent = 'No se pudo guardar el cliente.';
                    quickClientErrors.classList.remove('d-none');
                }
            });
        });
    </script>
@stop
