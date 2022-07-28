<?php

namespace App\Nodifi\Services;

use App\Http\Controllers\Api\Proxies\Nodifi\QuoteController;
use App\Nodifi\Service;
use Illuminate\Support\Facades\App;

class QuoteService extends Service
{
    protected $name = 'quote';

    protected function runService()
    {
        $data = $this->data();
        $meta = $this->meta();

        $resource = $data['resource'];
        $record = $data['record'];

        $quoteController = App::make(QuoteController::class);

        if ($resource == 'applications') {
            $quoteController->runFullApp($record, $meta);
        } elseif ($resource == 'quote-settings') {
            $quoteController->runQuoteSetting($record);
        }
    }
}
