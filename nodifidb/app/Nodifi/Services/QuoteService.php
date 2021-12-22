<?php

namespace App\Nodifi\Services;

use App\Http\Controllers\Api\Proxies\Nodifi\QuoteController;
use App\Nodifi\Service;

class QuoteService extends Service
{
    protected $name = 'quote';

    protected function runService()
    {
        $data = $this->data();
        $meta = $this->meta();

        $resource = $data['resource'];
        $record = $data['record'];

        $quoteController = new QuoteController();

        if ($resource == 'applications') {
            $quoteController->runFullApp($record, $meta);
        }
        else if($resource == 'quote-settings') {
            $quoteController->runQuoteSetting($record);
        }
    }
}