<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self yes()
 * @method static self no()
 * @method static self discharged()
 * @method static bool isYes(int|string $value = null)
 * @method static bool isNo(int|string $value = null)
 * @method static bool isDischarged(int|string $value = null)
 */
class BankruptcyStatus extends Enum
{
    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'yes' => 'Yes',
            'no' => 'No',
            'discharged' => 'Discharged',
        ];
    }
}
