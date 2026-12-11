@extends('adminlte::page')

@section('title', 'Calendario de Reservas')

@section('css')
    <style>
        .matriz-wrapper {
            max-height: 70vh;
            overflow: auto;
            border: 1px solid #dee2e6;
            border-radius: 6px;
        }
        .matriz-tabla {
            border-collapse: separate;
            border-spacing: 0;
            width: max-content;
            min-width: 100%;
            font-size: 0.78rem;
        }
        .matriz-tabla th,
        .matriz-tabla td {
            border-right: 1px solid #dee2e6;
            border-bottom: 1px solid #dee2e6;
            vertical-align: middle;
        }
        .matriz-tabla thead th {
            position: sticky;
            top: 0;
            z-index: 3;
            background-color: #1e293b;
            color: #fff;
            text-align: center;
            padding: 6px 4px;
            min-width: 78px;
            white-space: nowrap;
        }
        .matriz-tabla thead th.col-hoy {
            background-color: #0d6efd;
        }
        .matriz-tabla .col-fija {
            position: sticky;
            left: 0;
            z-index: 2;
            min-width: 185px;
            max-width: 185px;
            background-color: #f8f9fa;
            font-weight: 700;
            padding: 6px 10px;
            border-right: 2px solid #adb5bd;
        }
        .matriz-tabla thead th.col-fija {
            z-index: 4;
            background-color: #0f172a;
            color: #fff;
            text-align: left;
        }
        .celda-dia {
            height: 36px;
            padding: 2px 4px;
            text-align: center;
            min-width: 78px;
            max-width: 96px;
        }
        .celda-ocupada {
            display: block;
            width: 100%;
            height: 100%;
            padding: 4px 4px;
            border-radius: 4px;
            font-weight: 700;
            font-size: 0.7rem;
            line-height: 1.15;
            text-decoration: none;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            transition: filter 0.12s ease;
        }
        .celda-ocupada:hover {
            filter: brightness(0.93);
        }
        .celda-libre {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 28px;
            color: transparent;
            text-decoration: none;
            border-radius: 4px;
            transition: background-color 0.12s ease, color 0.12s ease;
        }
        .celda-libre:hover {
            background-color: #e7f1ff;
            color: #0d6efd;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            .matriz-wrapper {
                max-height: none;
                overflow: visible;
            }
        }
    </style>
@stop

@section('content_header')
    <div class="card w-100 mb-0 shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded bg-primary bg-opacity-10 text-primary p-2 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                    <i class="bi bi-calendar3 fs-4"></i>
                </div>
                <div>
                    <h1 class="h4 mb-0 fw-bold">Calendario de Ocupación de Habitaciones</h1>
                    <small class="text-secondary">Mes: <strong>{{ $tituloMes }}</strong> &bull; Cuadro diario anti-cruces de habitaciones</small>
                </div>
            </div>
            <div class="ms-auto d-flex flex-wrap gap-2 no-print">
                <button type="button" class="btn btn-outline-secondary" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i> Imprimir Cuadro
                </button>
                <a href="{{ route('admin.reservas.index') }}" class="btn btn-outline-primary">
                    <i class="bi bi-list-ul me-1"></i> Lista de Reservas
                </a>
                <a href="{{ route('admin.reservas.create', ['origen' => 'calendario']) }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i> Nueva Reserva
                </a>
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

    <div class="card shadow-sm">
        <div class="card-header no-print">
            <form method="GET" action="{{ route('admin.calendario') }}" class="row g-2 align-items-center">
                <div class="col-12 col-lg-auto d-flex align-items-center gap-1 me-lg-auto">
                    <a href="{{ route('admin.calendario', ['mes' => $mesAnterior, 'piso_id' => $pisoId, 'categoria_id' => $categoriaId, 'buscar' => $buscar]) }}" class="btn btn-outline-secondary btn-sm" title="Mes anterior">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                    <input type="month" name="mes" value="{{ $mesActual }}" class="form-control form-control-sm" style="width: 155px;" onchange="this.form.submit()">
                    <a href="{{ route('admin.calendario', ['mes' => $mesSiguiente, 'piso_id' => $pisoId, 'categoria_id' => $categoriaId, 'buscar' => $buscar]) }}" class="btn btn-outline-secondary btn-sm" title="Mes siguiente">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                    <a href="{{ route('admin.calendario') }}" class="btn btn-outline-primary btn-sm ms-1">Hoy</a>
                </div>

                <div class="col-6 col-sm-auto">
                    <select name="piso_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Todos los pisos</option>
                        @foreach ($pisos as $piso)
                            <option value="{{ $piso->id }}" {{ (string) $pisoId === (string) $piso->id ? 'selected' : '' }}>
                                {{ $piso->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-sm-auto">
                    <select name="categoria_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Todas las categorías</option>
                        @foreach ($categorias as $cat)
                            <option value="{{ $cat->id }}" {{ (string) $categoriaId === (string) $cat->id ? 'selected' : '' }}>
                                {{ $cat->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-sm-auto">
                    <div class="input-group input-group-sm">
                        <input type="text" name="buscar" class="form-control" value="{{ $buscar }}" placeholder="Buscar cliente o empresa...">
                        <button type="submit" class="btn btn-primary" title="Buscar"><i class="bi bi-search"></i></button>
                        @if ($buscar !== '' || $pisoId !== '' || $categoriaId !== '')
                            <a href="{{ route('admin.calendario', ['mes' => $mesActual]) }}" class="btn btn-outline-secondary" title="Limpiar"><i class="bi bi-x-lg"></i></a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <div class="card-body p-2">
            <div class="d-flex flex-wrap align-items-center gap-3 small mb-2 px-1">
                <span><span class="badge text-bg-danger">&nbsp;</span> Hospedado (Check-In activo)</span>
                <span><span class="badge" style="background-color: #dbeafe; color: #1e3a8a; border: 1px solid #93c5fd;">Cliente</span> Reserva Confirmada / Pendiente</span>
                <span><span class="badge text-bg-light border text-secondary">Finalizado</span> Estadía completada</span>
                <span class="text-secondary ms-auto no-print"><i class="bi bi-hand-index me-1"></i> Haz clic en una celda vacía para reservar sin cruces</span>
            </div>

            <div class="matriz-wrapper">
                <table class="matriz-tabla">
                    <thead>
                        <tr>
                            <th class="col-fija">Habitación / Tipo</th>
                            @foreach ($diasMes as $dia)
                                <th class="{{ $dia['esHoy'] ? 'col-hoy' : '' }}">
                                    <div>{{ $dia['etiqueta'] }}</div>
                                    <div class="fw-normal opacity-75" style="font-size: 0.65rem;">{{ $dia['diaSemana'] }}</div>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($habitaciones as $hab)
                            <tr>
                                <td class="col-fija">
                                    <div class="text-dark">{{ $hab->numero }} - {{ $hab->categoria?->nombre ?? 'ESTÁNDAR' }}</div>
                                    <div class="text-secondary fw-normal" style="font-size: 0.68rem;">{{ $hab->piso?->nombre }}</div>
                                </td>

                                @foreach ($diasMes as $dia)
                                    @php
                                        $bloque = $matriz[$hab->id][$dia['fecha']] ?? null;
                                    @endphp
                                    <td class="celda-dia {{ $dia['esHoy'] ? 'bg-primary bg-opacity-10' : '' }}">
                                        @if ($bloque)
                                            <a
                                                href="{{ $bloque['url'] }}"
                                                class="celda-ocupada"
                                                style="background-color: {{ $bloque['color'] }}; color: {{ !empty($bloque['textoClaro']) ? '#ffffff' : '#0f172a' }};"
                                                title="{{ $bloque['tooltip'] }}"
                                            >
                                                {{ $bloque['cliente'] }}
                                            </a>
                                        @else
                                            <a
                                                href="{{ route('admin.reservas.create', ['habitacion_id' => $hab->id, 'fecha_entrada' => $dia['fecha'], 'origen' => 'calendario']) }}"
                                                class="celda-libre no-print"
                                                title="Reservar Hab. {{ $hab->numero }} desde {{ $dia['etiqueta'] }}"
                                            >
                                                <i class="bi bi-plus-lg"></i>
                                            </a>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($diasMes) + 1 }}" class="text-start ps-3 py-4 text-secondary">
                                    No hay habitaciones registradas para los filtros seleccionados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@stop
