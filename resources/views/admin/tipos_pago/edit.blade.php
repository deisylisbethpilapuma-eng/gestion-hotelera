@extends('adminlte::page')

@section('title', 'Editar Tipo de Pago')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="h4 mb-0 fw-bold">Editar Tipo de Pago</h1>
            <small class="text-secondary">Tipos de Pago / {{ $tipoPago->nombre }}</small>
        </div>
        <a href="{{ route('admin.tipos_pago.index') }}" class="btn btn-secondary btn-sm">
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
                    <a href="{{ route('admin.tipos_pago.index') }}" class="btn-close ms-auto" aria-label="Cerrar"></a>
                </div>

                <form action="{{ route('admin.tipos_pago.update', $tipoPago) }}" method="POST" enctype="multipart/form-data">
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

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nombre" class="form-label small fw-semibold">Nombre</label>
                                <input type="text" name="nombre" id="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $tipoPago->nombre) }}" maxlength="80" required>
                            </div>

                            <div class="col-md-6">
                                <label for="categoria" class="form-label small fw-semibold">Categoría</label>
                                <select name="categoria" id="categoria" class="form-select @error('categoria') is-invalid @enderror" required>
                                    @foreach ($categorias as $clave => $etiqueta)
                                        <option value="{{ $clave }}" {{ old('categoria', $tipoPago->categoria) === $clave ? 'selected' : '' }}>
                                            {{ $etiqueta }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="banco" class="form-label small fw-semibold">Banco / Entidad <span class="text-secondary fw-normal">(Opcional)</span></label>
                                <input type="text" name="banco" id="banco" class="form-control" value="{{ old('banco', $tipoPago->banco) }}" maxlength="80">
                            </div>

                            <div class="col-md-6">
                                <label for="numero_cuenta" class="form-label small fw-semibold">Número Celular / Cuenta / CCI <span class="text-secondary fw-normal">(Opcional)</span></label>
                                <input type="text" name="numero_cuenta" id="numero_cuenta" class="form-control" value="{{ old('numero_cuenta', $tipoPago->numero_cuenta) }}" maxlength="80">
                            </div>

                            <div class="col-12">
                                <label for="titular" class="form-label small fw-semibold">Titular de la Cuenta <span class="text-secondary fw-normal">(Opcional)</span></label>
                                <input type="text" name="titular" id="titular" class="form-control" value="{{ old('titular', $tipoPago->titular) }}" maxlength="150">
                            </div>

                            <div class="col-12">
                                <label for="instrucciones" class="form-label small fw-semibold">Instrucciones <span class="text-secondary fw-normal">(Opcional)</span></label>
                                <input type="text" name="instrucciones" id="instrucciones" class="form-control" value="{{ old('instrucciones', $tipoPago->instrucciones) }}" maxlength="255">
                            </div>

                            <div class="col-12">
                                <label for="qr_imagen" class="form-label small fw-semibold">Imagen QR (Yape / Plin) <span class="text-secondary fw-normal">(Opcional)</span></label>
                                <input type="file" name="qr_imagen" id="qr_imagen" class="form-control @error('qr_imagen') is-invalid @enderror" accept="image/*">
                                @if ($tipoPago->qr_ruta)
                                    <div class="mt-2 d-flex align-items-center gap-3">
                                        <img src="{{ asset($tipoPago->qr_ruta) }}" alt="QR {{ $tipoPago->nombre }}" class="img-thumbnail" style="max-height: 90px;">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="eliminar_qr" id="eliminar_qr" value="1">
                                            <label class="form-check-label small text-danger" for="eliminar_qr">Eliminar imagen QR actual</label>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="col-12">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" name="activo" id="activo" value="1" {{ old('activo', $tipoPago->activo) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="activo">Tipo de pago activo</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.tipos_pago.index') }}" class="btn btn-secondary text-uppercase">Cerrar</a>
                        <button type="submit" class="btn btn-primary text-uppercase">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
