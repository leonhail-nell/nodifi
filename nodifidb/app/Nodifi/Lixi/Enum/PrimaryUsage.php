<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self commercial()
 * @method static self industrial()
 * @method static self residential()
 * @method static self rural()
 *
 * @method static self isCommercial(int|string $value = null)
 * @method static self isIndustrial(int|string $value = null)
 * @method static self isResidential(int|string $value = null)
 * @method static self isRural(int|string $value = null)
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
