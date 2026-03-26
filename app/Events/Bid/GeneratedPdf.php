<?php

declare(strict_types=1);

namespace App\Events\Bid;

use App\Models\Application\Application;
use App\Models\Application\Bid;
use Illuminate\Foundation\Events\Dispatchable;

final readonly class GeneratedPdf
{
    use Dispatchable;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(
        public Bid $bid,
        public Application $application,
        public string $eventName,
    ) {}
}
