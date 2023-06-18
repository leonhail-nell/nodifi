<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self comprehensive()
 * @method static self gap()
 * @method static self consumerCredit()
 * @method static self other()
 * @method static self warranty()
 * @method static bool isComprehensive(int|string $value = null)
 * @method static bool isGap(int|string $value = null)
 * @method static bool isConsumerCredit(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isWarranty(int|string $value = null)
 */
class InsuranceType extends Enum
{
    protected static function values(): array
    {
        return [
            'consumerCredit' => 'consumer_credit',
        ];
    }
}
