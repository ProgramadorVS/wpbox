<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttendanceException extends Model
{
    protected $table = 'attendance_exceptions';

    public const TIPOS = [
        'vacaciones' => 'Vacaciones',
        'incapacidad' => 'Incapacidad',
        'festivo' => 'Día Festivo',
        'permiso' => 'Permiso',
    ];

    public const TIPOS_EMPLEADO = [
        'vacaciones' => 'Vacaciones',
        'permiso' => 'Permiso',
        'incapacidad' => 'Incapacidad',
    ];

    public const ESTATUS = [
        'pendiente' => 'Pendiente',
        'autorizada' => 'Autorizada',
        'rechazada' => 'Rechazada',
    ];

    public const TURNOS = [
        1 => 'Solo Turno 1',
        2 => 'Solo Turno 2',
    ];

    protected $fillable = [
        'company_id',
        'user_id',
        'tipo',
        'turno',
        'fecha_inicio',
        'fecha_fin',
        'motivo',
        'estatus',
        'afecta_citas',
        'bloquea_vacunas',
        'comentario_owner',
        'autorizado_por',
        'autorizado_at',
        'created_by_user_id',
    ];

    protected $casts = [
        'company_id' => 'integer',
        'user_id' => 'integer',
        'turno' => 'integer',
        'afecta_citas' => 'boolean',
        'bloquea_vacunas' => 'boolean',
        'autorizado_por' => 'integer',
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'autorizado_at' => 'datetime',
    ];

    public function getTurnoLabelAttribute(): string
    {
        return $this->turno ? 'Solo Turno '.$this->turno : 'Todo el día';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function autorizadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'autorizado_por');
    }
}