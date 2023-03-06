<?php

namespace App\Logging;

use Illuminate\Http\Request;
use Illuminate\Log\Logger;

class RequestTraceContextFormatter
{
    public function __construct(
        protected Request $request
    ) {
    }

    public function __invoke(Logger $logger)
    {
        $logger->pushProcessor(function (array $record): array {
            if ($trace = $this->request->header('X-Request-ID')) {
                $record['extra']['trace'] = $trace;
            }

            return $record;
        });
    }
}
