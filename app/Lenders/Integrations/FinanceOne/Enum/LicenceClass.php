<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self generalBoating()
 * @method static self personalWatercraft()
 * @method static bool isGeneralBoating(int|string $value = null)
 * @method static bool isPersonalWatercraft(int|string $value = null)
 */
class LicenceClass extends Enum
{
    /**
     * @return array<string, string>
     */
    protected static function labels(): array
    {
        return array_map('strval', static::values());
    }

    protected static function values(): array
    {
        return [
            'generalBoating' => 'general_boating',
            'personalWatercraft' => 'personal_watercraft',
        ];
    }
}
