<?php

namespace App\Services;

use App\Models\Recepcion;
use App\Models\Reserva;
use Carbon\Carbon;

class DisponibilidadService
{
    /**
     * Verifica si una habitación está libre en el rango [inicio, fin).
     * Retorna null si está disponible, o un mensaje descriptivo si existe cruce.
     */
    public function verificarCruce(
        int $habitacionId,
        Carbon $inicio,
        Carbon $fin,
        ?int $ignorarReservaId = null,
        ?int $ignorarRecepcionId = null
    ): ?string {
        if ($fin->lessThanOrEqualTo($inicio)) {
            return 'La fecha y hora de salida debe ser posterior a la fecha y hora de entrada.';
        }

        // 1. Verificar contra reservas activas (Pendiente / Confirmada)
        $reservaCruce = Reserva::with('cliente')
            ->where('habitacion_id', $habitacionId)
            ->whereIn('estado', [Reserva::ESTADO_PENDIENTE, Reserva::ESTADO_CONFIRMADA])
            ->when($ignorarReservaId !== null, fn ($q) => $q->where('id', '!=', $ignorarReservaId))
            ->where('inicio_programado', '<', $fin->format('Y-m-d H:i:s'))
            ->where('fin_programado', '>', $inicio->format('Y-m-d H:i:s'))
            ->first();

        if ($reservaCruce) {
            $cliente = $reservaCruce->cliente?->nombre ?? 'otro huésped';

            return sprintf(
                'Cruce detectado: la habitación ya tiene una reserva de %s del %s al %s.',
                $cliente,
                $reservaCruce->inicio_programado->format('d/m/Y H:i'),
                $reservaCruce->fin_programado->format('d/m/Y H:i')
            );
        }

        // 2. Verificar contra hospedajes activos en Recepción
        $recepcionesActivas = Recepcion::with('cliente')
            ->where('habitacion_id', $habitacionId)
            ->where('estado', Recepcion::ESTADO_HOSPEDADO)
            ->when($ignorarRecepcionId !== null, fn ($q) => $q->where('id', '!=', $ignorarRecepcionId))
            ->get();

        foreach ($recepcionesActivas as $rec) {
            $recInicio = Carbon::parse($rec->fecha_entrada->format('Y-m-d') . ' ' . $rec->hora_entrada);
            $recFin = Carbon::parse($rec->fecha_salida->format('Y-m-d') . ' ' . $rec->hora_salida);

            if ($recInicio->lt($fin) && $recFin->gt($inicio)) {
                $cliente = $rec->cliente?->nombre ?? 'un huésped';

                return sprintf(
                    'Cruce detectado: la habitación está ocupada actualmente por %s del %s al %s.',
                    $cliente,
                    $recInicio->format('d/m/Y H:i'),
                    $recFin->format('d/m/Y H:i')
                );
            }
        }

        return null;
    }
}
