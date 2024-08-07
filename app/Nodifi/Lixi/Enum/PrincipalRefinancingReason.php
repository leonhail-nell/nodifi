<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self businessPurpose()
 * @method static self consolidatingOrRestructuringFinances()
 * @method static self convenienceFlexibility()
 * @method static self dissatisfactionWithServiceAtCurrentLender()
 * @method static self moreCompetitivePricing()
 * @method static self specificProductOrFeature()
 * @method static bool isBusinessPurpose(int|string $value = null)
 * @method static bool isConsolidatingOrRestructuringFinances(int|string $value = null)
 * @method static bool isConvenienceFlexibility(int|string $value = null)
 * @method static bool isDissatisfactionWithServiceAtCurrentLender(int|string $value = null)
 * @method static bool isMoreCompetitivePricing(int|string $value = null)
 * @method static bool isSpecificProductOrFeature(int|string $value = null)
 */
class PrincipalRefinancingReason extends Enum
{
    protected static function values(): array
    {
        return [
            'businessPurpose' => 'Business Purpose',
            'consolidatingOrRestructuringFinances' => 'Consolidating or Restructuring Finances',
            'convenienceFlexibility' => 'Convenience / Flexibility',
            'dissatisfactionWithServiceAtCurrentLender' => 'Dissatisfaction with Service at Current Lender',
            'moreCompetitivePricing' => 'More Competitive Pricing',
            'specificProductOrFeature' => 'Specific Product or Feature',
        ];
    }
}
