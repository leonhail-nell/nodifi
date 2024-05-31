<?php

namespace App\Logging;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Log\Logger;
use Illuminate\Support\Arr;
use function DDTrace\current_context; // @phpstan-ignore-line

class DataDogContextFormatter
{
    public function __construct(
        protected Application $application,
    ) {
    }

    public function __invoke(Logger $logger)
    {
        if (! $this->application->environment('production', 'staging', 'review')) {
            return;
        }

        if (! extension_loaded('ddtrace')) {
            return;
        }

        $logger->withContext(Arr::only(current_context(), [ // @phpstan-ignore-line
            'trace_id',
            'span_id',
        ]));
    }
}
