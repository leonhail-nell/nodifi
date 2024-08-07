<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self deFacto()
 * @method static self divorced()
 * @method static self married()
 * @method static self separated()
 * @method static self single()
 * @method static self unknown()
 * @method static self widowed()
 * @method static bool isDeFacto(int|string $value = null)
 * @method static bool isDivorced(int|string $value = null)
 * @method static bool isMarried(int|string $value = null)
 * @method static bool isSeparated(int|string $value = null)
 * @method static bool isSingle(int|string $value = null)
 * @method static bool isUnknown(int|string $value = null)
 * @method static bool isWidowed(int|string $value = null)
 */
class MaritalStatus extends Enum
{
    protected static function values(): array
    {
        return [
            'deFacto' => 'De Facto',
            'divorced' => 'Divorced',
            'married' => 'Married',
            'separated' => 'Separated',
            'single' => 'Single',
            'unknown' => 'Unknown',
            'widowed' => 'Widowed',
        ];
    }

    public function toNodifi(): ?string
    {
        return [
            'deFacto' => 'DeFacto',
            'divorced' => 'Single',
            'separated' => 'Single',
            'unknown' => 'Single',
            'widowed' => 'Single',
        ][$this->label] ?? $this->value;
    }
}
