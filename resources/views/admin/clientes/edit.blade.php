@extends('adminlte::page')

@section('title', 'Editar Cliente')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="h4 mb-0 fw-bold">Editar Cliente</h1>
            <small class="text-secondary">Clientes &amp; Huéspedes / {{ $cliente->nombre }}</small>
        </div>
        <a href="{{ route('admin.clientes.index') }}" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Volver al listado
        </a>
    </div>
@stop

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8 col-xl-7">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="h6 mb-0 fw-bold">Editar</h3>
                    <a href="{{ route('admin.clientes.index') }}" class="btn-close" aria-label="Cerrar"></a>
                </div>

                <form action="{{ route('admin.clientes.update', $cliente) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="card-body">
                        <div id="lookupFeedback" class="alert d-none py-2 px-3 small mb-3" role="alert"></div>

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
                                <label for="tipo_documento" class="form-label small fw-semibold">
                                    Tipo Documento de Identidad
                                </label>
                                <select
                                    name="tipo_documento"
                                    id="tipo_documento"
                                    class="form-select @error('tipo_documento') is-invalid @enderror"
                                    required
                                >
                                    @foreach ($tiposDocumento as $clave => $etiqueta)
                                        <option value="{{ $clave }}" {{ old('tipo_documento', $cliente->tipo_documento) === $clave ? 'selected' : '' }}>
                                            {{ $etiqueta }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="numero_documento" class="form-label small fw-semibold">
                                    Número
                                </label>
                                <div class="input-group">
                                    <input
                                        type="text"
                                        name="numero_documento"
                                        id="numero_documento"
                                        class="form-control @error('numero_documento') is-invalid @enderror"
                                        value="{{ old('numero_documento', $cliente->numero_documento) }}"
                                        placeholder="Número doc."
                                        maxlength="20"
                                        required
                                    >
                                    <button
                                        type="button"
                                        class="btn btn-primary"
                                        id="btnBuscarDocumento"
                                        data-buscar-url="{{ route('admin.clientes.buscar') }}"
                                        title="Buscar número de documento"
                                        aria-label="Buscar número de documento"
                                    >
                                        <i class="bi bi-search"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-12">
                                <label for="nombre" class="form-label small fw-semibold">
                                    Nombre o Razón Social
                                </label>
                                <input
                                    type="text"
                                    name="nombre"
                                    id="nombre"
                                    class="form-control @error('nombre') is-invalid @enderror"
                                    value="{{ old('nombre', $cliente->nombre) }}"
                                    placeholder="Ej. JUAN CARLOS PÉREZ LÓPEZ"
                                    maxlength="200"
                                    required
                                >
                            </div>

                            <div class="col-md-6">
                                <label for="direccion" class="form-label small fw-semibold">
                                    Dirección
                                </label>
                                <input
                                    type="text"
                                    name="direccion"
                                    id="direccion"
                                    class="form-control @error('direccion') is-invalid @enderror"
                                    value="{{ old('direccion', $cliente->direccion) }}"
                                    placeholder="Dirección del cliente"
                                    maxlength="255"
                                >
                            </div>

                            <div class="col-md-6">
                                <label for="telefono" class="form-label small fw-semibold">
                                    Teléfono <span class="text-danger fw-normal">(Opcional)</span>
                                </label>
                                <input
                                    type="text"
                                    name="telefono"
                                    id="telefono"
                                    class="form-control @error('telefono') is-invalid @enderror"
                                    value="{{ old('telefono', $cliente->telefono) }}"
                                    placeholder="Número telefónico"
                                    maxlength="30"
                                >
                            </div>

                            <div class="col-12">
                                <label for="departamento" class="form-label small fw-semibold">
                                    Departamento
                                </label>
                                <select
                                    name="departamento"
                                    id="departamento"
                                    class="form-select @error('departamento') is-invalid @enderror"
                                >
                                    <option value="">[SELECCIONE]</option>
                                    @foreach ($departamentos as $departamento)
                                        <option value="{{ $departamento }}" {{ old('departamento', $cliente->departamento) === $departamento ? 'selected' : '' }}>
                                            {{ $departamento }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.clientes.index') }}" class="btn btn-secondary text-uppercase">
                            Cerrar
                        </a>
                        <button type="submit" class="btn btn-primary text-uppercase">
                            Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btnBuscar = document.getElementById('btnBuscarDocumento');
            const inputNumero = document.getElementById('numero_documento');
            const feedback = document.getElementById('lookupFeedback');
            const buscarUrl = btnBuscar?.dataset.buscarUrl;

            btnBuscar?.addEventListener('click', async function () {
                const numero = inputNumero.value.trim();
                feedback.classList.add('d-none');
                feedback.classList.remove('alert-info', 'alert-warning', 'alert-danger');

                if (!numero) {
                    feedback.classList.remove('d-none');
                    feedback.classList.add('alert-warning');
                    feedback.textContent = 'Ingresa un número de documento para buscar.';
                    return;
                }

                try {
                    const respuesta = await fetch(`${buscarUrl}?numero_documento=${encodeURIComponent(numero)}`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    const datos = await respuesta.json();

                    feedback.classList.remove('d-none');
                    if (datos.encontrado) {
                        feedback.classList.add('alert-warning');
                        feedback.textContent = `${datos.mensaje} (${datos.cliente.nombre})`;
                    } else {
                        feedback.classList.add('alert-info');
                        feedback.textContent = datos.mensaje;
                    }
                } catch (e) {
                    feedback.classList.remove('d-none');
                    feedback.classList.add('alert-danger');
                    feedback.textContent = 'No se pudo verificar el documento en este momento.';
                }
            });
        });
    </script>
@stop
