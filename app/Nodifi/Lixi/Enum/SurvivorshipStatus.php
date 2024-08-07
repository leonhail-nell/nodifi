<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self withNoSurvivorship()
 * @method static self withNoSurvivorshipMixedTenancies()
 * @method static self withNoSurvivorshipToALesserNumber()
 * @method static bool isWithNoSurvivorship(int|string $value = null)
 * @method static bool isWithNoSurvivorshipMixedTenancies(int|string $value = null)
 * @method static bool isWithNoSurvivorshipToALesserNumber(int|string $value = null)
 */
class SurvivorshipStatus extends Enum
{
    protected static function values(): array
    {
        return [
            'withNoSurvivorship' => 'With No Survivorship',
            'withNoSurvivorshipMixedTenancies' => 'With No Survivorship Mixed Tenancies',
            'withNoSurvivorshipToALesserNumber' => 'With No Survivorship to a Lesser Number',
        ];
    }
}
