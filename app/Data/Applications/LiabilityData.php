<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Data\KindData;
use App\Data\MoneyData;
use App\Enums\YesNo;
use App\Models\Application\Liability;
use App\Nodifi\Enum\Values\FinancialInstitution;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class LiabilityData extends Data
{
    public function __construct(
        public string $id,
        public ?KindData $kind,
        public ?MoneyData $amountFinanced,
        public ?MoneyData $amountOwing,
        public ?MoneyData $creditLimit,
        public ?FinancialInstitution $financialInstitution,
        public string $otherInstitution,
        public bool $toBePaidOut,
        public MoneyData $monthlyExpense,
    ) {
    }

    public static function fromLiability(Liability $liability): LiabilityData
    {
        return new self(
            $liability->id,
            KindData::tryFrom($liability->kind),
            MoneyData::from($liability->amount_financed),
            MoneyData::from($liability->amount_owing),
            MoneyData::from($liability->credit_limit),
            FinancialInstitution::tryFrom($liability->financial_institution),
            $liability->other_institution ?: '',
            YesNo::from($liability->to_be_paid_out ?: YesNo::Yes->value)->toBoolean(),
            MoneyData::from($liability->monthlyExpensePayment()),
        );
    }
}
