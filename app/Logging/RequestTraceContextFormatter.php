<?php

namespace App\Logging;

use App\Enums\RequestHeader;
use Illuminate\Http\Request;
use Illuminate\Log\Logger;
use Monolog\LogRecord;

class RequestTraceContextFormatter
{
    public function __construct(
        protected Request $request,
    ) {}

    public function __invoke(Logger $logger)
    {
        $logger->pushProcessor(function (LogRecord $record): LogRecord {
            if ($trace = $this->request->header(RequestHeader::RequestId->value)) {
                $record->extra['trace'] = $trace;
            }

            return $record;
        });
    }
}
