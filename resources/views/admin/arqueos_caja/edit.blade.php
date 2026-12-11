@extends('adminlte::page')

@section('title', 'Editar Arqueo de Caja')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="h4 mb-0 fw-bold">Editar Registro de Caja #{{ $arqueo->id }}</h1>
            <small class="text-secondary">{{ $arqueo->caja?->nombre }} &bull; {{ $arqueo->responsable?->name }}</small>
        </div>
        <a href="{{ route('admin.control_cajas.index') }}" class="btn btn-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Volver al listado
        </a>
    </div>
@stop

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-7 col-xl-6">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="h6 mb-0 fw-bold">Editar</h3>
                    <a href="{{ route('admin.control_cajas.index') }}" class="btn-close ms-auto" aria-label="Cerrar"></a>
                </div>

                <form action="{{ route('admin.control_cajas.update', $arqueo) }}" method="POST">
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
                                <label class="form-label small fw-semibold">Caja</label>
                                <input type="text" class="form-control bg-body-secondary" value="{{ $arqueo->caja?->nombre }}" readonly>
                            </div>

                            <div class="col-md-6">
                                <label for="monto_apertura" class="form-label small fw-semibold">Monto Apertura (S/)</label>
                                <input
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    name="monto_apertura"
                                    id="monto_apertura"
                                    class="form-control fw-bold"
                                    value="{{ old('monto_apertura', $arqueo->monto_apertura) }}"
                                    {{ $arqueo->estaAbierto() ? '' : 'readonly' }}
                                    required
                                >
                            </div>

                            <div class="col-12">
                                <label for="observacion" class="form-label small fw-semibold">Observación</label>
                                <textarea name="observacion" id="observacion" rows="3" class="form-control">{{ old('observacion', $arqueo->observacion) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.control_cajas.index') }}" class="btn btn-secondary text-uppercase">Cerrar</a>
                        <button type="submit" class="btn btn-primary text-uppercase">Guardar Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
