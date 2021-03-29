<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Api\Proxies\Nodifi\QuoteController;
use App\Http\Controllers\JsonApiController;

class QuoteSettingsController extends JsonApiController
{
    // runs this before the record is created
    protected function reading($quoteSetting, $request)
    {
        $this->runQuote('reading', $quoteSetting, $request);
    }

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
        $runQuote = array_key_exists('run-quote', $request->query());

        if ($runQuote)
        {
            $quoteController = new QuoteController();
            // abort(400, 'NOTE TO DEV: Please add mapping method call in QuoteSettingsController.php');
            $quoteController->runQuoteSetting($quoteSetting);
        }

        parent::$hook($quoteSetting, $request);
    }
}