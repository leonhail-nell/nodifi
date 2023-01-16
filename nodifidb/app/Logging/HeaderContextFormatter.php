<?php

namespace App\Logging;

use Illuminate\Http\Request;
use Illuminate\Log\Logger;

class HeaderContextFormatter
{
    protected Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function __invoke(Logger $logger)
    {
        $logger->pushProcessor(function ($record) {
            $record['headers'] = $this->request->headers->all();

            return $record;
        });
    }
}
