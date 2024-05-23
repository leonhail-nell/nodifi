<?php

declare(strict_types=1);

namespace App\Box\Jobs;

use App\Jobs\MarkPrivacyAsSigned;
use App\Tenant;
use Spatie\WebhookClient\Jobs\ProcessWebhookJob as SpatieProcessWebhookJob;

class ProcessBoxSignWebhook extends SpatieProcessWebhookJob
{
    public function handle()
    {
        $signRequestId = (int) data_get($this->webhookCall->payload, 'additional_info.sign_request_id');

        Tenant::each(fn (Tenant $tenant) => $tenant->run(fn () => MarkPrivacyAsSigned::dispatch($signRequestId)));
    }
}
