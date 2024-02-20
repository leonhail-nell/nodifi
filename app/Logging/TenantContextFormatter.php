<?php

namespace App\Logging;

use Illuminate\Http\Request;
use Illuminate\Log\Logger;
use Monolog\LogRecord;
use Stancl\Tenancy\Tenancy;

class TenantContextFormatter
{
    public function __construct(
        protected Request $request,
        protected Tenancy $tenancy,
    ) {
    }

    public function __invoke(Logger $logger)
    {
        $logger->pushProcessor(function (LogRecord $record): LogRecord {
            $record->extra['tenant'] = $this->tenancy->tenant->id ?? null;
            $record->extra['user'] = $this->request->user()->id ?? null;

            return $record;
        });
    }
}
