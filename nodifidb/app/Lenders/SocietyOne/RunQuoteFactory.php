<?php

namespace App\Lenders\SocietyOne;

use App\Lenders\SocietyOne\Requests\RunQuoteRequest;
use App\Models\Application\Lender;
use App\Nodifi\Lenders\Requests\LenderQuoteRequest;
use App\Nodifi\Lenders\RunQuote as BaseRunQuote;

class RunQuoteFactory extends BaseRunQuote
{
    protected function makeRequest(): LenderQuoteRequest
    {
        return RunQuoteRequest::make($this->application);
    }

    protected function lender(): Lender
    {
        return Lender::firstWhere('slug', 'society-one');
    }
}
