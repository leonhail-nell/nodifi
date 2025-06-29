<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum\Consumer;

use App\Enums\LivingExpenseType;
use Spatie\Enum\Enum;

/**
 * @method static self additionalVehicleExpenses()
 * @method static self afterPay()
 * @method static self alimonyPayment()
 * @method static self educationLoan()
 * @method static self household()
 * @method static self housing()
 * @method static self investments()
 * @method static self lifeInsurance()
 * @method static self medical()
 * @method static self other()
 * @method static self ownerOccupiedExpenses()
 * @method static self privateSchoolFees()
 * @method static bool isAdditionalVehicleExpenses(int|string $value = null)
 * @method static self isAfterPay(int|string $value = null)
 * @method static bool isAlimonyPayment(int|string $value = null)
 * @method static self isEducationLoan(int|string $value = null)
 * @method static bool isHousehold(int|string $value = null)
 * @method static bool isHousing(int|string $value = null)
 * @method static bool isInvestments(int|string $value = null)
 * @method static bool isLifeInsurance(int|string $value = null)
 * @method static bool isMedical(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isOwnerOccupiedExpenses(int|string $value = null)
 * @method static bool isPrivateSchoolFees(int|string $value = null)
 */
class OtherExpenseType extends Enum
{
    public static function fromFieldNamed(string $field): static
    {
        return [
            'lender_pepper_living_household' => static::household(),
            'lender_pepper_living_additional_vehicle' => static::additionalVehicleExpenses(),
            'lender_pepper_living_owner_occupied' => static::ownerOccupiedExpenses(),
            'lender_pepper_living_investment' => static::investments(),
            'living_family_maintenance' => static::alimonyPayment(),
            'lender_pepper_living_life_insurance' => static::lifeInsurance(),
            'lender_pepper_living_medical' => static::medical(),
            'living_other_living_expenses' => static::other(),
        ][$field] ?? static::other();
    }

    public static function toLivingExpenseTypes(): array
    {
        return [
            self::ownerOccupiedExpenses()->value => [
                LivingExpenseType::OwnerOccupiedPropertyMaintenance,
                LivingExpenseType::OwnerOccupiedCouncilRates,
                LivingExpenseType::BodyCorporateStrataLandTax,
            ],
            self::investments()->value => [
                LivingExpenseType::InvestmentPropertyMaintenance,
                LivingExpenseType::InvestmentPropertyCouncilRates,
            ],
            self::other()->value => [
                LivingExpenseType::PhoneAndInternet,
                LivingExpenseType::PayTvAndStreamingServices,
                LivingExpenseType::OtherInsurance,
                LivingExpenseType::Gambling,
                LivingExpenseType::PetCare,
                LivingExpenseType::OtherGeneralLiving,
            ],
            self::medical()->value => [
                LivingExpenseType::HealthInsurance,
                LivingExpenseType::MedicalAndHealth,
            ],
            self::lifeInsurance()->value => [
                LivingExpenseType::SicknessAccidentIncomeLifeInsurance,
            ],
            self::additionalVehicleExpenses()->value => [
                ...LivingExpenseType::vehicleRunningCosts(),
            ],
            self::household()->value => [
                LivingExpenseType::GroceriesFoodAndAlcohol,
            ],
            self::alimonyPayment()->value => [
                LivingExpenseType::FamilyMaintenance,
            ],
            self::afterPay()->value => [],
        ];
    }

    protected static function values(): array
    {
        return [
            'additionalVehicleExpenses' => 'AdditionalVehicleExpenses',
            'afterPay' => 'AfterPay',
            'alimonyPayment' => 'AlimonyPayment',
            'educationLoan' => 'EducationLoan',
            'household' => 'Household',
            'housing' => 'Housing',
            'investments' => 'Investments',
            'lifeInsurance' => 'LifeInsurance',
            'medical' => 'Medical',
            'other' => 'Other',
            'ownerOccupiedExpenses' => 'OwnerOccupiedExpenses',
            'privateSchoolFees' => 'PrivateSchoolFees',
        ];
    }
}
