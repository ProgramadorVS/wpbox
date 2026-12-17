<?php

namespace App\Services\Ai;

use Illuminate\Database\QueryException;
use Modules\Wpbox\Models\Contact;

class PatientIdentityService
{
    public function normalizePhone(?string $phone): string
    {
        return (string) preg_replace('/\D+/', '', (string) $phone);
    }

    /**
     * @return array<int, string>
     */
    public function getPhoneVariants(?string $phone): array
    {
        $raw = trim((string) $phone);
        $clean = $this->normalizePhone($raw);

        return array_values(array_unique(array_filter([
            $raw,
            $clean,
            $clean !== '' ? '+'.$clean : '',
        ])));
    }

    /**
     * Devuelve los IDs de todos los contactos (activos) pertenecientes al mismo teléfono en la compañía.
     *
     * @return array<int, int>
     */
    public function getActiveContactIdsByPhone(int $companyId, string $phone): array
    {
        $variants = $this->getPhoneVariants($phone);
        if (empty($variants)) {
            return [];
        }

        return Contact::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('borrado', 0)
            ->whereIn('phone', $variants)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();
    }

    /**
     * Devuelve todos los IDs hermanos (incluyendo inactivos) para lectura de historial de mensajes.
     *
     * @return array<int, int>
     */
    public function getAllSiblingContactIdsByPhone(int $companyId, string $phone): array
    {
        $variants = $this->getPhoneVariants($phone);
        if (empty($variants)) {
            return [];
        }

        return Contact::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->whereIn('phone', $variants)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();
    }

    /**
     * Lista pacientes activos asociados al número de WhatsApp actual.
     *
     * @return array<string, mixed>
     */
    public function identifyByPhone(int $companyId, string $phone): array
    {
        $variants = $this->getPhoneVariants($phone);
        if (empty($variants)) {
            return ['count' => 0, 'patients' => []];
        }

        $contacts = Contact::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('borrado', 0)
            ->whereIn('phone', $variants)
            ->orderByDesc('last_reply_at')
            ->orderBy('name')
            ->get(['id', 'name', 'expediente', 'esprimeravez', 'origen_contacto', 'enabled_bot']);

        $patients = $contacts->map(function (Contact $c) {
            // Detectar si es un registro provisional creado automáticamente por el webhook (Nombre_YYYYMMDDHHMMSS)
            $isProvisional = (bool) preg_match('/_\d{14}$/', (string) $c->name);

            return [
                'contact_id' => (int) $c->id,
                'nombre' => (string) $c->name,
                'tiene_expediente' => ! empty($c->expediente) && strtoupper(trim((string) $c->expediente)) !== 'PRIMERA VEZ',
                'es_primera_vez' => (bool) $c->esprimeravez || strtoupper(trim((string) $c->expediente)) === 'PRIMERA VEZ',
                'es_registro_provisional' => $isProvisional,
            ];
        })->values()->all();

        return [
            'count' => count($patients),
            'multiple_family_members' => count($patients) > 1,
            'patients' => $patients,
        ];
    }

    /**
     * Verifica estrictamente que un contact_id pertenezca a la compañía y al teléfono remitente.
     */
    public function belongsToPhone(int $companyId, int $contactId, string $phone): bool
    {
        $activeIds = $this->getActiveContactIdsByPhone($companyId, $phone);

        return in_array($contactId, $activeIds, true);
    }

    /**
     * Registra un paciente nuevo (origen_contacto = 2), actualiza un registro provisional del mismo teléfono,
     * reactiva un expediente borrado = 1 (origen_contacto = 3) o solicita intervención humana ante ambigüedad.
     *
     * @return array<string, mixed>
     */
    public function registerOrReactivate(
        int $companyId,
        string $phone,
        string $fullName,
        bool $hasExistingRecord = false,
        ?string $tutorName = null
    ): array {
        $cleanName = mb_strtoupper(preg_replace('/\s+/', ' ', trim($fullName)), 'UTF-8');
        if (mb_strlen($cleanName, 'UTF-8') < 4) {
            return [
                'status' => 'invalid_name',
                'message' => 'Se requiere el nombre completo y apellidos del paciente.',
            ];
        }

        $variants = $this->getPhoneVariants($phone);
        $cleanPhone = $this->normalizePhone($phone);

        // 1. Verificar si ya existe un paciente activo con ese mismo nombre bajo el mismo teléfono
        $samePhoneActive = Contact::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('borrado', 0)
            ->whereIn('phone', $variants)
            ->whereRaw('UPPER(TRIM(name)) = ?', [$cleanName])
            ->first();

        if ($samePhoneActive) {
            return [
                'status' => 'existing',
                'contact_id' => (int) $samePhoneActive->id,
                'nombre' => (string) $samePhoneActive->name,
                'message' => 'El paciente ya se encontraba registrado bajo este número.',
            ];
        }

        // 2. Buscar posibles expedientes previos por nombre en toda la compañía (activos o borrado = 1)
        $companyMatches = Contact::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->whereRaw('UPPER(TRIM(name)) = ?', [$cleanName])
            ->get(['id', 'name', 'phone', 'expediente', 'borrado', 'esprimeravez']);

        // Si existe registro activo en otro número telefónico -> NO duplicar ni exponer datos, transferir a recepción
        $activeOtherPhone = $companyMatches->first(fn ($c) => (int) $c->borrado === 0);
        if ($activeOtherPhone) {
            return [
                'status' => 'needs_human_verification',
                'message' => 'Encontramos un posible registro previo con ese nombre en la clínica que requiere validación de recepción para evitar duplicados.',
            ];
        }

        // Si el paciente indicó que YA tiene expediente en la clínica, buscar coincidencias parciales por tokens
        if ($hasExistingRecord) {
            $tokens = array_values(array_filter(explode(' ', $cleanName), fn ($t) => mb_strlen($t, 'UTF-8') >= 3));
            if (count($tokens) >= 2) {
                $possibleExists = Contact::withoutGlobalScopes()
                    ->where('company_id', $companyId)
                    ->where('borrado', 0)
                    ->where(function ($q) use ($tokens) {
                        foreach ($tokens as $tok) {
                            $q->where('name', 'like', '%'.$tok.'%');
                        }
                    })
                    ->exists();

                if ($possibleExists) {
                    return [
                        'status' => 'needs_human_verification',
                        'message' => 'El paciente indica tener expediente previo; recepción debe verificar su registro antes de crear uno nuevo.',
                    ];
                }
            }
        }

        // 3. Si existe un registro inactivo (borrado = 1) con coincidencia exacta y mismo teléfono -> reactivar (origen_contacto = 3)
        $inactiveSamePhone = $companyMatches->first(function ($c) use ($cleanPhone) {
            return (int) $c->borrado === 1 && $this->normalizePhone($c->phone) === $cleanPhone;
        });

        if ($inactiveSamePhone) {
            $inactiveSamePhone->borrado = 0;
            $inactiveSamePhone->origen_contacto = 3;
            $inactiveSamePhone->enabled_bot = 1;
            $inactiveSamePhone->enabled_ai_bot = 1;
            $inactiveSamePhone->last_reply_at = now();
            $inactiveSamePhone->last_client_reply_at = now();
            if ($tutorName) {
                $obs = trim((string) ($inactiveSamePhone->observaciones ?? ''));
                $tutorTag = 'Tutor: '.trim($tutorName);
                if (! str_contains($obs, $tutorTag)) {
                    $inactiveSamePhone->observaciones = mb_substr(trim($obs !== '' ? $obs.' | '.$tutorTag : $tutorTag), 0, 255);
                }
            }
            $inactiveSamePhone->save();

            return [
                'status' => 'reactivated',
                'contact_id' => (int) $inactiveSamePhone->id,
                'nombre' => (string) $inactiveSamePhone->name,
                'message' => 'Registro previo reactivado correctamente.',
            ];
        }

        // 4. Si el teléfono solo tiene un contacto provisional creado por el webhook (ej. "Juan_20261216120000"),
        // actualizar ese registro en lugar de dejar basura en contacts
        $provisional = Contact::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('borrado', 0)
            ->whereIn('phone', $variants)
            ->where('name', 'REGEXP', '_[0-9]{14}$')
            ->first();

        $observacion = $tutorName ? mb_substr('Tutor: '.trim($tutorName), 0, 255) : null;

        try {
            if ($provisional) {
                $provisional->name = $cleanName;
                $provisional->expediente = 'PRIMERA VEZ';
                $provisional->esprimeravez = 1;
                $provisional->origen_contacto = 2;
                if ($observacion) {
                    $provisional->observaciones = $observacion;
                }
                $provisional->save();

                return [
                    'status' => 'created',
                    'contact_id' => (int) $provisional->id,
                    'nombre' => (string) $provisional->name,
                    'message' => 'Paciente registrado correctamente.',
                ];
            }

            // 5. Crear nuevo contacto de primera vez (origen_contacto = 2)
            $contact = Contact::create([
                'company_id' => $companyId,
                'name' => $cleanName,
                'phone' => $cleanPhone !== '' ? $cleanPhone : trim($phone),
                'expediente' => 'PRIMERA VEZ',
                'esprimeravez' => 1,
                'origen_contacto' => 2,
                'observaciones' => $observacion,
                'avatar' => '',
                'borrado' => 0,
                'has_chat' => 1,
                'enabled_bot' => 1,
                'enabled_ai_bot' => 1,
                'subscribed' => 1,
                'last_reply_at' => now(),
                'last_client_reply_at' => now(),
                'last_message' => '',
                'is_last_message_by_contact' => 1,
            ]);

            return [
                'status' => 'created',
                'contact_id' => (int) $contact->id,
                'nombre' => (string) $contact->name,
                'message' => 'Paciente registrado correctamente.',
            ];
        } catch (QueryException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                return [
                    'status' => 'needs_human_verification',
                    'message' => 'Ya existe un registro con ese nombre en el sistema; recepción debe verificarlo para evitar duplicidad.',
                ];
            }

            throw $e;
        }
    }
}