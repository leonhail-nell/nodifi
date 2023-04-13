<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum\ApplicantNccp;

use Spatie\Enum\Enum;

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
class LoanRequirement extends Enum
{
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
