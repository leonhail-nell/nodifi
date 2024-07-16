<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Data\Responses;

use App\Data\Data;
use App\Enums\YesNo;
use App\Models\Application\Liability;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class IndexSplitData extends Data
{
    public function __construct(
        public string $lender,
        public Money $borrowed,
        public Money $owing,
        public Money $monthlyExpense,
        public bool $toBePaidOut,
    ) {
    }

    public static function fromLiability(Liability $liability): self
    {
        return new self(
            lender: $liability->financial_institution_name,
            borrowed: Money::make($liability->amount_financed),
            owing: Money::make($liability->amount_owing),
            monthlyExpense: Money::makeWhen($liability->expenses->first()?->monthly_amount),
            toBePaidOut: YesNo::tryFromNull($liability->to_be_paid_out)?->toBoolean() ?: false,
        );
    }
}
