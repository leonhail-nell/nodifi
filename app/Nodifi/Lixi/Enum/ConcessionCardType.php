<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self commonwealthSeniorsHealthCard()
 * @method static self healthCareCard()
 * @method static self pensionerConcessionCard()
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
