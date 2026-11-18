<?php

namespace App\Livewire;

use Livewire\Component;
use Modules\Wpbox\Models\Campaign;
use Modules\Wpbox\Models\Template;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ConfigCampania extends Component
{
    // Propiedades públicas para Campañas
    public $selectedAgendaCampaign = null;
    public $selectedRecordatorioCampaign = null;
    public $selectedAgendaVacunaCampaign = null;
    public $selectedRecordatorioVacunaCampaign = null;
    public $selectedCancelacionCampaign = null;
    public $selectedConfirmaCampaign = null;
    public $selectedCancelacionVacunaCampaign = null;

    // Propiedad pública para la PLANTILLA directa de contacto (wa_templates)
    public $selectedContactoTemplate = null;

    // Valores originales cargados en mount
    public $originalAgendaCampaign = null;
    public $originalRecordatorioCampaign = null;
    public $originalAgendaVacunaCampaign = null;
    public $originalRecordatorioVacunaCampaign = null;
    public $originalCancelacionCampaign = null;
    public $originalConfirmaCampaign = null;
    public $originalCancelacionVacunaCampaign = null;
    public $originalContactoTemplate = null;

    // Propiedades para mantener los valores anteriores en caso de error
    public $previousValues = [];
    public $errorFields = [];

    protected function getFieldMapping($field)
    {
        $mappings = [
            'cita_agenda'          => ['property' => 'selectedAgendaCampaign', 'type' => 'agenda'],
            'cita_recuerda'        => ['property' => 'selectedRecordatorioCampaign', 'type' => 'recordatorio'],
            'cita_agenda_vacuna'   => ['property' => 'selectedAgendaVacunaCampaign', 'type' => 'agenda_vacuna'],
            'cita_recuerda_vacuna' => ['property' => 'selectedRecordatorioVacunaCampaign', 'type' => 'recordatorio_vacuna'],
            'cita_cancela'         => ['property' => 'selectedCancelacionCampaign', 'type' => 'cancelación'],
            'cita_ok'              => ['property' => 'selectedConfirmaCampaign', 'type' => 'confirmación'],
            'cita_cancela_vacuna'  => ['property' => 'selectedCancelacionVacunaCampaign', 'type' => 'cancelación_vacuna'],
        ];

        return $mappings[$field] ?? null;
    }

    public function mount()
    {
        $this->originalAgendaCampaign = $this->selectedAgendaCampaign = Campaign::where('cita_agenda', 1)->value('id');
        $this->originalRecordatorioCampaign = $this->selectedRecordatorioCampaign = Campaign::where('cita_recuerda', 1)->value('id');
        $this->originalAgendaVacunaCampaign = $this->selectedAgendaVacunaCampaign = Campaign::where('cita_agenda_vacuna', 1)->value('id');
        $this->originalRecordatorioVacunaCampaign = $this->selectedRecordatorioVacunaCampaign = Campaign::where('cita_recuerda_vacuna', 1)->value('id');
        $this->originalCancelacionCampaign = $this->selectedCancelacionCampaign = Campaign::where('cita_cancela', 1)->value('id');
        $this->originalConfirmaCampaign = $this->selectedConfirmaCampaign = Campaign::where('cita_ok', 1)->value('id');
        $this->originalCancelacionVacunaCampaign = $this->selectedCancelacionVacunaCampaign = Campaign::where('cita_cancela_vacuna', 1)->value('id');

        // Cargar la plantilla activa desde wa_templates
        $this->originalContactoTemplate = $this->selectedContactoTemplate = Template::where('plantilla_contacto', 1)->value('id');
    }

    public function getCampaignStatus($field)
    {
        return Campaign::where($field, 1)->exists() ? 'ACTIVO' : 'INACTIVO';
    }

    public function getCampaignStatusClass($field)
    {
        return Campaign::where($field, 1)->exists() ? 'bg-success' : 'bg-secondary';
    }

    public function getSelectedCampaignName($campaignId)
    {
        if (!$campaignId) return 'Seleccione Campaña';
        return Campaign::find($campaignId)?->name ?? 'Seleccione Campaña';
    }

    // Métodos equivalentes para Plantillas (wa_templates)
    public function getTemplateStatus($field)
    {
        return Template::where($field, 1)->exists() ? 'ACTIVO' : 'INACTIVO';
    }

    public function getTemplateStatusClass($field)
    {
        return Template::where($field, 1)->exists() ? 'bg-success' : 'bg-secondary';
    }

    public function getSelectedTemplateName($templateId)
    {
        if (!$templateId) return 'Seleccione Plantilla';
        return Template::find($templateId)?->name ?? 'Seleccione Plantilla';
    }

    public function saveAll()
    {
        if ($this->selectedAgendaCampaign !== $this->originalAgendaCampaign) {
            $this->saveCampaignConfig('agenda', $this->selectedAgendaCampaign, 'cita_agenda');
            $this->originalAgendaCampaign = $this->selectedAgendaCampaign;
        }
        if ($this->selectedRecordatorioCampaign !== $this->originalRecordatorioCampaign) {
            $this->saveCampaignConfig('recordatorio', $this->selectedRecordatorioCampaign, 'cita_recuerda');
            $this->originalRecordatorioCampaign = $this->selectedRecordatorioCampaign;
        }
        if ($this->selectedAgendaVacunaCampaign !== $this->originalAgendaVacunaCampaign) {
            $this->saveCampaignConfig('agenda_vacuna', $this->selectedAgendaVacunaCampaign, 'cita_agenda_vacuna');
            $this->originalAgendaVacunaCampaign = $this->selectedAgendaVacunaCampaign;
        }
        if ($this->selectedRecordatorioVacunaCampaign !== $this->originalRecordatorioVacunaCampaign) {
            $this->saveCampaignConfig('recordatorio_vacuna', $this->selectedRecordatorioVacunaCampaign, 'cita_recuerda_vacuna');
            $this->originalRecordatorioVacunaCampaign = $this->selectedRecordatorioVacunaCampaign;
        }
        if ($this->selectedCancelacionCampaign !== $this->originalCancelacionCampaign) {
            $this->saveCampaignConfig('cancelación', $this->selectedCancelacionCampaign, 'cita_cancela');
            $this->originalCancelacionCampaign = $this->selectedCancelacionCampaign;
        }
        if ($this->selectedConfirmaCampaign !== $this->originalConfirmaCampaign) {
            $this->saveCampaignConfig('confirmación', $this->selectedConfirmaCampaign, 'cita_ok');
            $this->originalConfirmaCampaign = $this->selectedConfirmaCampaign;
        }
        if ($this->selectedCancelacionVacunaCampaign !== $this->originalCancelacionVacunaCampaign) {
            $this->saveCampaignConfig('cancelación_vacuna', $this->selectedCancelacionVacunaCampaign, 'cita_cancela_vacuna');
            $this->originalCancelacionVacunaCampaign = $this->selectedCancelacionVacunaCampaign;
        }

        // Guardar Plantilla de Contacto directa
        if ($this->selectedContactoTemplate !== $this->originalContactoTemplate) {
            $this->saveTemplateContactoConfig($this->selectedContactoTemplate);
            $this->originalContactoTemplate = $this->selectedContactoTemplate;
        }
    }

    private function saveTemplateContactoConfig($templateId)
    {
        try {
            if (!$templateId) {
                Template::where('plantilla_contacto', 1)->update(['plantilla_contacto' => 0]);
                session()->flash('success', "Plantilla de contacto desactivada exitosamente");
                $this->errorFields = array_diff($this->errorFields, ['plantilla_contacto']);
                return;
            }

            $template = Template::where('id', $templateId)
                ->where('status', 'APPROVED')
                ->first();

            if (!$template) {
                $this->errorFields[] = 'plantilla_contacto';
                session()->flash('error', "La plantilla seleccionada no existe o no está aprobada");
                return;
            }

            // Desactivar cualquier otra plantilla que tuviera el flag
            Template::where('plantilla_contacto', 1)->where('id', '!=', $templateId)->update(['plantilla_contacto' => 0]);

            // Activar la plantilla seleccionada
            $template->update(['plantilla_contacto' => 1]);
            session()->flash('success', "Plantilla de contacto para el chat actualizada exitosamente");
            $this->errorFields = array_diff($this->errorFields, ['plantilla_contacto']);

        } catch (\Exception $e) {
            $this->errorFields[] = 'plantilla_contacto';
            session()->flash('error', "Error al guardar la plantilla de contacto: " . $e->getMessage());
        }
    }

    private function saveCampaignConfig($type, $campaignId, $field)
    {
        try {
            $mapping = $this->getFieldMapping($field);
            if (!$mapping) {
                Log::error("Error en saveCampaignConfig: Mapping no encontrado para el campo {$field}");
                throw new \Exception("Error de configuración del sistema");
            }

            $propertyName = $mapping['property'];
            $this->previousValues[$field] = $this->{$propertyName};

            if (!$campaignId) {
                Campaign::where($field, 1)->update([$field => 0]);
                session()->flash('success', "Campaña de {$type} desactivada exitosamente");
                $this->errorFields = array_diff($this->errorFields, [$field]);
                return;
            }

            $campaign = Campaign::where('id', $campaignId)
                ->where('is_simple', 1)
                ->first();

            if (!$campaign) {
                $this->handleError($field, "La campaña seleccionada no existe o no es del tipo correcto");
                return;
            }

            Campaign::where($field, 1)->where('id', '!=', $campaignId)->update([$field => 0]);

            $campaign->update([$field => 1]);
            session()->flash('success', "Campaña de {$type} actualizada exitosamente");
            $this->errorFields = array_diff($this->errorFields, [$field]);

        } catch (\Exception $e) {
            $this->handleError($field, $e);
        }
    }

    private function handleError($field, $error)
    {
        $mapping = $this->getFieldMapping($field);

        if (!$mapping) {
            Log::error("Error en handleError: Mapping no encontrado para el campo {$field}");
            session()->flash('error', "Error interno del sistema");
            return;
        }

        $propertyName = $mapping['property'];
        $this->{$propertyName} = $this->previousValues[$field] ?? null;

        $this->errorFields[] = $field;
        $this->errorFields = array_unique($this->errorFields);

        $errorMessage = $this->getReadableErrorMessage($error);
        session()->flash('error', $errorMessage);
    }

    private function getReadableErrorMessage($error)
    {
        if (is_string($error)) {
            if (str_contains($error, 'No se puede activar la misma campaña')) {
                return "No se puede usar la misma campaña para múltiples funciones";
            }
            return $error;
        }

        if (config('app.debug') && method_exists($error, 'getMessage')) {
            return $error->getMessage();
        }

        if ($error instanceof \Illuminate\Database\QueryException) {
            if (str_contains($error->getMessage(), 'Duplicate entry')) {
                return "Ya existe una campaña configurada para este tipo";
            }
            if (str_contains($error->getMessage(), 'Foreign key')) {
                return "La campaña seleccionada no existe o fue eliminada";
            }
            return "Error al actualizar la base de datos";
        }

        return "Ocurrió un error inesperado";
    }

    public function render()
    {
        $campaigns = Campaign::where('is_simple', 1)
            ->orderBy('name', 'asc')
            ->get();

        // Traer todas las plantillas aprobadas de wa_templates (como prueba_hola, hello_world, etc.)
        $templates = Template::where('status', 'APPROVED')
            ->orderBy('name', 'asc')
            ->get();

        return view('livewire.config-campania', [
            'campaigns' => $campaigns,
            'templates' => $templates,
        ]);
    }
}