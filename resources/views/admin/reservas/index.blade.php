@extends('adminlte::page')

@section('title', 'Gestión de Reservas')

@section('content_header')
    <div class="card w-100 mb-0 shadow-sm">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded bg-primary bg-opacity-10 text-primary p-2 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                    <i class="bi bi-calendar-check fs-4"></i>
                </div>
                <div>
                    <h1 class="h4 mb-0 fw-bold">Gestión de Reservas</h1>
                    <small class="text-secondary">Listado de reservaciones futuras y control de llegada</small>
                </div>
            </div>
            <div class="ms-auto d-flex gap-2">
                <a href="{{ route('admin.calendario') }}" class="btn btn-outline-primary">
                    <i class="bi bi-calendar3 me-1"></i> Ver Calendario
                </a>
                <a href="{{ route('admin.reservas.create', ['origen' => 'lista']) }}" class="btn btn-primary px-3">
                    <i class="bi bi-plus-lg me-1"></i> Nuevo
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
        <div class="card-header">
            <form method="GET" action="{{ route('admin.reservas.index') }}" class="row g-2 align-items-center">
                <div class="col-12 col-md-auto me-md-auto">
                    <h3 class="h6 mb-0 fw-semibold">Listado de Reservas</h3>
                </div>
                <div class="col-12 col-sm-auto">
                    <select name="estado" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Todos los estados</option>
                        @foreach ($estados as $clave => $info)
                            <option value="{{ $clave }}" {{ $estadoSeleccionado === $clave ? 'selected' : '' }}>
                                {{ $info['titulo'] }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-sm-auto">
                    <div class="input-group input-group-sm">
                        <input type="text" name="buscar" class="form-control" value="{{ $buscar }}" placeholder="Buscar cliente o habitación...">
                        <button type="submit" class="btn btn-primary" title="Buscar"><i class="bi bi-search"></i></button>
                        @if ($buscar !== '' || $estadoSeleccionado !== '')
                            <a href="{{ route('admin.reservas.index') }}" class="btn btn-outline-secondary" title="Limpiar"><i class="bi bi-x-lg"></i></a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Habitación</th>
                        <th>Cliente / Empresa</th>
                        <th>Entrada</th>
                        <th>Salida</th>
                        <th class="text-end">Estimado</th>
                        <th class="text-end">Adelanto</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center text-nowrap" style="width: 130px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reservas as $indice => $res)
                        @php($infoEstado = $estados[$res->estado] ?? ['titulo' => $res->estado, 'color' => 'secondary'])
                        <tr>
                            <td>{{ $reservas->firstItem() + $indice }}</td>
                            <td class="fw-bold">{{ $res->habitacion?->numero }} <small class="text-secondary fw-normal">({{ $res->habitacion?->categoria?->nombre }})</small></td>
                            <td>{{ $res->cliente?->nombre }}</td>
                            <td>{{ $res->fecha_entrada?->format('d/m/Y') }} {{ substr($res->hora_entrada, 0, 5) }}</td>
                            <td>{{ $res->fecha_salida?->format('d/m/Y') }} {{ substr($res->hora_salida, 0, 5) }}</td>
                            <td class="text-end">S/ {{ number_format((float) $res->precio_estimado, 2) }}</td>
                            <td class="text-end text-success">S/ {{ number_format((float) $res->adelanto, 2) }}</td>
                            <td class="text-center">
                                <span class="badge text-bg-{{ $infoEstado['color'] }}">{{ $infoEstado['titulo'] }}</span>
                            </td>
                            <td class="text-center text-nowrap">
                                <div class="d-inline-flex align-items-center justify-content-start gap-1" style="width: 104px;">
                                    <a href="{{ route('admin.reservas.show', $res) }}" class="btn btn-info btn-sm text-white d-inline-flex align-items-center justify-content-center p-0" style="width: 32px; height: 32px;" title="Ver detalle">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.reservas.edit', $res) }}" class="btn btn-warning btn-sm d-inline-flex align-items-center justify-content-center p-0" style="width: 32px; height: 32px;" title="Editar reserva">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    @if ($res->estado !== \App\Models\Reserva::ESTADO_CHECKIN)
                                        <button type="button" class="btn btn-danger btn-sm btn-eliminar-item d-inline-flex align-items-center justify-content-center p-0" style="width: 32px; height: 32px;" data-bs-toggle="modal" data-bs-target="#modalEliminarReserva" data-action="{{ route('admin.reservas.destroy', $res) }}" data-nombre="Reserva #{{ $res->id }} ({{ $res->cliente?->nombre }})" title="Eliminar reserva">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-secondary">No hay reservas registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($reservas->hasPages())
            <div class="card-footer d-flex justify-content-end">{{ $reservas->links() }}</div>
        @endif
    </div>

    <div class="modal fade" id="modalEliminarReserva" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <form id="formEliminarReserva" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Confirmar Eliminación</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-0">¿Deseas eliminar la <strong id="nombreEliminarReserva"></strong>?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.btn-eliminar-item').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    document.getElementById('formEliminarReserva').action = this.dataset.action;
                    document.getElementById('nombreEliminarReserva').textContent = this.dataset.nombre;
                });
            });
        });
    </script>
@stop
