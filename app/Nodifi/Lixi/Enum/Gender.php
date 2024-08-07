<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self female()
 * @method static self male()
 * @method static self nonbinary()
 * @method static self undisclosed()
 * @method static bool isFemale(int|string $value = null)
 * @method static bool isMale(int|string $value = null)
 * @method static bool isNonbinary(int|string $value = null)
 * @method static bool isUndisclosed(int|string $value = null)
 */
class Gender extends Enum
{
    protected static function values(): array
    {
        return [
            'female' => 'Female',
            'male' => 'Male',
            'nonBinary' => 'Non-binary',
            'undisclosed' => 'Undisclosed',
        ];
    }

    public function toNodifi(): ?string
    {
        return [
            'nonBinary' => 'Other',
            'undisclosed' => 'Other',
        ][$this->label] ?? $this->value;
    }
}
