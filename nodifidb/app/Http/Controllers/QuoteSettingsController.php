<?php

namespace App\Http\Controllers;

use App\Http\Controllers\JsonApiController;
use App\Nodifi\Services\QuoteService;

class QuoteSettingsController extends JsonApiController
{
    // runs this before the record is created
    protected function created($quoteSetting, $request)
    {
       $this->runQuote('created', $quoteSetting, $request);
    }

    // runs this before the record is created
    protected function updated($quoteSetting, $request)
    {
       $this->runQuote('updated', $quoteSetting, $request);
    }

    private function runQuote($hook, $quoteSetting, $request)
    {
        parent::$hook($quoteSetting, $request);

        $quoteService = new QuoteService([
            'resource' => 'quote-settings',
            'record'   => $quoteSetting,
        ]);
        $quoteService->run();
    }
}