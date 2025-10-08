<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum\ApplicantNccp;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\Enum\Enum;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self competitiveInterestRate()
 * @method static self service()
 * @method static self brokerRecommendation()
 * @method static self additionalRepayments()
 * @method static self earlyRepayment()
 * @method static self baloonRepayment()
 * @method static bool isCompetitiveInterestRate(int|string $value = null)
 * @method static bool isService(int|string $value = null)
 * @method static bool isBrokerRecommendation(int|string $value = null)
 * @method static bool isAdditionalRepayments(int|string $value = null)
 * @method static bool isEarlyRepayment(int|string $value = null)
 * @method static bool isBaloonRepayment(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class LoanRequirement extends Enum
{
    use TriesFromNull;

    protected static function values(): array
    {
        return [
            'competitiveInterestRate' => 'Competitive Interest Rate',
            'service' => 'Service',
            'brokerRecommendation' => 'Broker Recommendation',
            'additionalRepayments' => 'I can make additional repayments at no cost',
            'earlyRepayment' => 'I can repay the loan early (fees & charges apply)',
            'baloonRepayment' => 'A balloon repayment',
        ];
    }
}
