<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Enum;

use App\Nodifi\Enum\Values\Country;
use Spatie\Enum\Enum;

/**
 * @method static self citizen()
 * @method static self visa()
 * @method static bool isCitizen(int|string $value = null)
 * @method static bool isVisa(int|string $value = null)
 */
class ResidencyStatus extends Enum
{
    public static function citizenship(string $country): self
    {
        return Country::from($country)->equals(Country::australia()) ? self::citizen() : self::visa();
    }
}
