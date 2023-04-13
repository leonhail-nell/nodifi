<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self accept()
 * @method static self reject()
 * @method static bool isAccept(int|string $value = null)
 * @method static bool isReject(int|string $value = null)
 */
class EquifaxIdMatrixIndicator extends Enum
{
    /**
     * @return array<string, string>
     */
    protected static function labels(): array
    {
        return static::values();
    }

    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'accept' => 'ACCEPT',
            'reject' => 'REJECT',
        ];
    }
}
