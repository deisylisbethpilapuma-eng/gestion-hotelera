@extends('adminlte::page')

@section('title', 'Editar Categoría')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="h4 mb-0 fw-bold">Editar Categoría</h1>
            <small class="text-secondary">Categorías / {{ $categoria->nombre }}</small>
        </div>
        <a href="{{ route('admin.categorias.index') }}" class="btn btn-secondary btn-sm">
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
                    <a href="{{ route('admin.categorias.index') }}" class="btn-close" aria-label="Cerrar"></a>
                </div>
                <form action="{{ route('admin.categorias.update', $categoria) }}" method="POST">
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
                                <label for="nombre" class="form-label small fw-semibold">Nombre de la Categoría</label>
                                <input type="text" name="nombre" id="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $categoria->nombre) }}" maxlength="100" required>
                            </div>
                            <div class="col-md-3">
                                <label for="precio_noche" class="form-label small fw-semibold">Precio por Noche (S/)</label>
                                <input type="number" step="0.01" min="0" name="precio_noche" id="precio_noche" class="form-control @error('precio_noche') is-invalid @enderror" value="{{ old('precio_noche', $categoria->precio_noche) }}" required>
                            </div>
                            <div class="col-md-3">
                                <label for="capacidad" class="form-label small fw-semibold">Capacidad (Huéspedes)</label>
                                <input type="number" min="1" max="20" name="capacidad" id="capacidad" class="form-control @error('capacidad') is-invalid @enderror" value="{{ old('capacidad', $categoria->capacidad) }}" required>
                            </div>
                            <div class="col-12">
                                <label for="descripcion" class="form-label small fw-semibold">Descripción <span class="text-secondary fw-normal">(Opcional)</span></label>
                                <input type="text" name="descripcion" id="descripcion" class="form-control @error('descripcion') is-invalid @enderror" value="{{ old('descripcion', $categoria->descripcion) }}" maxlength="255">
                            </div>
                            <div class="col-12">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" name="activo" id="activo" value="1" {{ old('activo', $categoria->activo) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="activo">Categoría activa</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.categorias.index') }}" class="btn btn-secondary text-uppercase">Cerrar</a>
                        <button type="submit" class="btn btn-primary text-uppercase">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
