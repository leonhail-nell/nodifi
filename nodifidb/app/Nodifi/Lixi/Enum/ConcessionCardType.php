<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self commonwealthSeniorsHealthCard()
 * @method static self healthCareCard()
 * @method static self pensionerConcessionCard()
 *
 * @method static bool isCommonwealthSeniorsHealthCard(int|string $value = null)
 * @method static bool isHealthCareCard(int|string $value = null)
 * @method static bool isPensionerConcessionCard(int|string $value = null)
 */
class ConcessionCardType extends Enum
{
    protected static function values(): array
    {
        return [
            'commonwealthSeniorsHealthCard' => 'Commonwealth Seniors Health Card',
            'healthCareCard' => 'Health Care Card',
            'pensionerConcessionCard' => 'Pensioner Concession Card',
        ];
    }
}
