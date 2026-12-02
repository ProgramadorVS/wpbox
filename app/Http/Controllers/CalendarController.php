<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CalendarController extends Controller
{
    private $provider = Appointment::class;
    private $webroute_path = 'calendario.';
    private $view_path = 'calendario.';
    private $parameter_name = 'calendar';
    private $title = 'Calendario';
    private $titlePlural = 'Calendarios';

    private function authChecker()
    {
        $this->ownerAndStaffOnly();
    }

    public function index(Request $request)
    {
        $this->authChecker();$company = auth()->user()->company ?? null;

        $companyLabels = [
            'label_contact_name_full' => $company?->getConfig('label_contact_name_full', 'NOMBRE DEL PACIENTE'),
            'label_contact_name_singular' => $company?->getConfig('label_contact_name_singular', 'PACIENTE'),
            'label_contact_name_plural' => $company?->getConfig('label_contact_name_plural', 'PACIENTES'),
            'label_responsable_name_full' => $company?->getConfig('label_responsable_name_full', 'NOMBRE DEL DOCTOR'),
            'label_responsable_name_singular' => $company?->getConfig('label_responsable_name_singular', 'DOCTOR'),
            'label_responsable_name_plural' => $company?->getConfig('label_responsable_name_plural', 'DOCTORES'),
        ];

        return view($this->view_path . 'index', [
            'setup' => [
                'title'          => $this->titlePlural,
                'iscontent'      => true,
                'action_link'    => route('appointments.index'),
                'action_name'    => __('Listado de Citas') . ' →',
                'item_names'     => $this->titlePlural,
                'webroute_path'  => $this->webroute_path,
                'fields'         => [],
                'custom_table'   => false,
            ],
            'doctors' => Doctor::activos()->orderBy('name')->get(),
            'companyLabels' => $companyLabels,
        ]);
    }

    public function getAppointments(Request $request)
    {
        $start = substr((string)$request->input('start'), 0, 10);
        $end = substr((string)$request->input('end'), 0, 10);
        $doctorId =$request->input('doctor_id');

        $query = Appointment::with('contact', 'doctor')
            ->whereBetween('fecha', [$start,$end]);

        if ($doctorId) {
            $query->where('doctor_id',$doctorId);
        }

        $appointments =$query->get();

        $events = [];

        foreach ($appointments as$appointment) {
            $tipocita = (int) ($appointment->tipocita ?? 1);
            $isVacuna =$tipocita > 1;
            $color = $this->getStatusColor($appointment->status_id, $appointment->contact?->expediente,$tipocita);

            $scheduledAt = \Modules\Wpbox\Models\Message::where('cita_id',$appointment->id)
                ->where('es_cita_confirma', 1)
                ->value('scchuduled_at');
            if ($scheduledAt === null) {$scheduledAt = '';
            }

            switch ($tipocita) {
                case 1:
                    $tipocitaText = 'NORMAL';
                    break;
                case 2:
                    $tipocitaText = 'VACUNA ALERGOIDE';
                    break;
                case 3:
                    $tipocitaText = 'VACUNA ACUOSA';
                    break;
                case 4:
                    $tipocitaText = 'ORAL';
                    break;
                default:
                    $tipocitaText = 'DESCONOCIDO';
                    break;
            }

            $createdAtFormatted =$appointment->created_at
                ? Carbon::parse($appointment->created_at)->format('d/m/Y h:i A')
                : 'No disponible';

            $doctorName =$appointment->doctor?->name ?? 'Sin asignar';
            $doctorSiglas = trim((string) ($appointment->doctor?->siglas ?? ''));
            if ($doctorSiglas === '' && $appointment->doctor) {$parts = preg_split('/\s+/', trim((string) $appointment->doctor->name));$doctorSiglas = strtoupper(substr($parts[0] ?? 'D', 0, 1) . substr($parts[1] ?? '', 0, 1));
            }

            $contactName =$appointment->contact?->name ?? 'Sin paciente';
            $contactPhone =$appointment->contact?->phone ?? '0000000000';

            $eventData = [
                'id' => $appointment->id,
                'title' => $contactName . ($appointment->note ? ' - ' . $appointment->note : ''),
                'allDay' => $isVacuna,
                'start' => $isVacuna
                    ? $appointment->fecha
                    : ($appointment->fecha . 'T' .$appointment->hora),
                'color' => $color,
                'extendedProps' => [
                    'contact_name' => $contactName,
                    'contact_phone' => $contactPhone,
                    'note' => $appointment->note,
                    'asiste' => $appointment->asiste,
                    'status_id' => $appointment->status_id,
                    'whatscita_agenda' => $appointment->whatscita_agenda,
                    'whatscita_confirma' => $appointment->whatscita_confirma,
                    'whatscita_cancela' => $appointment->whatscita_cancela,
                    'whatscita_ok' => $appointment->whatscita_ok,
                    'scheduledAt' => $scheduledAt,
                    'doctor_name' => $doctorName,
                    'doctor_siglas' => $doctorSiglas,
                    'tipocitaText' => $tipocitaText,
                    'tipocita' => $tipocita,
                    'origen_registro' => (int) ($appointment->origen_registro ?? 0),
                    'created_at_formatted' => $createdAtFormatted,
                ],
            ];

            if (! $isVacuna) {$eventData['end'] = $appointment->fecha . 'T' .$appointment->horafin;
            }

            $events[] =$eventData;
        }

        return response()->json($events);
    }

    public function toggleAsiste(Request $request)
    {
        $id =$request->input('id');

        if (! $id) {
            return response()->json(['error' => 'ID de cita no proporcionado'], 422);
        }

        $appointment = Appointment::find($id);
        if (! $appointment) {
            return response()->json(['error' => 'Cita no encontrada'], 404);
        }

        $appointment->asiste =$appointment->asiste ? 0 : 1;
        $appointment->save();

        return response()->json(['id' => $appointment->id, 'asiste' => (int)$appointment->asiste]);
    }

    private function getStatusColor($statusId, $expediente = null,$tipocita = 1)
    {
        if ($tipocita != 1) {
            switch ($tipocita) {
                case 2: return '#8166b3ff';
                case 3: return '#fb00cd70';
                case 4: return '#4cbbb6b8';
                default: return '#fcfc04ff';
            }
        }

        if ($statusId == 1 &&$expediente === 'PRIMERA VEZ') {
            return '#f4c93cff';
        }

        switch ($statusId) {
            case 1: return '#196cf3d9';
            case 2: return '#10B981';
            case 3: return '#EF4444';
            default: return '#fcfc04ff';
        }
    }

    public function events(Request $request)
    {
        $start = Carbon::parse($request->query('start'));
        $end = Carbon::parse($request->query('end'));

        $appointments = Appointment::with('contact')
            ->whereBetween('fecha', [$start->toDateString(),$end->toDateString()])
            ->get();

        $events = $appointments->map(function ($appointment) {
            $color = match ($appointment->status_id) {
                1 => 'blue',
                2 => 'green',
                3 => 'red',
                default => 'gray',
            };

            $startDateTime = Carbon::parse($appointment->fecha . ' ' . $appointment->hora);$endDateTime = Carbon::parse($appointment->fecha . ' ' .$appointment->horafin);

            if ($endDateTime->lessThan($startDateTime)) {
                return null;
            }

            return [
                'id' => $appointment->id,
                'title' => mb_convert_encoding($appointment->contact->name, 'UTF-8') . ' (' .$appointment->contact->phone . ')' . ($appointment->note ? ' - ' . $appointment->note : ''),
                'start' => $startDateTime->toIso8601String(),
                'end' => $endDateTime->toIso8601String(),
                'backgroundColor' => $color,
                'borderColor' => $color,
            ];
        })->filter()->toArray();

        return response()->json($events);
    }
}