<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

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
 * @method static bool isAirConditioning(int|string $value = null)
 * @method static bool isCooking(int|string $value = null)
 * @method static bool isGaming(int|string $value = null)
 * @method static bool isGarden(int|string $value = null)
 * @method static bool isKitchen(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isRefrigeration(int|string $value = null)
 * @method static bool isSalon(int|string $value = null)
 * @method static bool isSpa(int|string $value = null)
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
