<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class DiaSinCita extends Model
{
    protected $table = 'dias_sin_citas';

    protected $fillable = [
        'company_id',
        'doctor_id',
        'fecha',
        'todo_el_dia',
        'hora_inicio',
        'hora_fin',
        'bloquea_vacunas',
        'motivo',
        'created_by',
    ];

    protected $casts = [
        'todo_el_dia' => 'boolean',
        'bloquea_vacunas' => 'boolean',
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    /**
     * Verifica si todo el día está bloqueado para consultas de un doctor específico
     */
    public static function esDiaCompletoSinCita(int $doctorId, string $fecha, ?int $companyId = null): ?self
    {
        $query = self::where('doctor_id', $doctorId)
            ->whereDate('fecha', $fecha)
            ->where('todo_el_dia', 1);

        if ($companyId) {
            $query->where('company_id', $companyId);
        }

        return $query->first();
    }

    /**
     * Verifica si un bloque de hora cae dentro de un bloqueo (total o parcial) del doctor,
     * respetando la duración configurada de su consulta.
     */
    public static function estaHoraBloqueada(
        int $doctorId,
        string $fecha,
        string $horaSlot,
        ?int $companyId = null,
        ?int $duracionMinutos = null
    ): ?self {
        $query = self::where('doctor_id', $doctorId)
            ->whereDate('fecha', $fecha);

        if ($companyId) {
            $query->where('company_id', $companyId);
        }

        $bloqueos = $query->get();
        if ($bloqueos->isEmpty()) {
            return null;
        }

        if ($duracionMinutos === null) {
            $duracionDb = Doctor::withoutGlobalScopes()->where('id', $doctorId)->value('duracion_cita');
            $duracionMinutos = $duracionDb ? (int) $duracionDb : 20;
        }

        $duracionMinutos = max(5, $duracionMinutos);

        $slotInicio = Carbon::createFromFormat('H:i', substr(trim($horaSlot), 0, 5));
        $slotFin = $slotInicio->copy()->addMinutes($duracionMinutos);

        foreach ($bloqueos as $bloqueo) {
            if ($bloqueo->todo_el_dia) {
                return $bloqueo;
            }

            if ($bloqueo->hora_inicio && $bloqueo->hora_fin) {
                $bIni = Carbon::createFromFormat('H:i', substr($bloqueo->hora_inicio, 0, 5));
                $bFin = Carbon::createFromFormat('H:i', substr($bloqueo->hora_fin, 0, 5));

                if ($slotInicio->lt($bFin) && $slotFin->gt($bIni)) {
                    return $bloqueo;
                }
            }
        }

        return null;
    }
}