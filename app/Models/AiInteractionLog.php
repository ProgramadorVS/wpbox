<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiInteractionLog extends Model
{
    protected $table = 'ai_interaction_logs';

    public $timestamps = false;

    protected $guarded = [];

    protected $casts = [
        'company_id' => 'integer',
        'contact_id' => 'integer',
        'inbound_message_id' => 'integer',
        'outbound_message_id' => 'integer',
        'tool_calls_count' => 'integer',
        'tools_used_json' => 'array',
        'prompt_tokens' => 'integer',
        'completion_tokens' => 'integer',
        'total_tokens' => 'integer',
        'latency_ms' => 'integer',
        'created_at' => 'datetime',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}