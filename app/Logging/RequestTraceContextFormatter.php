<?php

namespace App\Logging;

use Illuminate\Http\Request;
use Illuminate\Log\Logger;
use Monolog\LogRecord;

class RequestTraceContextFormatter
{
    public function __construct(
        protected Request $request
    ) {
    }

    public function __invoke(Logger $logger)
    {
        $logger->pushProcessor(function (LogRecord $record): LogRecord {
            if ($trace = $this->request->header('X-Request-ID')) {
                $record->extra['extra']['trace'] = $trace;
            }

            return $record;
        });
    }
}
