<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum\ApplicantNccp;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\Enum\Enum;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self reduceRepayments()
 * @method static self lowerInterestRate()
 * @method static self dissatisfiedWithExisting()
 * @method static self endOfOrExtending()
 * @method static self other()
 * @method static bool isReduceRepayments(int|string $value = null)
 * @method static bool isLowerInterestRate(int|string $value = null)
 * @method static bool isDissatisfiedWithExisting(int|string $value = null)
 * @method static bool isEndOfOrExtending(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class RefinancePurpose extends Enum
{
    use TriesFromNull;

    protected static function values(): array
    {
        return [
            'reduceRepayments' => 'Reduced Repayments',
            'lowerInterestRate' => 'Lower Interest Rate',
            'dissatisfiedWithExisting' => 'Dissatisfied with other lender',
            'endOfOrExtending' => 'End of current loan term and wanting to extend loan term',
            'other' => 'Other',
        ];
    }
}
