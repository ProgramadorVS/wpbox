<?php

namespace App\Models;

use App\Services\DoctorBlockService;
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
     * (incluye bloqueos en dias_sin_citas, festivos globales y excepciones autorizadas del doctor).
     */
    public static function esDiaCompletoSinCita(int $doctorId, string $fecha, ?int $companyId = null): ?self
    {
        return app(DoctorBlockService::class)->getFullDayBlockAsModel($doctorId, $fecha, $companyId, false);
    }

    /**
     * Verifica si las vacunas están bloqueadas en una fecha para un doctor específico
     * (incluye dias_sin_citas, festivos globales y excepciones autorizadas con bloquea_vacunas = 1).
     */
    public static function esVacunaBloqueada(int $doctorId, string $fecha, ?int $companyId = null): ?self
    {
        return app(DoctorBlockService::class)->getFullDayBlockAsModel($doctorId, $fecha, $companyId, true);
    }

    /**
     * Verifica si un bloque de hora cae dentro de un bloqueo (total o parcial) del doctor,
     * respetando la duración configurada de su consulta, festivos globales y permisos por turno.
     */
    public static function estaHoraBloqueada(
        int $doctorId,
        string $fecha,
        string $horaSlot,
        ?int $companyId = null,
        ?int $duracionMinutos = null
    ): ?self {
        return app(DoctorBlockService::class)->getSlotBlockAsModel($doctorId, $fecha, $horaSlot, $companyId, $duracionMinutos);
    }
}