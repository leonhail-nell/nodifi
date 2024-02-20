<?php

namespace App\Events\EventLog;

use App\Models\Application\EventLog;
use App\Webhooks\ShouldSendWebhooks;
use Illuminate\Queue\SerializesModels;

class Created implements ShouldSendWebhooks
{
    use SerializesModels;

    public function __construct(
        public EventLog $eventLog,
        public string $eventName = 'eventlog.created',
    ) {
    }
}
