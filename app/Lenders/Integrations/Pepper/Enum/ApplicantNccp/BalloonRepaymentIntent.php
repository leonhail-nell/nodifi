<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum\ApplicantNccp;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\Enum\Enum;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self payout()
 * @method static self refinance()
 * @method static self sell()
 * @method static self tradeIn()
 * @method static bool isPayout(int|string $value = null)
 * @method static bool isRefinance(int|string $value = null)
 * @method static bool isSell(int|string $value = null)
 * @method static bool isTradeIn(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class BalloonRepaymentIntent extends Enum
{
    use TriesFromNull;

    protected static function values(): array
    {
        return [
            'payout' => 'Payout',
            'refinance' => 'Refinance the loan',
            'sell' => 'Sell the asset',
            'tradeIn' => 'Trade in for a new vehicle',
        ];
    }
}
