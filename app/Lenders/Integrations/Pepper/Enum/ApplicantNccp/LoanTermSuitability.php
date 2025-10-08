<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum\ApplicantNccp;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\Enum\Enum;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self maximumTimeMinimumRepayment()
 * @method static self termSuitsBudget()
 * @method static self fastRepayment()
 * @method static self sellOrTrade()
 * @method static self other()
 * @method static bool isMaximumTimeMinimumRepayment(int|string $value = null)
 * @method static bool isTermSuitsBudget(int|string $value = null)
 * @method static bool isFastRepayment(int|string $value = null)
 * @method static bool isSellOrTrade(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class LoanTermSuitability extends Enum
{
    use TriesFromNull;

    protected static function values(): array
    {
        return [
            'maximumTimeMinimumRepayment' => 'Want the maximum amount of time with the minimum repayment',
            'termSuitsBudget' => 'Want to be able to pay off the loan over the selected term as it suits my budget',
            'fastRepayment' => 'I want to pay off the loan as quickly as possible (and acknowledge that fees and charges apply for early payout of the loan)',
            'sellOrTrade' => 'I will be looking to sell the car/ trade in at the end of the loan term',
            'other' => 'Other',
        ];
    }
}
