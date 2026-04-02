<?php

declare(strict_types=1);

namespace App\Ai\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum FinancialAnalysisSection: string
{
    case Profitability = 'profitability';

    case CashFlow = 'cash_flow';

    case FundingAndServicing = 'funding_and_servicing';

    case BusinessValue = 'business_value';

    /** @return view-string */
    public function promptView(): string
    {
        return match ($this) {
            self::Profitability => 'prompts.financial-analysis-commentary.profitability',
            self::CashFlow => 'prompts.financial-analysis-commentary.cash-flow',
            self::FundingAndServicing => 'prompts.financial-analysis-commentary.funding-and-servicing',
            self::BusinessValue => 'prompts.financial-analysis-commentary.business-value',
        };
    }

    public function toLabel(): string
    {
        return match ($this) {
            self::Profitability => 'Profitability',
            self::CashFlow => 'Cash Flow',
            self::FundingAndServicing => 'Funding & Debt Servicing',
            self::BusinessValue => 'Business Value',
        };
    }
}
