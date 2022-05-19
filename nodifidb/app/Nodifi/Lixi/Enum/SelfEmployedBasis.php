<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self casual()
 * @method static self contract()
 * @method static self fullTime()
 * @method static self partTime()
 * @method static self temporary()
 *
 * @method static bool isCasual(int|string $value = null)
 * @method static bool isContract(int|string $value = null)
 * @method static bool isFullTime(int|string $value = null)
 * @method static bool isPartTime(int|string $value = null)
 * @method static bool isTemporary(int|string $value = null)
 */
class SelfEmployedBasis extends Enum
{
    public function toNodifi(): ?string
    {
        return Arr::get([
            'fullTime' => 'Full-Time',
            'partTime' => 'Part-Time',
            'temporary' => 'Casual',
        ], $this->label) ?: $this->value;
    }

    protected static function values(): array
    {
        return [
            'casual' => 'Casual',
            'contract' => 'Contract',
            'fullTime' => 'Full Time',
            'partTime' => 'Part Time',
            'temporary' => 'Temporary',
        ];
    }
}
