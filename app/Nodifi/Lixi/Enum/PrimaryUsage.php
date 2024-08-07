<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self commercial()
 * @method static self industrial()
 * @method static self residential()
 * @method static self rural()
 * @method static bool isCommercial(int|string $value = null)
 * @method static bool isIndustrial(int|string $value = null)
 * @method static bool isResidential(int|string $value = null)
 * @method static bool isRural(int|string $value = null)
 */
class PrimaryUsage extends Enum
{
    protected static function values(): array
    {
        return [
            'commercial' => 'Commercial',
            'industrial' => 'Industrial',
            'residential' => 'Residential',
            'rural' => 'Rural',
        ];
    }
}
