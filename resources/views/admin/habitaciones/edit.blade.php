@extends('adminlte::page')

@section('title', 'Editar Habitación')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="h4 mb-0 fw-bold">Editar Habitación</h1>
            <small class="text-secondary">Habitaciones / Habitación {{ $habitacion->numero }}</small>
        </div>
        <a href="{{ route('admin.habitaciones.index') }}" class="btn btn-secondary btn-sm">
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
                    <a href="{{ route('admin.habitaciones.index') }}" class="btn-close" aria-label="Cerrar"></a>
                </div>
                <form action="{{ route('admin.habitaciones.update', $habitacion) }}" method="POST">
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
                                <label for="numero" class="form-label small fw-semibold">Número / Nombre de Habitación</label>
                                <input type="text" name="numero" id="numero" class="form-control @error('numero') is-invalid @enderror" value="{{ old('numero', $habitacion->numero) }}" maxlength="30" required>
                            </div>

                            <div class="col-md-6">
                                <label for="piso_id" class="form-label small fw-semibold">Piso / Nivel</label>
                                <select name="piso_id" id="piso_id" class="form-select @error('piso_id') is-invalid @enderror" required>
                                    <option value="">[SELECCIONE]</option>
                                    @foreach ($pisos as $piso)
                                        <option value="{{ $piso->id }}" {{ (string) old('piso_id', $habitacion->piso_id) === (string) $piso->id ? 'selected' : '' }}>
                                            {{ $piso->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="categoria_habitacion_id" class="form-label small fw-semibold">Categoría</label>
                                <select name="categoria_habitacion_id" id="categoria_habitacion_id" class="form-select @error('categoria_habitacion_id') is-invalid @enderror" required>
                                    <option value="">[SELECCIONE]</option>
                                    @foreach ($categorias as $categoria)
                                        <option value="{{ $categoria->id }}" {{ (string) old('categoria_habitacion_id', $habitacion->categoria_habitacion_id) === (string) $categoria->id ? 'selected' : '' }}>
                                            {{ $categoria->nombre }} (S/ {{ number_format((float) $categoria->precio_noche, 2) }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="precio_noche" class="form-label small fw-semibold">
                                    Precio / Noche (S/) <span class="text-secondary fw-normal">(Opcional: hereda de categoría)</span>
                                </label>
                                <input type="number" step="0.01" min="0" name="precio_noche" id="precio_noche" class="form-control @error('precio_noche') is-invalid @enderror" value="{{ old('precio_noche', $habitacion->precio_noche) }}">
                            </div>

                            <div class="col-md-6">
                                <label for="detalle" class="form-label small fw-semibold">Detalle / Equipamiento</label>
                                <input type="text" name="detalle" id="detalle" class="form-control @error('detalle') is-invalid @enderror" value="{{ old('detalle', $habitacion->detalle) }}" maxlength="255">
                            </div>

                            <div class="col-md-6">
                                <label for="estado" class="form-label small fw-semibold">Estado</label>
                                <select name="estado" id="estado" class="form-select @error('estado') is-invalid @enderror" required>
                                    @foreach ($estados as $codigo => $info)
                                        <option value="{{ $codigo }}" {{ (int) old('estado', $habitacion->estado) === (int) $codigo ? 'selected' : '' }}>
                                            {{ $info['titulo'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12">
                                <label for="notas_estado" class="form-label small fw-semibold">Nota de Estado <span class="text-secondary fw-normal">(Opcional: limpieza o mantenimiento)</span></label>
                                <input type="text" name="notas_estado" id="notas_estado" class="form-control @error('notas_estado') is-invalid @enderror" value="{{ old('notas_estado', $habitacion->notas_estado) }}" maxlength="255">
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.habitaciones.index') }}" class="btn btn-secondary text-uppercase">Cerrar</a>
                        <button type="submit" class="btn btn-primary text-uppercase">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
