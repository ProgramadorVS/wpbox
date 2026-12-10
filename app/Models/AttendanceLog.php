<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttendanceLog extends Model
{
    protected $table = 'attendance_logs';

    protected $fillable = [
        'company_id',
        'user_id',
        'fecha',
        'turno',
        'hora_entrada_prog',
        'hora_salida_prog',
        'entrada_at',
        'salida_at',
        'estatus_entrada',
        'estatus_salida',
        'minutos_retardo',
        'minutos_trabajados',
        'entrada_ip',
        'salida_ip',
        'entrada_user_agent',
        'salida_user_agent',
        'entrada_regularizada',
        'entrada_motivo_olvido',
        'entrada_capturada_at',
        'salida_regularizada',
        'salida_motivo_olvido',
        'salida_capturada_at',
        'registered_by_user_id',
        'notas',
    ];

    protected $casts = [
        'company_id' => 'integer',
        'user_id' => 'integer',
        'turno' => 'integer',
        'fecha' => 'date',
        'entrada_at' => 'datetime',
        'salida_at' => 'datetime',
        'entrada_capturada_at' => 'datetime',
        'salida_capturada_at' => 'datetime',
        'minutos_retardo' => 'integer',
        'minutos_trabajados' => 'integer',
        'entrada_regularizada' => 'boolean',
        'salida_regularizada' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function registeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registered_by_user_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }
}