<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self ACT()
 * @method static self NSW()
 * @method static self NT()
 * @method static self QLD()
 * @method static self SA()
 * @method static self TAS()
 * @method static self VIC()
 * @method static self WA()
 *
 * @method static bool isACT(int|string $value = null)
 * @method static bool isNSW(int|string $value = null)
 * @method static bool isNT(int|string $value = null)
 * @method static bool isQLD(int|string $value = null)
 * @method static bool isSA(int|string $value = null)
 * @method static bool isTAS(int|string $value = null)
 * @method static bool isVIC(int|string $value = null)
 * @method static bool isWA(int|string $value = null)
 */
class AuState extends Enum
{
    public function toNodifi(): ?string
    {
        return Arr::get([
            'ACT' => 'Australian Capital Territory',
            'NSW' => 'New South Wales',
            'NT' => 'Northern Territory',
            'QLD' => 'Queensland',
            'SA' => 'South Australia',
            'TAS' => 'Tasmania',
            'VIC' => 'Victoria',
            'WA' => 'Western Australia',
        ], $this->label) ?: $this->value;
    }
}
