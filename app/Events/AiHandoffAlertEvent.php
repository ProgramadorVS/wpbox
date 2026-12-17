<?php

namespace App\Events;

use App\Models\AiHandoffAlert;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AiHandoffAlertEvent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public int $companyId;

    public string $action;

    /** @var array<string, mixed> */
    public array $alert;

    public function __construct(int $companyId, string $action, AiHandoffAlert$alert)
    {
        $this->companyId =$companyId;
        $this->action =$action;
        $this->alert =$alert->toFrontendArray();
    }

    public function broadcastOn(): Channel
    {
        return new Channel('company.'.$this->companyId.'.handoff');
    }

    public function broadcastAs(): string
    {
        return 'handoff.updated';
    }

    /**
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'action' => $this->action,
            'alert' => $this->alert,
        ];
    }
}