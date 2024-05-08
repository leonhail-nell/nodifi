<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Attributes\WithoutValidation;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class Lending extends Data
{
    #[WithoutValidation]
    public readonly Money $totalExistingLending;

    public function __construct(
        public Money $currentLoans,
        public Money $nonCurrentLoans,
    ) {
        $this->totalExistingLending = $currentLoans->add($nonCurrentLoans);
    }

    public function aggregate(?Lending $lending): static
    {
        if (! $lending) {
            return $this;
        }

        return new static(
            currentLoans: $this->currentLoans->add($lending->currentLoans),
            nonCurrentLoans: $this->nonCurrentLoans->add($lending->nonCurrentLoans),
        );
    }
}
