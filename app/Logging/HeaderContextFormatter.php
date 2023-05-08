<?php

namespace App\Logging;

use Illuminate\Http\Request;
use Illuminate\Log\Logger;
use Monolog\LogRecord;

class HeaderContextFormatter
{
    public function __construct(
        protected Request $request
    ) {
    }

    public function __invoke(Logger $logger)
    {
        $logger->pushProcessor(function (LogRecord $record): LogRecord {
            $record->headers = $this->request->headers->all();

            return $record;
        });
    }
}
