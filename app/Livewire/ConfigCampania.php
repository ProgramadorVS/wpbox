<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Modules\Wpbox\Models\Campaign;
use Modules\Wpbox\Models\Template;

class ConfigCampania extends Component
{
    // Pestaña activa: 'asignacion' | 'mensajes'
    public $activeTab = 'asignacion';
    public $search = '';

    // Propiedades públicas para asignación de Mensajes de Cita
    public $selectedAgendaCampaign = null;
    public $selectedRecordatorioCampaign = null;
    public $selectedAgendaVacunaCampaign = null;
    public $selectedRecordatorioVacunaCampaign = null;
    public $selectedCancelacionCampaign = null;
    public $selectedConfirmaCampaign = null;
    public $selectedCancelacionVacunaCampaign = null;

    // Valores originales cargados en mount
    public $originalAgendaCampaign = null;
    public $originalRecordatorioCampaign = null;
    public $originalAgendaVacunaCampaign = null;
    public $originalRecordatorioVacunaCampaign = null;
    public $originalCancelacionCampaign = null;
    public $originalConfirmaCampaign = null;
    public $originalCancelacionVacunaCampaign = null;

    // Estado de errores al guardar asignaciones
    public $previousValues = [];
    public $errorFields = [];

    // Modal de edición de nombre de Mensaje de Cita
    public $showEditModal = false;
    public $editingId = null;
    public $editingName = '';
    public $editingTemplateLabel = '';
    public $editingTemplateCategory = [];
    public $editingBodyPreview = '';

    protected function getEventDefinitions(): array
    {
        return [
            'cita_agenda' => [
                'property' => 'selectedAgendaCampaign',
                'label' => 'Cita Agenda',
                'desc' => 'Se envía al agendar una consulta normal.',
                'group' => 'normal',
                'icon' => 'bi-calendar-plus',
            ],
            'cita_recuerda' => [
                'property' => 'selectedRecordatorioCampaign',
                'label' => 'Cita Recordatorio',
                'desc' => 'Recordatorio automático previo a la consulta.',
                'group' => 'normal',
                'icon' => 'bi-bell',
            ],
            'cita_cancela' => [
                'property' => 'selectedCancelacionCampaign',
                'label' => 'Cita Cancelación',
                'desc' => 'Aviso automático al cancelar una consulta.',
                'group' => 'normal',
                'icon' => 'bi-calendar-x',
            ],
            'cita_ok' => [
                'property' => 'selectedConfirmaCampaign',
                'label' => 'Cita Confirmación',
                'desc' => 'Mensaje enviado al confirmar la asistencia.',
                'group' => 'normal',
                'icon' => 'bi-check2-circle',
            ],
            'cita_agenda_vacuna' => [
                'property' => 'selectedAgendaVacunaCampaign',
                'label' => 'Cita Vacuna Agenda',
                'desc' => 'Se envía al agendar aplicación de vacuna.',
                'group' => 'vacuna',
                'icon' => 'bi-shield-plus',
            ],
            'cita_recuerda_vacuna' => [
                'property' => 'selectedRecordatorioVacunaCampaign',
                'label' => 'Cita Vacuna Recordatorio',
                'desc' => 'Recordatorio automático previo a la vacuna.',
                'group' => 'vacuna',
                'icon' => 'bi-alarm',
            ],
            'cita_cancela_vacuna' => [
                'property' => 'selectedCancelacionVacunaCampaign',
                'label' => 'Cita Vacuna Cancelación',
                'desc' => 'Aviso automático al cancelar una cita de vacuna.',
                'group' => 'vacuna',
                'icon' => 'bi-shield-x',
            ],
        ];
    }

    private function formatTemplateCategory(?string $category): array
    {
        $catUpper = strtoupper(trim((string) $category));

        if ($catUpper === 'UTILITY') {
            return [
                'label' => 'UTILIDAD',
                'class' => 'mc-cat-utility',
                'icon' => 'bi-tools',
            ];
        }

        if ($catUpper === 'MARKETING') {
            return [
                'label' => 'MARKETING',
                'class' => 'mc-cat-marketing',
                'icon' => 'bi-megaphone',
            ];
        }

        if ($catUpper === 'AUTHENTICATION') {
            return [
                'label' => 'AUTENTICACIÓN',
                'class' => 'mc-cat-auth',
                'icon' => 'bi-shield-lock',
            ];
        }

        return [
            'label' => $catUpper !== '' ? $catUpper : 'SIN CATEGORÍA',
            'class' => 'mc-cat-other',
            'icon' => 'bi-tag',
        ];
    }

    public function mount()
    {
        $tab = (string) request()->query('tab', 'asignacion');
        $this->activeTab = in_array($tab, ['asignacion', 'mensajes'], true) ? $tab : 'asignacion';

        $this->loadCurrentAssignments();
    }

    private function loadCurrentAssignments(): void
    {
        $this->originalAgendaCampaign = $this->selectedAgendaCampaign = Campaign::where('cita_agenda', 1)->value('id');
        $this->originalRecordatorioCampaign = $this->selectedRecordatorioCampaign = Campaign::where('cita_recuerda', 1)->value('id');
        $this->originalAgendaVacunaCampaign = $this->selectedAgendaVacunaCampaign = Campaign::where('cita_agenda_vacuna', 1)->value('id');
        $this->originalRecordatorioVacunaCampaign = $this->selectedRecordatorioVacunaCampaign = Campaign::where('cita_recuerda_vacuna', 1)->value('id');
        $this->originalCancelacionCampaign = $this->selectedCancelacionCampaign = Campaign::where('cita_cancela', 1)->value('id');
        $this->originalConfirmaCampaign = $this->selectedConfirmaCampaign = Campaign::where('cita_ok', 1)->value('id');
        $this->originalCancelacionVacunaCampaign = $this->selectedCancelacionVacunaCampaign = Campaign::where('cita_cancela_vacuna', 1)->value('id');
    }

    public function setTab(string $tab): void
    {
        if (in_array($tab, ['asignacion', 'mensajes'], true)) {
            $this->activeTab = $tab;
        }
    }

    public function saveAll()
    {
        $changed = false;

        if ($this->selectedAgendaCampaign != $this->originalAgendaCampaign) {
            $this->saveEventConfig($this->selectedAgendaCampaign, 'cita_agenda');
            $this->originalAgendaCampaign = $this->selectedAgendaCampaign;
            $changed = true;
        }
        if ($this->selectedRecordatorioCampaign != $this->originalRecordatorioCampaign) {
            $this->saveEventConfig($this->selectedRecordatorioCampaign, 'cita_recuerda');
            $this->originalRecordatorioCampaign = $this->selectedRecordatorioCampaign;
            $changed = true;
        }
        if ($this->selectedAgendaVacunaCampaign != $this->originalAgendaVacunaCampaign) {
            $this->saveEventConfig($this->selectedAgendaVacunaCampaign, 'cita_agenda_vacuna');
            $this->originalAgendaVacunaCampaign = $this->selectedAgendaVacunaCampaign;
            $changed = true;
        }
        if ($this->selectedRecordatorioVacunaCampaign != $this->originalRecordatorioVacunaCampaign) {
            $this->saveEventConfig($this->selectedRecordatorioVacunaCampaign, 'cita_recuerda_vacuna');
            $this->originalRecordatorioVacunaCampaign = $this->selectedRecordatorioVacunaCampaign;
            $changed = true;
        }
        if ($this->selectedCancelacionCampaign != $this->originalCancelacionCampaign) {
            $this->saveEventConfig($this->selectedCancelacionCampaign, 'cita_cancela');
            $this->originalCancelacionCampaign = $this->selectedCancelacionCampaign;
            $changed = true;
        }
        if ($this->selectedConfirmaCampaign != $this->originalConfirmaCampaign) {
            $this->saveEventConfig($this->selectedConfirmaCampaign, 'cita_ok');
            $this->originalConfirmaCampaign = $this->selectedConfirmaCampaign;
            $changed = true;
        }
        if ($this->selectedCancelacionVacunaCampaign != $this->originalCancelacionVacunaCampaign) {
            $this->saveEventConfig($this->selectedCancelacionVacunaCampaign, 'cita_cancela_vacuna');
            $this->originalCancelacionVacunaCampaign = $this->selectedCancelacionVacunaCampaign;
            $changed = true;
        }

        if (! $changed && empty($this->errorFields)) {
            session()->flash('success', 'No se detectaron cambios pendientes por guardar.');
        } elseif (empty($this->errorFields)) {
            session()->flash('success', 'Configuración de mensajes de cita guardada correctamente.');
        }
    }

    private function saveEventConfig($campaignId, string $field): void
    {
        $defs = $this->getEventDefinitions();
        $meta = $defs[$field] ?? null;

        if (! $meta) {
            Log::error("Error en saveEventConfig: campo {$field} no encontrado.");
            session()->flash('error', 'Error interno de configuración.');

            return;
        }

        $propertyName = $meta['property'];
        $label = $meta['label'];
        $this->previousValues[$field] = $this->{$propertyName};

        try {
            if (empty($campaignId)) {
                Campaign::where($field, 1)->update([$field => 0]);
                $this->errorFields = array_diff($this->errorFields, [$field]);

                return;
            }

            $campaign = Campaign::where('id', $campaignId)
                ->where('is_simple', 1)
                ->first();

            if (! $campaign) {
                $this->handleError($field, "El mensaje seleccionado para {$label} no existe o no es válido.");

                return;
            }

            Campaign::where($field, 1)->where('id', '!=', $campaignId)->update([$field => 0]);
            $campaign->update([$field => 1]);

            $this->errorFields = array_diff($this->errorFields, [$field]);
        } catch (\Throwable $e) {
            $this->handleError($field, $e);
        }
    }

    private function handleError(string $field, $error): void
    {
        $defs = $this->getEventDefinitions();
        $meta = $defs[$field] ?? null;

        if ($meta) {
            $propertyName = $meta['property'];
            $this->{$propertyName} = $this->previousValues[$field] ?? null;
        }

        $this->errorFields[] = $field;
        $this->errorFields = array_unique($this->errorFields);

        $errorMessage = $this->getReadableErrorMessage($error);
        session()->flash('error', $errorMessage);
    }

    private function getReadableErrorMessage($error): string
    {
        if (is_string($error)) {
            if (str_contains($error, 'No se puede activar la misma campaña')) {
                return 'No se puede asignar el mismo mensaje de cita a múltiples eventos a la vez.';
            }

            return $error;
        }

        if ($error instanceof \Illuminate\Database\QueryException) {
            if (str_contains($error->getMessage(), 'Duplicate entry')) {
                return 'Ya existe un mensaje configurado para este evento.';
            }
            if (str_contains($error->getMessage(), 'Foreign key')) {
                return 'El mensaje seleccionado ya no existe.';
            }
        }

        if (config('app.debug') && is_object($error) && method_exists($error, 'getMessage')) {
            return $error->getMessage();
        }

        return 'Ocurrió un error al actualizar la configuración.';
    }

    public function openEditModal(int $id): void
    {
        $campaign = Campaign::where('id', $id)->where('is_simple', 1)->first();
        if (! $campaign) {
            session()->flash('error', 'No se encontró el mensaje de cita.');

            return;
        }

        $tpl = $campaign->template_id
            ? Template::withoutGlobalScopes()->find($campaign->template_id)
            : null;

        $this->editingId = $campaign->id;
        $this->editingName = (string) $campaign->name;
        $this->editingTemplateLabel = $tpl ? ($tpl->name.' ('.$tpl->language.')') : 'Plantilla no disponible';
        $this->editingTemplateCategory = $this->formatTemplateCategory($tpl?->category);
        $this->editingBodyPreview = $this->extractBodyPreview($tpl?->components);
        $this->showEditModal = true;
    }

    public function closeEditModal(): void
    {
        $this->showEditModal = false;
        $this->editingId = null;
        $this->editingName = '';
        $this->editingTemplateLabel = '';
        $this->editingTemplateCategory = [];
        $this->editingBodyPreview = '';
        $this->resetValidation();
    }

    public function updateMessage(): void
    {
        $this->validate([
            'editingName' => 'required|string|min:2|max:190',
        ], [
            'editingName.required' => 'El nombre del mensaje de cita es obligatorio.',
            'editingName.min' => 'El nombre debe tener al menos 2 caracteres.',
        ]);

        $campaign = Campaign::where('id', $this->editingId)->where('is_simple', 1)->first();
        if (! $campaign) {
            session()->flash('error', 'No se encontró el mensaje de cita a actualizar.');
            $this->closeEditModal();

            return;
        }

        $campaign->name = trim($this->editingName);
        $campaign->save();

        $this->closeEditModal();
        session()->flash('success', 'Nombre del mensaje de cita actualizado correctamente.');
    }

    public function deleteMessage(int $id): void
    {
        $campaign = Campaign::where('id', $id)->where('is_simple', 1)->first();
        if (! $campaign) {
            session()->flash('error', 'El mensaje de cita ya no existe.');

            return;
        }

        $assignedLabels = $this->getAssignedEventLabels($campaign);
        if (! empty($assignedLabels)) {
            session()->flash(
                'error',
                'No se puede eliminar "'.$campaign->name.'" porque está asignado a: '.implode(', ', $assignedLabels).'. Desasígnalo primero en la pestaña "Asignación por Evento".'
            );

            return;
        }

        try {
            $name = $campaign->name;
            $campaign->delete();
            $this->loadCurrentAssignments();
            session()->flash('success', 'Mensaje de cita "'.$name.'" eliminado correctamente.');
        } catch (\Throwable $e) {
            Log::error('Error eliminando Mensaje de Cita ID '.$id.': '.$e->getMessage());
            session()->flash('error', 'No se pudo eliminar el mensaje porque tiene registros históricos asociados.');
        }
    }

    private function getAssignedEventLabels($campaign): array
    {
        $labels = [];
        foreach ($this->getEventDefinitions() as $column => $meta) {
            if ((int) ($campaign->{$column} ?? 0) === 1) {
                $labels[] = $meta['label'];
            }
        }

        return $labels;
    }

    private function extractBodyPreview($rawComponents): string
    {
        if (empty($rawComponents)) {
            return '';
        }

        $comps = is_string($rawComponents) ? json_decode($rawComponents, true) : $rawComponents;
        if (! is_array($comps)) {
            return '';
        }

        foreach ($comps as $c) {
            if (strtoupper((string) ($c['type'] ?? '')) === 'BODY') {
                return trim((string) ($c['text'] ?? ''));
            }
        }

        return '';
    }

    public function render()
    {
        $allSimpleMessages = Campaign::where('is_simple', 1)
            ->orderBy('name', 'asc')
            ->get();

        $templateIds = $allSimpleMessages->pluck('template_id')->filter()->unique()->values()->all();
        $templatesMap = ! empty($templateIds)
            ? Template::withoutGlobalScopes()
                ->whereIn('id', $templateIds)
                ->get(['id', 'name', 'language', 'status', 'category', 'components'])
                ->keyBy('id')
            : collect();

        $searchTerm = mb_strtolower(trim((string) $this->search), 'UTF-8');

        $messagesList = $allSimpleMessages->map(function ($msg) use ($templatesMap) {
            $tpl = $msg->template_id ? $templatesMap->get($msg->template_id) : null;
            $assigned = $this->getAssignedEventLabels($msg);
            $catInfo = $this->formatTemplateCategory($tpl?->category);

            return [
                'id' => (int) $msg->id,
                'name' => (string) $msg->name,
                'template_name' => $tpl ? (string) $tpl->name : 'Sin plantilla',
                'template_lang' => $tpl ? (string) $tpl->language : '',
                'template_status' => $tpl ? strtoupper((string) $tpl->status) : '',
                'template_category_label' => $catInfo['label'],
                'template_category_class' => $catInfo['class'],
                'template_category_icon' => $catInfo['icon'],
                'body_preview' => $this->extractBodyPreview($tpl?->components),
                'assigned_labels' => $assigned,
                'is_assigned' => count($assigned) > 0,
                'created_at' => $msg->created_at ? $msg->created_at->format('d/m/Y') : '--',
            ];
        });

        $messagesById = $messagesList->keyBy('id')->toArray();

        $filteredMessages = $searchTerm !== ''
            ? $messagesList->filter(function ($row) use ($searchTerm) {
                return str_contains(mb_strtolower($row['name'], 'UTF-8'), $searchTerm)
                    || str_contains(mb_strtolower($row['template_name'], 'UTF-8'), $searchTerm)
                    || str_contains(mb_strtolower($row['template_category_label'], 'UTF-8'), $searchTerm)
                    || str_contains(mb_strtolower($row['body_preview'], 'UTF-8'), $searchTerm);
            })->values()
            : $messagesList->values();

        $eventDefs = $this->getEventDefinitions();
        $activeEventsCount = 0;
        foreach ($eventDefs as $col => $meta) {
            if (! empty($this->{$meta['property']})) {
                $activeEventsCount++;
            }
        }

        $unassignedMessagesCount = $messagesList->where('is_assigned', false)->count();

        return view('livewire.config-campania', [
            'campaigns' => $allSimpleMessages,
            'messagesById' => $messagesById,
            'messagesList' => $filteredMessages,
            'totalMessagesCount' => $allSimpleMessages->count(),
            'activeEventsCount' => $activeEventsCount,
            'totalEventsCount' => count($eventDefs),
            'unassignedMessagesCount' => $unassignedMessagesCount,
            'normalEvents' => array_filter($eventDefs, fn ($d) => $d['group'] === 'normal'),
            'vacunaEvents' => array_filter($eventDefs, fn ($d) => $d['group'] === 'vacuna'),
        ]);
    }
}