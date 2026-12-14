<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorHorario extends Model
{
    protected $table = 'doctor_horarios';

    protected $fillable = [
        'doctor_id',
        'dia_semana',
        'turno',
        'hora_inicio',
        'hora_fin',
        'activo',
    ];

    protected $casts = [
        'doctor_id' => 'integer',
        'dia_semana' => 'integer',
        'turno' => 'integer',
        'activo' => 'boolean',
    ];

    public const DIAS_SEMANA = [
        1 => 'Lunes',
        2 => 'Martes',
        3 => 'Miércoles',
        4 => 'Jueves',
        5 => 'Viernes',
        6 => 'Sábado',
        0 => 'Domingo',
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }
}