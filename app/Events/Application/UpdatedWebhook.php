<?php

namespace App\Events\Application;

use App\Models\Application\Application;
use App\Webhooks\ShouldSendWebhooks;
use Illuminate\Queue\SerializesModels;

class UpdatedWebhook implements ShouldSendWebhooks
{
    use SerializesModels;

    public ?string $eventName;

    public function __construct(
        public Application $application,
        public ?array $data = null,
    ) {
        $this->eventName = $application::EVENTS['updated'] ?? null;
    }
}
