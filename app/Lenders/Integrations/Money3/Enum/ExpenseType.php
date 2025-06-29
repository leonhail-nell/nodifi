<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\Enum;

use App\Enums\LivingExpenseType;
use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Expense as NodifiExpense;
use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self carLoan()
 * @method static self childCare()
 * @method static self childSpouseMaintenance()
 * @method static self creditCards()
 * @method static self foodAndEntertainment()
 * @method static self gambling()
 * @method static self healthInsurance()
 * @method static self homeAndUtility()
 * @method static self insurance()
 * @method static self lifeInsurance()
 * @method static self mortgageRent()
 * @method static self otherExpenses()
 * @method static self otherLoans()
 * @method static self personalExpenses()
 * @method static self personalLoan()
 * @method static self rates()
 * @method static self rentals()
 * @method static self smallLoans()
 * @method static self travelExpenses()
 * @method static bool isCarLoan(int|string $value = null)
 * @method static bool isChildCare(int|string $value = null)
 * @method static bool isChildspouseMaintenance(int|string $value = null)
 * @method static bool isCreditCards(int|string $value = null)
 * @method static bool isFoodAndEntertainment(int|string $value = null)
 * @method static bool isGambling(int|string $value = null)
 * @method static bool isHealthInsurance(int|string $value = null)
 * @method static bool isHomeAndUtility(int|string $value = null)
 * @method static bool isInsurance(int|string $value = null)
 * @method static bool isLifeInsurance(int|string $value = null)
 * @method static bool isMortgagerent(int|string $value = null)
 * @method static bool isOtherExpenses(int|string $value = null)
 * @method static bool isOtherLoans(int|string $value = null)
 * @method static bool isPersonalExpenses(int|string $value = null)
 * @method static bool isPersonalLoan(int|string $value = null)
 * @method static bool isRates(int|string $value = null)
 * @method static bool isRentals(int|string $value = null)
 * @method static bool isSmallLoans(int|string $value = null)
 * @method static bool isTravelExpenses(int|string $value = null)
 */
class ExpenseType extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiExpense::boarder()->value => static::mortgageRent()->value,
            NodifiExpense::employerProvided()->value => static::mortgageRent()->value,
            NodifiExpense::livingWithParents()->value => static::mortgageRent()->value,
            NodifiExpense::mortgageOwnerOccupied()->value => static::mortgageRent()->value,
            NodifiExpense::renterAgent()->value => static::mortgageRent()->value,
            NodifiExpense::renterPrivate()->value => static::mortgageRent()->value,
            NodifiExpense::creditCard()->value => static::creditCards()->value,
            NodifiExpense::fuelCard()->value => static::creditCards()->value,
            NodifiExpense::lineOfCreditUnsecured()->value => static::creditCards()->value,
            NodifiExpense::overdraft()->value => static::creditCards()->value,
            NodifiExpense::storeCard()->value => static::creditCards()->value,
            NodifiExpense::carLoan()->value => static::carLoan()->value,
            NodifiExpense::equipmentFinance()->value => static::carLoan()->value,
            NodifiExpense::novatedLease()->value => static::carLoan()->value,
            NodifiExpense::otherAssetLoan()->value => static::carLoan()->value,
            NodifiExpense::interestFreeFinance()->value => static::creditCards()->value,
            NodifiExpense::otherLoan()->value => static::otherLoans()->value,
            NodifiExpense::payDayLoan()->value => static::personalLoan()->value,
            NodifiExpense::unsecuredPersonalLoan()->value => static::personalLoan()->value,
            NodifiExpense::lineOfCreditSecured()->value => static::mortgageRent()->value,
            NodifiExpense::mortgageInvestment()->value => static::mortgageRent()->value,
            NodifiExpense::otherExpense()->value => static::otherLoans()->value,
            NodifiExpense::outstandingTaxation()->value => static::otherLoans()->value,
            NodifiExpense::buyNowPayLater()->value => static::otherExpenses()->value,
        ];
    }

    /**
     * @return array<array-key, array<\App\Enums\LivingExpenseType>>
     */
    public static function mapToNodifiLivingExpenseTypes(): array
    {
        return [
            self::otherExpenses()->value => [
                LivingExpenseType::OwnerOccupiedPropertyMaintenance,
                LivingExpenseType::InvestmentPropertyMaintenance,
                LivingExpenseType::InvestmentPropertyCouncilRates,
                LivingExpenseType::BodyCorporateStrataLandTax,
                LivingExpenseType::PhoneAndInternet,
                LivingExpenseType::PayTvAndStreamingServices,
                ...LivingExpenseType::education(),
                LivingExpenseType::MotorVehicleMaintenance,
                LivingExpenseType::OtherVehicleRegistration,
                LivingExpenseType::OtherVehicleMaintenance,
                LivingExpenseType::OtherVehicleFuel,
                LivingExpenseType::PetCare,
                LivingExpenseType::OtherGeneralLiving,
            ],
            self::rates()->value => [
                LivingExpenseType::OwnerOccupiedCouncilRates,
            ],
            self::homeAndUtility()->value => [
                LivingExpenseType::Electricity,
                LivingExpenseType::Gas,
                LivingExpenseType::Water,
            ],
            self::insurance()->value => [
                LivingExpenseType::HomeAndContentsInsurance,
                LivingExpenseType::MotorVehicleInsurance,
                LivingExpenseType::OtherVehicleInsurance,
                LivingExpenseType::SicknessAccidentIncomeLifeInsurance,
                LivingExpenseType::OtherInsurance,
            ],
            self::healthInsurance()->value => [
                LivingExpenseType::HealthInsurance,
            ],
            self::travelExpenses()->value => [
                LivingExpenseType::MotorVehicleRegistration,
                LivingExpenseType::MotorVehicleFuel,
                LivingExpenseType::HolidaysAndTravel,
            ],
            self::foodAndEntertainment()->value => [
                LivingExpenseType::GroceriesFoodAndAlcohol,
                LivingExpenseType::RecreationAndEntertainment,
            ],
            self::personalExpenses()->value => [
                LivingExpenseType::ClothingAndPersonalCare,
                LivingExpenseType::MedicalAndHealth,
            ],
            self::gambling()->value => [
                LivingExpenseType::Gambling,
            ],
            self::childSpouseMaintenance()->value => [
                LivingExpenseType::FamilyMaintenance,
            ],
        ];
    }

    public static function fromFieldNamed(string $field): static
    {
        return [
            'living_food_and_clothing' => static::foodAndEntertainment(),
            'living_transport' => static::travelExpenses(),
            'living_utilities_and_rates' => static::rates(),
            'living_lifestyle' => static::foodAndEntertainment(),
            'living_tv_and_communications' => static::foodAndEntertainment(),
            'living_child_care_fees' => static::childCare(),
            'living_family_maintenance' => static::childSpouseMaintenance(),
            'living_insurance' => static::insurance(),
            'living_education' => static::otherExpenses(),
            'living_other_living_expenses' => static::otherExpenses(),
        ][$field] ?? static::otherExpenses();
    }

    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'carLoan' => 'Car Loan',
            'childCare' => 'Child Care',
            'childSpouseMaintenance' => 'Child/Spouse Maintenance',
            'creditCards' => 'Credit Cards',
            'foodAndEntertainment' => 'Food and Entertainment',
            'gambling' => 'Gambling',
            'healthInsurance' => 'Health Insurance',
            'homeAndUtility' => 'Home and Utility',
            'insurance' => 'Insurance',
            'lifeInsurance' => 'Life Insurance',
            'mortgageRent' => 'Mortgage/Rent',
            'otherExpenses' => 'Other Expenses',
            'otherLoans' => 'Other Loans',
            'personalExpenses' => 'Personal Expenses',
            'personalLoan' => 'Personal Loan',
            'rates' => 'Rates',
            'rentals' => 'Rentals',
            'smallLoans' => 'Small Loans',
            'travelExpenses' => 'Travel Expenses',
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiExpense::class;
    }
}
