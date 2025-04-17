<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Data\Responses;

use App\Data\Data;
use App\Enums\Kind;
use App\Enums\YesNo;
use App\Models\Application\Liability;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class LiabilityFormData extends Data
{
    public function __construct(
        public string $id,
        public Kinds\Liability $kind,
        public string $description,
        public ?Money $amountOwing,
        public ?Money $amountFinanced,
        public ?Money $creditLimit,
        public ?FinancialInstitution $financialInstitution,
        public string $otherInstitution,
        public bool $toBePaidOut,
        public ?Money $paymentAmount,
        public ?Frequency $paymentFrequency,
        /** @var array<string> $assignedTo */
        public array $assignedTo,
        public Kind $assignedToKind,
    ) {}

    public static function fromLiability(Liability $liability): self
    {
        return new self(
            id: $liability->id,
            kind: Kinds\Liability::from($liability->kind_id),
            description: $liability->description_other ?: '',
            amountOwing: Money::makeWhen($liability->amount_owing),
            amountFinanced: Money::makeWhen($liability->amount_financed),
            creditLimit: Money::makeWhen($liability->credit_limit),
            financialInstitution: FinancialInstitution::whenFilled($liability->financial_institution),
            otherInstitution: $liability->other_institution ?: '',
            toBePaidOut: YesNo::tryFromNull($liability->to_be_paid_out)?->toBoolean() ?: false,
            paymentAmount: Money::makeWhen($liability->expenses->first()?->payment_amount),
            paymentFrequency: Frequency::whenFilled($liability->expenses->first()?->payment_frequency),
            assignedTo: $liability->isForPeople()
                ? $liability->people->pluck('id')->all()
                : $liability->businesses->pluck('id')->all(),
            assignedToKind: $liability->isForPeople()
                ? Kind::Person
                : Kind::Business
        );
    }
}
