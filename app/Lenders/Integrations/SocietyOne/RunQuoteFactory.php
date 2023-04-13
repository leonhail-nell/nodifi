<?php

namespace App\Lenders\Integrations\SocietyOne;

use App\Lenders\Integrations\SocietyOne\Requests\RunQuoteRequest;
use App\Lenders\Requests\LenderQuoteRequest;
use App\Lenders\RunQuote as BaseRunQuote;
use App\Models\Application\Lender;

class RunQuoteFactory extends BaseRunQuote
{
    protected function lender(): ?Lender
    {
        return Lender::firstWhere('slug', 'society-one');
    }

    protected function makeRequest(): LenderQuoteRequest
    {
        return RunQuoteRequest::make($this->application);
    }
}
