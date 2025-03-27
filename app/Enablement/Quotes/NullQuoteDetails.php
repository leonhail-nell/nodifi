<?php

declare(strict_types=1);

namespace App\Enablement\Quotes;

use App\Enablement\Quotes\Contracts\DetailsQuote;
use App\Nodifi\Enum\Values\Frequency;

class NullQuoteDetails implements DetailsQuote
{
    public function quoteName(): string
    {
        return '';
    }

    public function productType(): string
    {
        return '';
    }

    public function balloonAmount(): ?float
    {
        return null;
    }

    public function loanAmount(): ?float
    {
        return null;
    }

    public function loanTerm(): ?int
    {
        return null;
    }

    public function loanFrequency(): ?Frequency
    {
        return null;
    }

    public function lenderName(): string
    {
        return '';
    }
}
