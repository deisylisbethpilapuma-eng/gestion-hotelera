@extends('adminlte::page')

@section('title', $comprobante->numeroCompleto())

@section('css')
    <style>
        .ticket-wrapper {
            max-width: 380px;
            margin: 0 auto;
            background: #ffffff;
            color: #111111;
            font-family: Georgia, 'Times New Roman', Times, serif;
            font-size: 13px;
            line-height: 1.38;
        }
        .ticket-wrapper hr {
            border-top: 1px solid #999999;
            opacity: 1;
            margin: 8px 0;
        }
        .ticket-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12.5px;
        }
        .ticket-table th,
        .ticket-table td {
            padding: 2px 3px;
            vertical-align: top;
        }
        .ticket-totals-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        .ticket-totals-table td {
            padding: 2px 0;
        }
        @media print {
            @page {
                size: 80mm auto;
                margin: 4mm;
            }
            .no-print,
            .app-header,
            .app-sidebar,
            .app-footer {
                display: none !important;
            }
            body,
            .app-wrapper,
            .app-main,
            .app-content {
                background: #ffffff !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .ticket-card {
                box-shadow: none !important;
                border: none !important;
            }
            .ticket-wrapper {
                max-width: 100% !important;
                width: 100% !important;
                padding: 0 !important;
            }
        }
    </style>
@stop

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 no-print">
        <div>
            <h1 class="h4 mb-0 fw-bold">Comprobante {{ $comprobante->numeroCompleto() }}</h1>
            <small class="text-secondary">Boletas &amp; Notas de Venta / Formato Ticket</small>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            @if ($comprobante->estado !== 'ANULADO')
                <form action="{{ route('admin.comprobantes.estado', $comprobante) }}" method="POST" class="d-inline">
                    @csrf
                    <input type="hidden" name="estado" value="ANULADO">
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-x-circle me-1"></i> Anular
                    </button>
                </form>
            @else
                <form action="{{ route('admin.comprobantes.estado', $comprobante) }}" method="POST" class="d-inline">
                    @csrf
                    <input type="hidden" name="estado" value="EMITIDO">
                    <button type="submit" class="btn btn-success btn-sm">
                        <i class="bi bi-check-circle me-1"></i> Reactivar Emitido
                    </button>
                </form>
            @endif
            <button type="button" class="btn btn-primary btn-sm" onclick="window.print()">
                <i class="bi bi-printer me-1"></i> Imprimir Ticket
            </button>
            <a href="{{ route('admin.comprobantes.edit', $comprobante) }}" class="btn btn-warning btn-sm">
                <i class="bi bi-pencil-square me-1"></i> Editar
            </a>
            <a href="{{ route('admin.comprobantes.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Volver
            </a>
        </div>
    </div>
@stop

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show no-print" role="alert">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    @php
        $tipoInfo = $tipos[$comprobante->tipo_comprobante] ?? ['nombre' => $comprobante->tipo_comprobante];
        $simbolo = $comprobante->simboloMoneda();
        $horaEmision = $comprobante->created_at ? $comprobante->created_at->format('H:i:s') : date('H:i:s');
        $pagosRecepcion = $comprobante->recepcion?->pagos;
    @endphp

    <div class="d-flex justify-content-center py-2">
        <div class="card shadow-sm border ticket-card" style="width: 100%; max-width: 410px; background: #ffffff;">
            <div class="card-body p-4 ticket-wrapper">
                {{-- Encabezado centrado estilo ticket --}}
                <div class="text-center mb-2">
                    <div class="mb-2">
                        <span class="d-inline-flex align-items-center justify-content-center border border-2 border-dark rounded-pill px-3 py-1 fw-bold" style="font-family: Arial, sans-serif; font-size: 14px; letter-spacing: 1px;">
                            HOTEL OS
                        </span>
                    </div>

                    <div class="fw-bold text-uppercase" style="font-size: 17px; letter-spacing: 0.3px;">
                        HOTEL PRINCIPAL
                    </div>
                    <div style="font-size: 11px;">
                        Sede Principal &mdash; Huamanga<br>
                        Ayacucho - Perú
                    </div>

                    <div class="fw-bold mt-1" style="font-size: 15px;">
                        RUC: 20000000001
                    </div>
                    <div class="fw-bold text-uppercase" style="font-size: 15px;">
                        {{ $tipoInfo['nombre'] }}
                    </div>
                    <div class="fw-bold" style="font-size: 15px;">
                        {{ $comprobante->numeroCompleto() }}
                    </div>

                    @if ($comprobante->estado === 'ANULADO')
                        <div class="mt-1">
                            <span class="badge text-bg-danger">COMPROBANTE ANULADO</span>
                        </div>
                    @endif
                </div>

                {{-- Datos del Adquiriente y Emisión --}}
                <div class="mt-2" style="font-size: 12.5px;">
                    <div class="fw-bold">Adquiriente</div>
                    <div>{{ $comprobante->cliente?->tipo_documento ?? 'DNI' }}. {{ $comprobante->cliente?->numero_documento ?? '00000000' }}</div>
                    <div class="text-uppercase">{{ $comprobante->cliente?->nombre ?? 'CLIENTES VARIOS' }}</div>
                    @if ($comprobante->cliente?->direccion && $comprobante->cliente->direccion !== '-')
                        <div class="text-uppercase">{{ $comprobante->cliente->direccion }}</div>
                    @endif

                    <div class="mt-1">
                        <strong>Fecha de Emisión:</strong>{{ $comprobante->fecha_emision?->format('d/m/Y') }}
                        <strong>Hora:</strong> {{ $horaEmision }}
                    </div>
                    <div class="fw-bold">Moneda: {{ $comprobante->moneda }}</div>
                    <div>Forma de Pago: CONTADO</div>
                    <div>Vendedor: {{ mb_strtoupper($comprobante->usuario?->name ?? 'ADMIN', 'UTF-8') }}</div>
                </div>

                <hr>

                {{-- Tabla de Ítems --}}
                <table class="ticket-table">
                    <thead>
                        <tr class="fw-bold">
                            <th style="width: 52px;">[Cant]</th>
                            <th>Descripción</th>
                            <th class="text-end" style="width: 58px;">P/U</th>
                            <th class="text-end" style="width: 68px;">Importe</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($comprobante->detalles as $det)
                            @php
                                $cantFmt = (float) $det->cantidad == (int) $det->cantidad
                                    ? (int) $det->cantidad
                                    : number_format((float) $det->cantidad, 2);
                            @endphp
                            <tr>
                                <td>[ {{ $cantFmt }} ]</td>
                                <td class="text-uppercase">{{ $det->descripcion }}</td>
                                <td class="text-end">{{ number_format((float) $det->precio_unitario, 2) }}</td>
                                <td class="text-end">{{ number_format((float) $det->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- Totales --}}
                <div class="mt-2">
                    <table class="ticket-totals-table fw-bold">
                        <tr>
                            <td class="text-end" style="padding-right: 18px;">Op. Gravada:</td>
                            <td class="text-end" style="width: 95px;">{{ $simbolo }} {{ number_format((float) $comprobante->op_gravadas, 2) }}</td>
                        </tr>
                        <tr>
                            <td class="text-end" style="padding-right: 18px;">IGV (18%):</td>
                            <td class="text-end">{{ $simbolo }} {{ number_format((float) $comprobante->igv, 2) }}</td>
                        </tr>
                        <tr>
                            <td class="text-end" style="padding-right: 18px;">Importe Total:</td>
                            <td class="text-end">{{ $simbolo }} {{ number_format((float) $comprobante->total, 2) }}</td>
                        </tr>
                    </table>
                </div>

                {{-- Son en letras --}}
                <div class="fw-bold mt-2" style="font-size: 13px;">
                    Son: {{ $comprobante->montoEnLetras() }}
                </div>

                <hr>

                {{-- Métodos de pago --}}
                <div class="text-end mt-2" style="font-size: 12.5px;">
                    <div class="fw-bold text-uppercase">METODOS DE PAGO</div>
                    @if ($pagosRecepcion && $pagosRecepcion->isNotEmpty())
                        @foreach ($pagosRecepcion as $pago)
                            <div>{{ $pago->metodo_pago }}: {{ $simbolo }} {{ number_format((float) $pago->monto, 2) }}</div>
                        @endforeach
                    @else
                        <div>{{ $comprobante->metodo_pago }}: {{ $simbolo }} {{ number_format((float) $comprobante->total, 2) }}</div>
                    @endif
                </div>

                @if ($comprobante->observacion)
                    <div class="mt-2 small text-center">
                        Obs: {{ $comprobante->observacion }}
                    </div>
                @endif

                <div class="text-center mt-4 mb-1" style="font-size: 12px;">
                    Gracias por su preferencia.
                </div>
            </div>
        </div>
    </div>
@stop

@section('js')
    <div id="printFlagComprobante" data-auto-imprimir="{{ $autoImprimir ? '1' : '0' }}"></div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (document.getElementById('printFlagComprobante')?.dataset.autoImprimir === '1') {
                window.print();
            }
        });
    </script>
@stop
