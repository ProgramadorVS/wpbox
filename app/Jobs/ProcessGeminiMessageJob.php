<?php

namespace App\Jobs;

use App\Services\Ai\GeminiReceptionistOrchestrator;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessGeminiMessageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Sin reintentos automáticos ciegos para evitar respuestas duplicadas al paciente.
     */
    public int $tries = 1;

    public int $timeout = 60;

    public function __construct(
        public readonly int $companyId,
        public readonly int $contactId,
        public readonly int $messageId
    ) {
    }

    public function handle(GeminiReceptionistOrchestrator $orchestrator): void
    {
        $orchestrator->processInboundMessage(
            $this->companyId,
            $this->contactId,
            $this->messageId
        );
    }
}