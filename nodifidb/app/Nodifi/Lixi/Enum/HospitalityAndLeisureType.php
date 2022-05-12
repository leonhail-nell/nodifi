<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self airConditioning()
 * @method static self cooking()
 * @method static self gaming()
 * @method static self garden()
 * @method static self kitchen()
 * @method static self other()
 * @method static self refrigeration()
 * @method static self salon()
 * @method static self spa()
 *
 * @method static self isAirConditioning(int|string $value = null)
 * @method static self isCooking(int|string $value = null)
 * @method static self isGaming(int|string $value = null)
 * @method static self isGarden(int|string $value = null)
 * @method static self isKitchen(int|string $value = null)
 * @method static self isOther(int|string $value = null)
 * @method static self isRefrigeration(int|string $value = null)
 * @method static self isSalon(int|string $value = null)
 * @method static self isSpa(int|string $value = null)
 */
class HospitalityAndLeisureType extends Enum
{
    protected static function values(): array
    {
        return [
            'airConditioning' => 'Air Conditioning',
            'cooking' => 'Cooking',
            'gaming' => 'Gaming',
            'garden' => 'Garden',
            'kitchen' => 'Kitchen',
            'other' => 'Other',
            'refrigeration' => 'Refrigeration',
            'salon' => 'Salon',
            'spa' => 'Spa',
        ];
    }
}
