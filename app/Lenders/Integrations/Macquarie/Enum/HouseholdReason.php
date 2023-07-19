<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self livingWithFamily()
 * @method static self seniorCitizen()
 * @method static self preTaxAmount()
 * @method static self ruralResidence()
 * @method static self other()
 * @method static bool isLivingWithFamily(int|string $value = null)
 * @method static bool isSeniorCitizen(int|string $value = null)
 * @method static bool isPreTaxAmount(int|string $value = null)
 * @method static bool isRuralResidence(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 */
class HouseholdReason extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            //
        ];
    }

    public function nodifiEnum(): string
    {
        return '';
    }

    protected static function values(): array
    {
        return [
            'livingWithFamily' => 'LIVING_WITH_FAMILY',
            'seniorCitizen' => 'SENIOR_CITIZEN',
            'preTaxAmount' => 'PRE_TAX_AMOUNT',
            'ruralResidence' => 'RURAL_RESIDENCE',
            'other' => 'OTHER',
        ];
    }
}
