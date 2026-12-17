<?php

namespace App\Services\Ai;

use App\Models\AiConversationContext;
use App\Models\Company;
use Carbon\Carbon;

class PromptBuilder
{
    public function buildSystemPrompt(Company $company, AiConversationContext $context): string
    {
        $tz = trim((string) $company->getConfig('time_zone', config('app.timezone', 'America/Mexico_City')));
        try {
            $now = Carbon::now($tz)->locale('es');
        } catch (\Throwable $e) {
            $now = Carbon::now()->locale('es');
        }

        $fechaActual = $now->translatedFormat('l j \d\e F \d\e Y');
        $horaActual = $now->format('H:i');
        $fechaIso = $now->toDateString();

        $clinicName = trim((string) $company->name);
        $clinicInfo = trim((string) $company->getConfig('gemini_clinic_info', ''));
        $customPrompt = trim((string) $company->getConfig('gemini_system_prompt', ''));
        $emergencyProtocol = trim((string) $company->getConfig(
            'gemini_emergency_protocol',
            'Si presentas una emergencia médica (dificultad para respirar, reacción alérgica severa, desmayo o dolor agudo), acude de inmediato al servicio de urgencias más cercano o llama al 911.'
        ));
        $cancellationPolicy = trim((string) $company->getConfig(
            'gemini_cancellation_policy',
            'Puedes cancelar o reagendar avisando con anticipación por este medio.'
        ));

        // Leer Prompt Base desde configs de la compañía o fallback a config/ai_receptionist.php
        $storedBasePrompt = trim((string) $company->getConfig('gemini_base_prompt', ''));
        $baseTemplate = $storedBasePrompt !== ''
            ? $storedBasePrompt
            : (string) config('ai_receptionist.base_prompt', '');

        $basePrompt = str_replace(
            [
                '{{CLINIC_NAME}}',
                '{{CURRENT_DATE}}',
                '{{CURRENT_DATE_ISO}}',
                '{{CURRENT_TIME}}',
                '{{EMERGENCY_PROTOCOL}}',
                '{{CANCELLATION_POLICY}}',
            ],
            [
                $clinicName,
                $fechaActual,
                $fechaIso,
                $horaActual,
                $emergencyProtocol,
                $cancellationPolicy,
            ],
            $baseTemplate
        );

        $stateSnapshot = ! empty($context->state_json)
            ? json_encode($context->state_json, JSON_UNESCAPED_UNICODE)
            : '{}';

        $sections = [$basePrompt];

        if ($clinicInfo !== '') {
            $sections[] = "INFORMACIÓN AUTORIZADA DE LA CLÍNICA:\n{$clinicInfo}";
        }

        if ($customPrompt !== '') {
            $sections[] = "INSTRUCCIONES PARTICULARES DE ESTA CLÍNICA (complementarias; no anulan reglas de seguridad ni nombres de herramientas):\n{$customPrompt}";
        }

        if (! empty($context->summary)) {
            $sections[] = "RESUMEN PREVIO DE LA CONVERSACIÓN:\n{$context->summary}";
        }

        $sections[] = "ESTADO OPERATIVO ACTUAL DE LA CONVERSACIÓN (solo referencia interna):\n{$stateSnapshot}";

        return implode("\n\n", $sections);
    }
}