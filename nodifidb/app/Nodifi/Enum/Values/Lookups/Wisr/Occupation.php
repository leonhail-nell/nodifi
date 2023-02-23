<?php

namespace App\Nodifi\Enum\Values\Lookups\Wisr;

use Spatie\Enum\Enum;

/**
 * @method static self administration()
 * @method static self officeWorker()
 * @method static self professional()
 * @method static self sales()
 * @method static self trade()
 * @method static self unskilled()
 * @method static self homeDuties()
 * @method static self other()
 * @method static bool isAdministration(int|string $value = null)
 * @method static bool isOfficeWorker(int|string $value = null)
 * @method static bool isProfessional(int|string $value = null)
 * @method static bool isSales(int|string $value = null)
 * @method static bool isTrade(int|string $value = null)
 * @method static bool isUnskilled(int|string $value = null)
 * @method static bool isHomeDuties(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 */
class Occupation extends Enum
{
    protected static function values(): array
    {
        return [
            'officeWorker' => 'office-worker',
            'homeDuties' => 'home-duties',
        ];
    }
}
