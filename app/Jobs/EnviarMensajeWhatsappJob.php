<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Modules\Wpbox\Models\Message;
use Modules\Wpbox\Traits\Whatsapp;

class EnviarMensajeWhatsappJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels, Whatsapp;

    protected $message;

    /**
     * Crea una nueva instancia del Job.
     */
    public function __construct(Message $message)
    {
        $this->message = $message;
    }

    /**
     * Ejecuta el trabajo en segundo plano.
     */
    public function handle()
    {
        $this->sendCampaignMessageToWhatsApp($this->message);

        $mode = strtolower(trim((string) (config('settings.campaign_send_mode') ?: env('CAMPAIGN_SEND_MODE', 'normal'))));
        if ($mode === 'cron_cli') {
            usleep(250000); // 0.25s entre envíos para dosificar webhooks y recursos
        }
    }
}