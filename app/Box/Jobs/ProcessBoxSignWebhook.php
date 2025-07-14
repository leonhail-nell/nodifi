<?php

declare(strict_types=1);

namespace App\Box\Jobs;

use App\Jobs\MarkBidAsSigned;
use App\Jobs\MarkBrokerAcknowledgementAsSigned;
use App\Jobs\MarkPrivacyAsSigned;
use Spatie\WebhookClient\Jobs\ProcessWebhookJob as SpatieProcessWebhookJob;

class ProcessBoxSignWebhook extends SpatieProcessWebhookJob
{
    public function handle()
    {
        $signRequestId = data_get($this->webhookCall->payload, 'additional_info.sign_request_id');

        if (! $signRequestId) {
            return;
        }

        MarkPrivacyAsSigned::dispatch($signRequestId);
        MarkBrokerAcknowledgementAsSigned::dispatch($signRequestId);
        MarkBidAsSigned::dispatch($signRequestId);
    }
}
