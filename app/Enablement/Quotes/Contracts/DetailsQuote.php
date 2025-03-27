<?php

declare(strict_types=1);

namespace App\Enablement\Quotes\Contracts;

use App\Nodifi\Enum\Values\Frequency;

interface DetailsQuote
{
    public function quoteName(): string;

    public function productType(): string;

    public function balloonAmount(): ?float;

    public function loanAmount(): ?float;

    public function loanTerm(): ?int;

    public function loanFrequency(): ?Frequency;
}
