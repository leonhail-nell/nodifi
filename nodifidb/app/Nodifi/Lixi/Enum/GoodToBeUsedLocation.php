<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self onBusinessPremises()
 * @method static self onSite()
 * @method static self onSiteDailyReturn()
 *
 * @method static bool isOnBusinessPremises(int|string $value = null)
 * @method static bool isOnSite(int|string $value = null)
 * @method static bool isOnSiteDailyReturn(int|string $value = null)
 */
class GoodToBeUsedLocation extends Enum
{
    protected static function values(): array
    {
        return [
            'onBusinessPremises' => 'On Business Premises',
            'onSite' => 'On Site',
            'onSiteDailyReturn' => 'On Site Daily Return',
        ];
    }
}
