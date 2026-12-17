<?php

namespace App\Services\Appointments;

use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Contacts\Models\Contact;
use Modules\Wpbox\Models\Campaign;
use Modules\Wpbox\Models\Message;
use Modules\Wpbox\Models\Template;

class ReminderSchedulerService
{
    /**
     * Programa únicamente el mensaje de recordatorio (tipo 2 / es_cita_confirma = 1)
     * para una cita agendada o reagendada por IA, sin depender de CompanyScope.
     *
     * @return array{scheduled: bool, scheduled_at: ?string, reason: ?string}
     */
    public function scheduleReminder(int $companyId, int $appointmentId): array
    {
        $appointment = Appointment::withoutGlobalScopes()
            ->with([
                'doctor' => fn ($q) => $q->withoutGlobalScopes()->select('id', 'name'),
            ])
            ->where('company_id', $companyId)
            ->where('borrado', 0)
            ->find($appointmentId);

        if (! $appointment || (int) $appointment->status_id === 3) {
            return [
                'scheduled' => false,
                'scheduled_at' => null,
                'reason' => 'Cita inexistente o cancelada.',
            ];
        }

        // Desactivar recordatorios previos pendientes si la cita fue reagendada
        Message::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('cita_id', $appointment->id)
            ->where('es_cita_confirma', 1)
            ->whereIn('status', [0, 7])
            ->update(['status' => 8]);

        $scheduledAt = $this->calculateScheduledAt($appointment);
        if (! $scheduledAt) {
            return [
                'scheduled' => false,
                'scheduled_at' => null,
                'reason' => 'La fecha de la cita ya pasó; no se programa recordatorio.',
            ];
        }

        $isVaccine = (int) $appointment->tipocita > 1;
        $campaignQuery = Campaign::withoutGlobalScopes()
            ->where('company_id', $companyId);

        if ($isVaccine) {
            $campaignQuery->where('cita_recuerda_vacuna', 1);
        } else {
            $campaignQuery->where('cita_recuerda', 1);
        }

        $campaign = $campaignQuery->first();
        if (! $campaign) {
            Log::warning('[GEMINI][REMINDER] No hay campaña de recordatorio configurada para la compañía.', [
                'company_id' => $companyId,
                'appointment_id' => $appointment->id,
                'tipocita' => $appointment->tipocita,
            ]);

            return [
                'scheduled' => false,
                'scheduled_at' => null,
                'reason' => 'No existe campaña de recordatorio configurada.',
            ];
        }

        $template = Template::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->find($campaign->template_id);

        if (! $template || empty($template->components)) {
            return [
                'scheduled' => false,
                'scheduled_at' => null,
                'reason' => 'Plantilla de recordatorio no encontrada.',
            ];
        }

        $contact = Contact::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->find($appointment->contact_id);

        if (! $contact) {
            return [
                'scheduled' => false,
                'scheduled_at' => null,
                'reason' => 'Contacto de la cita no encontrado.',
            ];
        }

        // Cargar valores de campos personalizados sin depender de CompanyScope
        $customFieldValues = DB::table('custom_contacts_fields_contacts')
            ->where('contact_id', $contact->id)
            ->pluck('value', 'custom_contacts_field_id')
            ->toArray();

        $normalizedComponentsJson = $this->normalizeComponentVariablesString((string) $template->components);
        $components = json_decode($normalizedComponentsJson, true) ?? [];
        $variablesValues = json_decode((string) $campaign->variables, true) ?? [];
        $variablesMatch = json_decode((string) $campaign->variables_match, true) ?? [];

        $content = '';
        $headerText = '';
        $headerImage = '';
        $headerDocument = '';
        $headerVideo = '';
        $headerAudio = '';
        $footer = '';
        $buttons = [];
        $apiComponents = [];

        foreach ($components as $component) {
            $type = $component['type'] ?? '';
            $format = $component['format'] ?? '';
            $lowKey = strtolower((string) $type);

            if ($type === 'HEADER' && $format === 'TEXT') {
                $headerText = (string) ($component['text'] ?? '');
                $component['parameters'] = [];
                if (isset($variablesMatch[$lowKey])) {
                    $this->setParameter(
                        $variablesMatch[$lowKey],
                        $variablesValues[$lowKey] ?? [],
                        $component,
                        $headerText,
                        $contact,
                        $customFieldValues,
                        'text',
                        $appointment
                    );
                    unset($component['text'], $component['format'], $component['example']);
                    $apiComponents[] = $component;
                }
            } elseif ($type === 'BODY') {
                $content = (string) ($component['text'] ?? '');
                $component['parameters'] = [];
                if (isset($variablesMatch[$lowKey])) {
                    $this->setParameter(
                        $variablesMatch[$lowKey],
                        $variablesValues[$lowKey] ?? [],
                        $component,
                        $content,
                        $contact,
                        $customFieldValues,
                        'text',
                        $appointment
                    );
                    unset($component['text'], $component['format'], $component['example']);
                    $apiComponents[] = $component;
                }
            } elseif ($type === 'HEADER' && in_array($format, ['DOCUMENT', 'IMAGE', 'VIDEO', 'AUDIO'], true)) {
                $mediaKey = strtolower($format);
                $component['parameters'] = [[
                    'type' => $mediaKey,
                    $mediaKey => ['link' => $campaign->media_link],
                ]];
                if ($format === 'DOCUMENT') {
                    $headerDocument = (string) $campaign->media_link;
                } elseif ($format === 'IMAGE') {
                    $headerImage = (string) $campaign->media_link;
                } elseif ($format === 'VIDEO') {
                    $headerVideo = (string) $campaign->media_link;
                } elseif ($format === 'AUDIO') {
                    $headerAudio = (string) $campaign->media_link;
                }
                unset($component['format'], $component['example']);
                $apiComponents[] = $component;
            } elseif ($type === 'FOOTER') {
                $footer = (string) ($component['text'] ?? '');
            } elseif ($type === 'BUTTONS') {
                $keyButton = 0;
                foreach (($component['buttons'] ?? []) as $keyButtonFromLoop => $valueButton) {
                    $btnType = $valueButton['type'] ?? '';
                    $btnUrl = (string) ($valueButton['url'] ?? '');

                    if (
                        isset($variablesMatch[$lowKey][$keyButton]) &&
                        (($btnType === 'URL' && stripos($btnUrl, '{{') !== false) || $btnType === 'COPY_CODE')
                    ) {
                        $buttonName = '';
                        $button = [
                            'type' => 'button',
                            'sub_type' => strtolower($btnType),
                            'index' => (string) $keyButtonFromLoop,
                            'parameters' => [],
                        ];
                        $paramType = $btnType === 'COPY_CODE' ? 'coupon_code' : 'text';
                        $this->setParameter(
                            $variablesMatch[$lowKey][$keyButton],
                            $variablesValues[$lowKey][$keyButton] ?? [],
                            $button,
                            $buttonName,
                            $contact,
                            $customFieldValues,
                            $paramType,
                            $appointment
                        );
                        $apiComponents[] = $button;
                        $buttons[] = $valueButton;
                        $keyButton++;
                    } else {
                        $buttons[] = $valueButton;
                    }
                }
            }
        }

        Message::insert([[
            'contact_id' => $contact->id,
            'company_id' => $companyId,
            'value' => $content,
            'header_image' => $headerImage,
            'header_video' => $headerVideo,
            'header_audio' => $headerAudio,
            'header_document' => $headerDocument,
            'footer_text' => $footer,
            'buttons' => json_encode($buttons),
            'header_text' => $headerText,
            'is_message_by_contact' => false,
            'is_campign_messages' => true,
            'status' => 0,
            'created_at' => now(),
            'scchuduled_at' => $scheduledAt,
            'components' => json_encode($apiComponents),
            'campaign_id' => $campaign->id,
            'cita_id' => $appointment->id,
            'es_cita_agenda' => 0,
            'es_cita_confirma' => 1,
            'es_cita_cancela' => 0,
            'es_cita_ok' => 0,
        ]]);

        $totalEnviados = Message::withoutGlobalScopes()
            ->where('campaign_id', $campaign->id)
            ->where('is_campign_messages', true)
            ->count();

        DB::table('wa_campaings')
            ->where('id', $campaign->id)
            ->update([
                'send_to' => $totalEnviados,
                'updated_at' => now(),
            ]);

        return [
            'scheduled' => true,
            'scheduled_at' => $scheduledAt->format('Y-m-d H:i:s'),
            'reason' => null,
        ];
    }

    private function calculateScheduledAt(Appointment $appointment): ?Carbon
    {
        $ahora = now();
        $fechaSoloCita = Carbon::parse((string) $appointment->fecha)->startOfDay();
        $fechaSoloHoy = $ahora->copy()->startOfDay();
        $diasDiferencia = $fechaSoloHoy->diffInDays($fechaSoloCita, false);

        if ($diasDiferencia < 0) {
            return null;
        }

        if ($diasDiferencia === 0) {
            if ((int) $appointment->tipocita > 1) {
                return $ahora->copy()->addMinutes(15);
            }

            $fechaHoraCita = Carbon::parse($appointment->fecha.' '.substr((string) $appointment->hora, 0, 5));
            $horasHastaCita = $ahora->diffInHours($fechaHoraCita, false);

            if ($horasHastaCita >= 2) {
                return $fechaHoraCita->copy()->subHours(2);
            }
            if ($horasHastaCita >= 1) {
                return $fechaHoraCita->copy()->subHour();
            }

            return $ahora->copy()->addMinutes(15);
        }

        if ($diasDiferencia === 1) {
            return $fechaSoloCita->copy()->setTime(9, 0, 0);
        }

        return $fechaSoloCita->copy()->subDay()->setTime(15, 0, 0);
    }

    private function normalizeComponentVariablesString(string $componentsJson): string
    {
        $components = json_decode($componentsJson, true);
        if (! is_array($components)) {
            return $componentsJson;
        }

        foreach ($components as &$component) {
            if (isset($component['text'])) {
                if (preg_match('/{{\s*\d+\s*}}/', $component['text'])) {
                    continue;
                }
                preg_match_all('/{{\s*([\w]+)\s*}}/', $component['text'], $matches);
                if (! empty($matches[1])) {
                    $replaceMap = [];
                    foreach ($matches[1] as $idx => $name) {
                        $replaceMap['{{'.$name.'}}'] = '{{'.($idx + 1).'}}';
                    }
                    $component['text'] = str_replace(array_keys($replaceMap), array_values($replaceMap), $component['text']);
                }
            }
        }
        unset($component);

        return json_encode($components, JSON_UNESCAPED_UNICODE);
    }

    /**
     * @param  array<string, mixed>  $variables
     * @param  array<string, mixed>  $values
     * @param  array<string, mixed>  $component
     * @param  array<int|string, string>  $customFieldValues
     */
    private function setParameter(
        array $variables,
        array $values,
        array &$component,
        string &$content,
        Contact $contact,
        array $customFieldValues,
        string $type = 'text',
        ?Appointment $appointment = null
    ): void {
        foreach ($variables as $keyVM => $vm) {
            $data = ['type' => $type];
            $resolved = '';

            if ($vm == '-2') {
                $resolved = (string) ($values[$keyVM] ?? '');
            } elseif ($vm == '-4') {
                Carbon::setLocale('es');
                $resolved = $appointment
                    ? Carbon::parse((string) $appointment->fecha)->translatedFormat('l j \d\e F \d\e\l Y')
                    : '';
            } elseif ($vm == '-5') {
                $resolved = $appointment ? (string) $appointment->hora : '';
            } elseif ($vm == '-6') {
                $resolved = (string) ($appointment?->doctor?->name ?? '');
            } elseif ($vm == '-7') {
                $resolved = $appointment ? (string) ($appointment->citacodigo ?? '') : '';
            } elseif ($vm == '-1') {
                $resolved = (string) ($contact->expediente ?? '');
            } elseif ($vm == '0') {
                $resolved = (string) ($contact->name ?? '');
            } elseif ($vm == '1') {
                $resolved = (string) ($contact->phone ?? '');
            } else {
                $resolved = (string) ($customFieldValues[$vm] ?? '');
            }

            $data[$type] = $resolved;
            $component['parameters'][] = $data;
            $content = str_replace('{{'.$keyVM.'}}', $resolved, $content);
        }
    }
}