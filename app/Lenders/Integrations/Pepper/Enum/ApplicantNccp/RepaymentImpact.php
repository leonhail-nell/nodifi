<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum\ApplicantNccp;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\Enum\Enum;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self endOfEmployment()
 * @method static self leavingEmployment()
 * @method static self increasedDebtRepayment()
 * @method static self largeExpenditure()
 * @method static self medical()
 * @method static self extendedUnpaidLeave()
 * @method static self changeToFamilySituation()
 * @method static self retirement()
 * @method static self buyingHouse()
 * @method static self other()
 * @method static bool isEndOfEmployment(int|string $value = null)
 * @method static bool isLeavingEmployment(int|string $value = null)
 * @method static bool isIncreasedDebtRepayment(int|string $value = null)
 * @method static bool isLargeExpenditure(int|string $value = null)
 * @method static bool isMedical(int|string $value = null)
 * @method static bool isExtendedUnpaidLeave(int|string $value = null)
 * @method static bool isChangeToFamilySituation(int|string $value = null)
 * @method static bool isRetirement(int|string $value = null)
 * @method static bool isBuyingHouse(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class RepaymentImpact extends Enum
{
    use TriesFromNull;

    protected static function values(): array
    {
        return [
            'endOfEmployment' => 'End of employment contract/ loss of employment',
            'leavingEmployment' => 'Leaving employment',
            'increasedDebtRepayment' => 'Increased debt repayment for a new/ existing loan',
            'largeExpenditure' => 'Large expenditure',
            'medical' => 'Medical treatment/ illness',
            'extendedUnpaidLeave' => 'Extended unpaid leave (e.g. study or parental leave)',
            'changeToFamilySituation' => 'Change to family situation',
            'retirement' => 'Retirement',
            'buyingHouse' => 'Buying a house',
            'other' => 'Other (please give details along with management strategy)',
        ];
    }
}
