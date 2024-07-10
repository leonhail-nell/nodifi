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

        if (config('logging.datadog.modern') === true) {
            $logger->withContext([
                'trace_id' => \DDTrace\logs_correlation_trace_id(), // @phpstan-ignore-line
                'span_id' => \dd_trace_peek_span_id(), // @phpstan-ignore-line
            ]);
        } else {
            $logger->withContext(Arr::only(current_context(), [ // @phpstan-ignore-line
                'trace_id',
                'span_id',
            ]));
        }
    }
}
