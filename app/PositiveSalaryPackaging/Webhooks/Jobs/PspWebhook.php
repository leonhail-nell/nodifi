<?php

declare(strict_types=1);

namespace App\PositiveSalaryPackaging\Webhooks\Jobs;

use App\Models\Application\Application;
use Illuminate\Support\Facades\Log;
use Spatie\WebhookClient\Jobs\ProcessWebhookJob;

class PspWebhook extends ProcessWebhookJob
{
    public function handle(): void
    {
        $application = Application::firstWhere('guid', $this->webhookCall->payload['applicationGuid']);

        $application?->update([
            'status' => $this->webhookCall->payload['status'],
            'stage' => $this->webhookCall->payload['stage'],
            'closed_date' => $this->webhookCall->payload['closeDate'] ?? null,
        ]);

        Log::info('PSP Webhook Processed', ['payload' => $this->webhookCall->payload]);
    }
}
