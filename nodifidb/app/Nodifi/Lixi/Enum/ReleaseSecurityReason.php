<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self debtReduction()
 * @method static self dissolvingPartnership()
 * @method static self noLongerRequired()
 * @method static self refinancingWithAnotherLender()
 * @method static self saleOfProperty()
 *
 * @method static bool isDebtReduction(int|string $value = null)
 * @method static bool isDissolvingPartnership(int|string $value = null)
 * @method static bool isNoLongerRequired(int|string $value = null)
 * @method static bool isRefinancingWithAnotherLender(int|string $value = null)
 * @method static bool isSaleOfProperty(int|string $value = null)
 */
class ReleaseSecurityReason extends Enum
{
    protected static function values(): array
    {
        return [
            'debtReduction' => 'Debt Reduction',
            'dissolvingPartnership' => 'Dissolving Partnership',
            'noLongerRequired' => 'No Longer Required',
            'refinancingWithAnotherLender' => 'Refinancing with Another Lender',
            'saleOfProperty' => 'Sale of Property',
        ];
    }
}
