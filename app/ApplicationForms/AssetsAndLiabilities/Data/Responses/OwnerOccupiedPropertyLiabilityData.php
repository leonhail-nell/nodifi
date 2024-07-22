<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Data\Responses;

use App\Data\Data;
use App\Enums\YesNo;
use App\Models\Application\Liability;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class OwnerOccupiedPropertyLiabilityData extends Data
{
    public function __construct(
        public string $id,
        public string $kind,
        public ?Money $amountOwing,
        public ?Money $amountFinanced,
        public ?FinancialInstitution $financialInstitution,
        public string $otherInstitution,
        public bool $toBePaidOut,
        public ?Money $paymentAmount,
        public ?Frequency $paymentFrequency,
    ) {}

    public static function fromLiability(Liability $liability): self
    {
        return new self(
            id: $liability->id,
            kind: (string) Kinds\Liability::from($liability->kind_id),
            amountOwing: Money::makeWhen($liability->amount_owing),
            amountFinanced: Money::makeWhen($liability->amount_financed),
            financialInstitution: FinancialInstitution::whenFilled($liability->financial_institution),
            otherInstitution: $liability->other_institution ?: '',
            toBePaidOut: YesNo::tryFromNull($liability->to_be_paid_out)?->toBoolean() ?: false,
            paymentAmount: Money::makeWhen($liability->expenses->first()?->payment_amount),
            paymentFrequency: Frequency::whenFilled($liability->expenses->first()?->payment_frequency),
        );
    }
}
