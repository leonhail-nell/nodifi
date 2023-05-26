<?php

namespace App\Lenders\Integrations\MoneyPlace;

use App\Lenders\Integrations\MoneyPlace\Requests\RunQuoteRequest;
use App\Lenders\Requests\LenderQuoteRequest;
use App\Lenders\RunQuote as BaseRunQuote;
use App\Models\Application\Lender;

class RunQuote extends BaseRunQuote
{
    protected function makeRequest(): LenderQuoteRequest
    {
        return RunQuoteRequest::make($this->application);
    }

    protected function lender(): ?Lender
    {
        return Lender::firstWhere('slug', 'money-place');
    }
}
