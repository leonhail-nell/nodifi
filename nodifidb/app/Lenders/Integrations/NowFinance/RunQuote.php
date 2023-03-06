<?php

namespace App\Lenders\Integrations\NowFinance;

use App\Lenders\Integrations\NowFinance\Requests\RunQuoteRequest;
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
        return Lender::firstWhere('slug', 'now-finance');
    }
}
