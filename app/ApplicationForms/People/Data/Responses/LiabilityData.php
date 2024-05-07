<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Data\Responses;

use App\Data\Data;
use App\Models\Application\Liability;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class LiabilityData extends Data
{
    public function __construct(
        public ?FinancialInstitution $financialInstitution,
        public string $otherInstitution,
        public Money $amountOwing,
        public Money $amountFinanced,
    ) {
    }

    public static function fromLiability(Liability $liability): self
    {
        return new static(
            financialInstitution: FinancialInstitution::whenFilled($liability->financial_institution),
            otherInstitution: $liability->other_institution ?: '',
            amountOwing: Money::make($liability->amount_owing),
            amountFinanced: Money::make($liability->amount_financed)
        );
    }
}
