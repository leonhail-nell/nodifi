<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self casual()
 * @method static self commissionOnly()
 * @method static self contract()
 * @method static self fullTime()
 * @method static self partTime()
 * @method static self seasonal()
 * @method static self temporary()
 * @method static bool isCasual(int|string $value = null)
 * @method static bool isCommissionOnly(int|string $value = null)
 * @method static bool isContract(int|string $value = null)
 * @method static bool isFullTime(int|string $value = null)
 * @method static bool isPartTime(int|string $value = null)
 * @method static bool isSeasonal(int|string $value = null)
 * @method static bool isTemporary(int|string $value = null)
 */
class PaygBasis extends Enum
{
    protected static function values(): array
    {
        return [
            'casual' => 'Casual',
            'commissionOnly' => 'Commission Only',
            'contract' => 'Contract',
            'fullTime' => 'Full Time',
            'partTime' => 'Part Time',
            'seasonal' => 'Seasonal',
            'temporary' => 'Temporary',
        ];
    }

    public function toNodifi(): ?string
    {
        return [
            'commissionOnly' => 'Other Income',
            'fullTime' => 'Full-Time',
            'partTime' => 'Part-Time',
            'seasonal' => 'Casual',
            'temporary' => 'Casual',
        ][$this->label] ?? $this->value;
    }
}
