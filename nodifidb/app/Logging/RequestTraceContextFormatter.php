<?php

namespace App\Logging;

use Illuminate\Http\Request;
use Illuminate\Log\Logger;

class RequestTraceContextFormatter
{
    protected Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function __invoke(Logger $logger)
    {
        $logger->pushProcessor(function ($record) {
            if ($trace = $this->request->header('X-Request-ID')) {
                $record['extra']['trace'] = $trace;
            }

            return $record;
        });
    }
}
