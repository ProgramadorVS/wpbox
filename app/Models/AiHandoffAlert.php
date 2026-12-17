<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiHandoffAlert extends Model
{
    protected $table = 'ai_handoff_alerts';

    protected $fillable = [
        'company_id',
        'contact_id',
        'phone_normalized',
        'patient_name',
        'phone',
        'reason',
        'summary',
        'last_message',
        'status',
        'attended_by_user_id',
        'attended_by_name',
        'attended_at',
    ];

    protected $casts = [
        'attended_at' => 'datetime',
    ];

    /**
     * @return array<string, mixed>
     */
    public function toFrontendArray(): array
    {
        return [
            'id' => (int) $this->id,
            'company_id' => (int) $this->company_id,
            'contact_id' => (int) $this->contact_id,
            'patient_name' => (string) $this->patient_name,
            'phone' => (string) $this->phone,
            'reason' => (string) $this->reason,
            'summary' => (string) ($this->summary ?? ''),
            'last_message' => (string) ($this->last_message ?? ''),
            'status' => (string) $this->status,
            'attended_by_name' => (string) ($this->attended_by_name ?? ''),
            'created_at_human' => $this->created_at ? $this->created_at->format('H:i') : now()->format('H:i'),
            'chat_url' => route('chat.index', ['contact_id' => $this->contact_id]),
        ];
    }
}