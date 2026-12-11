@extends('adminlte::page')

@section('title', 'Panel Principal')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1 class="m-0 fw-bold">Panel Principal</h1>
            <small class="text-secondary">
                Bienvenido, <strong>{{ Auth::user()->name }}</strong> &bull; Sede Principal - Huamanga
            </small>
        </div>
        <span class="badge text-bg-success px-3 py-2">
            <i class="bi bi-shield-check me-1"></i> Sesión Activa
        </span>
    </div>
@stop

@section('content')
    <div class="row g-3">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="small-box text-bg-success">
                <div class="inner">
                    <h3>{{ $conteos['disponibles'] ?? 0 }}</h3>
                    <p>Habitaciones Disponibles</p>
                </div>
                <i class="small-box-icon bi bi-door-open"></i>
                <a href="{{ route('admin.recepcion.index', ['estado' => 1]) }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                    Ir a Recepción <i class="bi bi-arrow-right-circle"></i>
                </a>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="small-box text-bg-danger">
                <div class="inner">
                    <h3>{{ $conteos['ocupadas'] ?? 0 }}</h3>
                    <p>Habitaciones Ocupadas</p>
                </div>
                <i class="small-box-icon bi bi-person-check"></i>
                <a href="{{ route('admin.recepcion.index', ['estado' => 2]) }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                    Ver Ocupación <i class="bi bi-arrow-right-circle"></i>
                </a>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="small-box text-bg-info">
                <div class="inner">
                    <h3>S/ {{ number_format((float) ($conteos['caja_actual'] ?? 0), 2) }}</h3>
                    <p>{{ !empty($conteos['caja_abierta']) ? 'Caja Actual (Abierta)' : 'Caja Actual (Cerrada)' }}</p>
                </div>
                <i class="small-box-icon bi bi-cash-stack"></i>
                <a href="{{ route('admin.control_cajas.index') }}" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
                    Control de Cajas <i class="bi bi-arrow-right-circle"></i>
                </a>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="small-box text-bg-warning">
                <div class="inner">
                    <h3>{{ $conteos['limpieza_mantenimiento'] ?? 0 }}</h3>
                    <p>Limpieza / Mantenimiento</p>
                </div>
                <i class="small-box-icon bi bi-stars"></i>
                <a href="{{ route('admin.recepcion.index', ['estado' => 3]) }}" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
                    Ver Habitaciones <i class="bi bi-arrow-right-circle"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="card mt-3 shadow-sm">
        <div class="card-header">
            <h3 class="h6 mb-0 fw-bold">
                <i class="bi bi-building me-2 text-primary"></i> Accesos Rápidos de Gestión Hotelera
            </h3>
        </div>
        <div class="card-body d-flex flex-wrap gap-2">
            <a href="{{ route('admin.calendario') }}" class="btn btn-primary">
                <i class="bi bi-calendar3 me-1"></i> Calendario de Reservas
            </a>
            <a href="{{ route('admin.recepcion.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-calendar2-check me-1"></i> Recepción &amp; Ocupación
            </a>
            <a href="{{ route('admin.habitaciones.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-door-closed me-1"></i> Habitaciones
            </a>
            <a href="{{ route('admin.categorias.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-tags me-1"></i> Categorías
            </a>
            <a href="{{ route('admin.pisos.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-layers me-1"></i> Pisos / Niveles
            </a>
            <a href="{{ route('admin.clientes.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-people me-1"></i> Clientes &amp; Huéspedes
            </a>
        </div>
    </div>
@stop
