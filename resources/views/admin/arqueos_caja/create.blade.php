@extends('adminlte::page')

@section('title', 'Aperturar Caja')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="h4 mb-0 fw-bold">Aperturar Caja</h1>
            <small class="text-secondary">Control de Cajas / Nuevo turno de caja</small>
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
                    <h3 class="h6 mb-0 fw-bold">Aperturar Caja</h3>
                    <a href="{{ route('admin.control_cajas.index') }}" class="btn-close ms-auto" aria-label="Cerrar"></a>
                </div>

                <form action="{{ route('admin.control_cajas.store') }}" method="POST">
                    @csrf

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
                                <label for="caja_id" class="form-label small fw-semibold">Caja Asignada</label>
                                <select name="caja_id" id="caja_id" class="form-select @error('caja_id') is-invalid @enderror" required>
                                    @foreach ($cajas as $caja)
                                        <option value="{{ $caja->id }}" {{ (string) old('caja_id') === (string) $caja->id ? 'selected' : '' }}>
                                            {{ $caja->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Responsable</label>
                                <input type="text" class="form-control bg-body-secondary text-uppercase" value="{{ Auth::user()->name }}" readonly>
                            </div>

                            <div class="col-md-6">
                                <label for="monto_apertura" class="form-label small fw-semibold">Monto Inicial / Apertura (S/)</label>
                                <div class="input-group">
                                    <span class="input-group-text">S/</span>
                                    <input
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        name="monto_apertura"
                                        id="monto_apertura"
                                        class="form-control fw-bold @error('monto_apertura') is-invalid @enderror"
                                        value="{{ old('monto_apertura', '100.00') }}"
                                        required
                                    >
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Fecha y Hora</label>
                                <input type="text" class="form-control bg-body-secondary" value="{{ now()->format('d/m/Y H:i') }}" readonly>
                            </div>

                            <div class="col-12">
                                <label for="observacion" class="form-label small fw-semibold">Observación <span class="text-secondary fw-normal">(Opcional)</span></label>
                                <textarea name="observacion" id="observacion" rows="2" class="form-control" placeholder="Notas de apertura de turno...">{{ old('observacion') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.control_cajas.index') }}" class="btn btn-secondary text-uppercase">Cerrar</a>
                        <button type="submit" class="btn btn-primary text-uppercase">Aperturar Caja</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
