<?php

namespace App\Events\EventLog;

use App\Models\Application\EventLog;
use Illuminate\Queue\SerializesModels;

class Created
{
    use SerializesModels;

    public function __construct(
        public EventLog $eventLog,
        public string $eventName = 'eventlog.created',
    ) {}
}
