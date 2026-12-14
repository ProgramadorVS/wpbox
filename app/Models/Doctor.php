<?php

namespace App\Models;

use App\Scopes\CompanyScope;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    public const DURACIONES_PERMITIDAS = [10, 15, 20, 30, 45, 60];

    protected $table = 'doctores';

    protected $guarded = [];

    protected $casts = [
        'activo' => 'boolean',
        'duracion_cita' => 'integer',
        'maneja_vacunas' => 'boolean',
        'dias_vacunas' => 'array',
        'user_id' => 'integer',
        'usa_horario_doctor' => 'boolean',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new CompanyScope);

        static::creating(function ($model) {
            $company_id = session('company_id', null);
            if ($company_id && empty($model->company_id)) {
                $model->company_id = $company_id;
            }
            if (! isset($model->activo)) {
                $model->activo = 1;
            }
            if (empty($model->duracion_cita)) {
                $model->duracion_cita = 20;
            }
            if (! isset($model->maneja_vacunas)) {
                $model->maneja_vacunas = 1;
            }
            if (! isset($model->usa_horario_doctor)) {
                $model->usa_horario_doctor = 1;
            }
        });
    }

    public function getDuracionMinutos(): int
    {
        $min = (int) ($this->duracion_cita ?? 20);

        return in_array($min, self::DURACIONES_PERMITIDAS, true) ? $min : 20;
    }

    /**
     * Días de la semana (0=Dom..6=Sab) en los que aplica vacunas.
     * Si dias_vacunas aún es NULL (doctores previos), toma los días con horario activo o todos los días.
     */
    public function getDiasVacunas(): array
    {
        if (! $this->maneja_vacunas) {
            return [];
        }

        if (is_array($this->dias_vacunas)) {
            return array_values(array_unique(array_map('intval', $this->dias_vacunas)));
        }

        $horarios = $this->relationLoaded('horarios')
            ? $this->horarios
            : $this->horarios()->where('activo', 1)->get();

        if ($horarios->isNotEmpty()) {
            return $horarios
                ->where('activo', true)
                ->pluck('dia_semana')
                ->map(fn ($d) => (int) $d)
                ->unique()
                ->values()
                ->all();
        }

        return [0, 1, 2, 3, 4, 5, 6];
    }

    public function aceptaVacunasEnFecha(string $fecha): bool
    {
        if (! $this->maneja_vacunas) {
            return false;
        }

        $diaSemana = Carbon::parse($fecha)->dayOfWeek;

        return in_array($diaSemana, $this->getDiasVacunas(), true);
    }

    public function scopeActivos($query)
    {
        return $query->where('activo', 1);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'doctor_id');
    }

    public function servicios()
    {
        return $this->hasMany(DoctorServicio::class, 'doctor_id');
    }

    public function diasSinCita()
    {
        return $this->hasMany(DiaSinCita::class, 'doctor_id');
    }

    public function horarios()
    {
        return $this->hasMany(DoctorHorario::class, 'doctor_id')
            ->orderBy('dia_semana')
            ->orderBy('turno')
            ->orderBy('hora_inicio');
    }

    /**
     * Valida si el rango [horaIni, horaFin] cae dentro de un turno activo del doctor para la fecha dada.
     * Si el doctor todavía no tiene horarios configurados, permite agendar para no bloquear la operación.
     */
    public function validarHorarioCita(string $fecha, string $horaIni, string $horaFin): array
    {
        $todosHorarios = $this->horarios()->get();
        if ($todosHorarios->isEmpty()) {
            return ['ok' => true, 'mensaje' => null];
        }

        $diaSemana = Carbon::parse($fecha)->dayOfWeek;
        $turnosDia = $todosHorarios->where('dia_semana', $diaSemana)->where('activo', true);

        if ($turnosDia->isEmpty()) {
            $nombreDia = DoctorHorario::DIAS_SEMANA[$diaSemana] ?? 'ese día';

            return [
                'ok' => false,
                'mensaje' => "Este responsable no tiene horario de atención configurado para {$nombreDia}.",
            ];
        }

        $ini = Carbon::createFromFormat('H:i', substr(trim($horaIni), 0, 5));
        $fin = Carbon::createFromFormat('H:i', substr(trim($horaFin), 0, 5));

        $rangosTexto = [];
        foreach ($turnosDia as $turno) {
            $tIni = Carbon::createFromFormat('H:i', substr((string) $turno->hora_inicio, 0, 5));
            $tFin = Carbon::createFromFormat('H:i', substr((string) $turno->hora_fin, 0, 5));
            $rangosTexto[] = $tIni->format('H:i').' - '.$tFin->format('H:i');

            if ($ini->gte($tIni) && $fin->lte($tFin)) {
                return ['ok' => true, 'mensaje' => null];
            }
        }

        return [
            'ok' => false,
            'mensaje' => 'Horario fuera de turno. Horarios disponibles ese día: '.implode(', ', $rangosTexto).'.',
        ];
    }
}