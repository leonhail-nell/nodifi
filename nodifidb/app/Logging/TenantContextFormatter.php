<?php

namespace App\Logging;

use Illuminate\Http\Request;
use Illuminate\Log\Logger;

class TenantContextFormatter
{
    protected Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function __invoke(Logger $logger)
    {
        $logger->pushProcessor(function ($record) {
            $record['extra']['tenant'] = tenant()->id ?? null;
            $record['extra']['user'] = $this->request->user()->id ?? null;

            return $record;
        });
    }
}
