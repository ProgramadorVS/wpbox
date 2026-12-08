<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Modules\Wpbox\Traits\Whatsapp;

class ProcessWpboxCampaigns extends Command
{
    use Whatsapp;

    protected $signature = 'wpbox:process-queue {--max-jobs=40} {--max-time=50}';

    protected $description = 'Procesa la cola de campañas por CLI en lotes controlados cuando CAMPAIGN_SEND_MODE=cron_cli';

    public function handle(): int
    {
        $lockPath = storage_path('framework/wpbox_queue.lock');
        $lockHandle = @fopen($lockPath, 'c+');

        if ($lockHandle === false || ! flock($lockHandle, LOCK_EX | LOCK_NB)) {
            if (is_resource($lockHandle)) {
                fclose($lockHandle);
            }
            $this->info('Otra instancia del proceso ya está en ejecución. Saliendo.');

            return self::SUCCESS;
        }

        try {
            // Sincronizar contadores pendientes de campañas (ligero y seguro en cualquier modo)
            $this->syncPendingCampaignCounters();

            $mode = strtolower(trim((string) (config('settings.campaign_send_mode') ?: env('CAMPAIGN_SEND_MODE', 'normal'))));

            if ($mode !== 'cron_cli') {
                $this->info("Modo actual '{$mode}' (no es cron_cli). Sin cambios en la cola.");

                return self::SUCCESS;
            }

            $maxJobs = max(1, (int) $this->option('max-jobs'));
            $maxTime = max(10, (int) $this->option('max-time'));

            Artisan::call('queue:work', [
                '--stop-when-empty' => true,
                '--max-jobs' => $maxJobs,
                '--max-time' => $maxTime,
                '--tries' => 2,
            ]);

            // Segundo barrido por si llegaron webhooks durante la ejecución
            $this->syncPendingCampaignCounters();

            $this->line(Artisan::output());

            return self::SUCCESS;
        } finally {
            flock($lockHandle, LOCK_UN);
            fclose($lockHandle);
        }
    }
}