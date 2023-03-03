<?php

namespace App\Events;

use App\Models\Application\Application;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SimpleKycRequestSent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public const NAME = 'simplekyc.request';

    public string $eventName;

    public function __construct(
        public Application $application,
        public array $parameters
    ) {
        $this->eventName = static::NAME;
    }
}
