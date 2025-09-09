<?php

namespace App\Logging;

use Illuminate\Http\Request;
use Illuminate\Log\Logger;
use Monolog\LogRecord;

class TenantContextFormatter
{
    public function __construct(
        protected Request $request,
    ) {}

    public function __invoke(Logger $logger)
    {
        $logger->pushProcessor(function (LogRecord $record): LogRecord {
            $record->extra['user'] = $this->request->user()->id ?? null;

            return $record;
        });
    }
}
