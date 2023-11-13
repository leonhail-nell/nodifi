<?php

declare(strict_types=1);

namespace App\Box\Jobs;

use App\Models\Application\PrivacyDisclosure;
use Illuminate\Support\Facades\Date;
use Spatie\WebhookClient\Jobs\ProcessWebhookJob as SpatieProcessWebhookJob;

class ProcessBoxSignWebhook extends SpatieProcessWebhookJob
{
    public function handle()
    {
        $signRequestId = data_get($this->webhookCall->payload, 'additional_info.sign_request_id');

        PrivacyDisclosure::firstWhere('document_id', $signRequestId)->update(['signed_at' => Date::now()]);
    }
}
