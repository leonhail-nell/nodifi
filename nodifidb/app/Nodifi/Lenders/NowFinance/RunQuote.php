<?php

namespace App\Nodifi\Lenders\NowFinance;

use App\Models\Application\Lender;
use App\Nodifi\Lenders\Requests\LenderQuoteRequest;
use App\Nodifi\Lenders\Requests\NowFinance\RunQuoteRequest;
use App\Nodifi\Lenders\RunQuote as BaseRunQuote;

class RunQuote extends BaseRunQuote
{
    protected function makeRequest(): LenderQuoteRequest
    {
        return RunQuoteRequest::make($this->application);
    }

    protected function lender(): Lender
    {
        return Lender::firstWhere('slug', 'now-finance');
    }
}
