<?php

namespace App\Nodifi\Lenders\SocietyOne;

use App\Models\Application\Lender;
use App\Nodifi\Lenders\Requests\LenderQuoteRequest;
use App\Nodifi\Lenders\Requests\SocietyOne\RunQuoteRequest;
use App\Nodifi\Lenders\RunQuote as BaseRunQuote;

class RunQuote extends BaseRunQuote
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
