<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Contacts\Models\Contact;

class AiConversationContext extends Model
{
    protected $table = 'ai_conversation_contexts';

    protected $guarded = [];

    protected $casts = [
        'company_id' => 'integer',
        'active_contact_id' => 'integer',
        'last_message_id' => 'integer',
        'state_json' => 'array',
        'last_interaction_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function activeContact()
    {
        return $this->belongsTo(Contact::class, 'active_contact_id')->withoutGlobalScopes();
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }
}