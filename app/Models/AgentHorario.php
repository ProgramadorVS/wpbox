<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AgentHorario extends Model
{
    protected $table = 'agent_horarios';

    protected $fillable = [
        'company_id',
        'user_id',
        'dia_semana',
        'turno',
        'hora_inicio',
        'hora_fin',
        'activo',
    ];

    protected $casts = [
        'company_id' => 'integer',
        'user_id' => 'integer',
        'dia_semana' => 'integer',
        'turno' => 'integer',
        'activo' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }
}