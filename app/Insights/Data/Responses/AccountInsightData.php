<?php

declare(strict_types=1);

namespace App\Insights\Data\Responses;

use App\Insights\Data\AccountInsight;
use App\Insights\Enums\InsightType;
use App\Nodifi\Enum\Kinds\Liability;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class AccountInsightData extends InsightTypeData
{
    public function __construct(
        public Liability $liability,
        public FinancialInstitution $financialInstitution,
        public Money $amount,
    ) {
        parent::__construct(InsightType::Account);
    }

    public static function fromAccountInsight(AccountInsight $accountInsight): self
    {
        return new self(
            liability: $accountInsight->liability,
            financialInstitution: $accountInsight->financialInstitution,
            amount: $accountInsight->amount,
        );
    }
}
