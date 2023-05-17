<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self noImpact()
 * @method static self reducedIncome()
 * @method static self reducedHours()
 * @method static self reducedRentalIncome()
 * @method static self stoodDown()
 * @method static self madeRedundant()
 * @method static self partnerDependantImpacted()
 * @method static bool isNoImpact(int|string $value = null)
 * @method static bool isReducedIncome(int|string $value = null)
 * @method static bool isReducedHours(int|string $value = null)
 * @method static bool isReducedRentalIncome(int|string $value = null)
 * @method static bool isStoodDown(int|string $value = null)
 * @method static bool isMadeRedundant(int|string $value = null)
 * @method static bool isPartnerDependantImpacted(int|string $value = null)
 */
class CovidImpact extends Enum
{
    /**
     * @return array<string, string>
     */
    protected static function labels(): array
    {
        return static::values();
    }

    protected static function values(): array
    {
        return [
            'noImpact' => 'no impact',
            'reducedIncome' => 'reduced income',
            'reducedHours' => 'reduced hours',
            'reducedRentalIncome' => 'reduced rental income',
            'stoodDown' => 'stood down',
            'madeRedundant' => 'made redundant',
            'partnerDependantImpacted' => 'partner/dependant impacted',
        ];
    }
}
