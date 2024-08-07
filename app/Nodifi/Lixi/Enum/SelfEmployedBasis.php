<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self casual()
 * @method static self contract()
 * @method static self fullTime()
 * @method static self partTime()
 * @method static self temporary()
 * @method static bool isCasual(int|string $value = null)
 * @method static bool isContract(int|string $value = null)
 * @method static bool isFullTime(int|string $value = null)
 * @method static bool isPartTime(int|string $value = null)
 * @method static bool isTemporary(int|string $value = null)
 */
class SelfEmployedBasis extends Enum
{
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

    public function toNodifi(): ?string
    {
        return [
            'fullTime' => 'Full-Time',
            'partTime' => 'Part-Time',
            'temporary' => 'Casual',
        ][$this->label] ?? $this->value;
    }
}
