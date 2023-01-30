<?php

namespace App\Logging;

use function DDTrace\current_context;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Log\Logger;
use Illuminate\Support\Arr;

class DataDogContextFormatter
{
    protected Application $application;

    public function __construct(Application $application)
    {
        $this->application = $application;
    }

    public function __invoke(Logger $logger)
    {
        if (! $this->application->environment('production', 'staging')) {
            return;
        }

        if (! extension_loaded('ddtrace')) {
            return;
        }

        $logger->pushProcessor(function ($record) {
            /**
             * @psalm-suppress UndefinedFunction
             */
            $record['dd'] = Arr::only(current_context(), [
                'trace_id',
                'span_id',
            ]);

            return $record;
        });
    }
}
