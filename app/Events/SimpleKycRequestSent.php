<?php

declare(strict_types=1);

namespace App\Events;

use App\Models\Application\Application;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SimpleKycRequestSent
{
    use Dispatchable, SerializesModels;

    public const NAME = 'simplekyc.request';

    public string $eventName;

    public function __construct(
        public Application $application,
        public array $parameters,
        public string $skycApplicationId,
        public bool $success,
    ) {
        $this->eventName = static::NAME;
    }
}
