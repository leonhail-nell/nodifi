<?php

namespace App\Events\Application;

use App\Models\Application\Application;
use Illuminate\Queue\SerializesModels;

class Updated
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
