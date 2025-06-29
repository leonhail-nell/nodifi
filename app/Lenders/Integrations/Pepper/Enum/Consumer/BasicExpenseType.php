<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum\Consumer;

use App\Enums\LivingExpenseType;
use Spatie\Enum\Enum;

/**
 * @method static self basic()
 * @method static self clothing()
 * @method static self entertainment()
 * @method static self fees()
 * @method static self homeInsurance()
 * @method static self travel()
 * @method static self utilities()
 * @method static self vehicleInsurance()
 * @method static bool isBasic(int|string $value = null)
 * @method static bool isClothing(int|string $value = null)
 * @method static bool isEntertainment(int|string $value = null)
 * @method static bool isFees(int|string $value = null)
 * @method static bool isHomeInsurance(int|string $value = null)
 * @method static bool isTravel(int|string $value = null)
 * @method static bool isUtilities(int|string $value = null)
 * @method static bool isVehicleInsurance(int|string $value = null)
 */
class BasicExpenseType extends Enum
{
    public static function fromFieldNamed(string $field): static
    {
        return [
            'lender_pepper_living_basic' => static::basic(),
            'living_lifestyle' => static::basic(),
            'lender_pepper_living_clothing' => static::clothing(),
            'lender_pepper_living_travel' => static::travel(),
            'lender_pepper_living_utilities' => static::utilities(),
            'living_utilities_and_rates' => static::utilities(),
            'living_tv_and_communications' => static::entertainment(),
            'living_child_care_fees' => static::fees(),
            'living_education' => static::fees(),
            'lender_pepper_living_home_insurance' => static::homeInsurance(),
            'lender_pepper_living_vehicle_insurance' => static::vehicleInsurance(),
        ][$field] ?? static::basic();
    }

    public static function toLivingExpenseTypes(): array
    {
        return [
            self::basic()->value => [
                LivingExpenseType::RecreationAndEntertainment,
            ],
            self::clothing()->value => [
                LivingExpenseType::ClothingAndPersonalCare,
            ],
            self::utilities()->value => [
                LivingExpenseType::Electricity,
                LivingExpenseType::Gas,
                LivingExpenseType::Water,
            ],
            self::homeInsurance()->value => [
                LivingExpenseType::HomeAndContentsInsurance,
            ],
            self::vehicleInsurance()->value => [
                LivingExpenseType::MotorVehicleInsurance,
                LivingExpenseType::OtherVehicleInsurance,
            ],
            self::travel()->value => [
                LivingExpenseType::HolidaysAndTravel,
                LivingExpenseType::PublicTransportAndParking,
            ],
            self::fees()->value => [
                LivingExpenseType::EarlyChildhoodEducation,
                LivingExpenseType::PublicSchooling,
                LivingExpenseType::HigherEducationAndCourses,
            ],
            self::entertainment()->value => [],
        ];
    }

    protected static function values(): array
    {
        return [
            'basic' => 'Basic',
            'clothing' => 'Clothing',
            'entertainment' => 'Entertainment',
            'fees' => 'Fees',
            'homeInsurance' => 'HomeInsurance',
            'travel' => 'Travel',
            'utilities' => 'Utilities',
            'vehicleInsurance' => 'VehicleInsurance',
        ];
    }
}
