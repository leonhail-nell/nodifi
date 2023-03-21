<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self new()
 * @method static self used()
 * @method static self demo()
 * @method static bool isNew(int|string $value = null)
 * @method static bool isUsed(int|string $value = null)
 * @method static bool isDemo(int|string $value = null)
 */
class AssetClass extends Enum
{
    protected static function values(): array
    {
        return [
            'new' => 'New',
            'used' => 'Used',
            'demo' => 'Demo',
        ];
    }
}
