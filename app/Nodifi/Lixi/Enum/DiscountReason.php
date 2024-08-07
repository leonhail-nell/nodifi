<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self discountExtension()
 * @method static self other()
 * @method static self otherFinancialInstitutionDiscount()
 * @method static self retentionPricing()
 * @method static bool isDiscountExtension(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isOtherFinancialInstitutionDiscount(int|string $value = null)
 * @method static bool isRetentionPricing(int|string $value = null)
 */
class DiscountReason extends Enum
{
    protected static function values(): array
    {
        return [
            'discountExtension' => 'Discount Extension',
            'other' => 'Other',
            'otherFinancialInstitutionDiscount' => 'Other Financial Institution Discount',
            'retentionPricing' => 'Retention Pricing',
        ];
    }
}
