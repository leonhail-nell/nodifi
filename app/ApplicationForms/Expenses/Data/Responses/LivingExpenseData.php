<?php

declare(strict_types=1);

namespace App\ApplicationForms\Expenses\Data\Responses;

use App\Data\Data;
use App\Enums\LivingExpenseType;
use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\Person;
use App\Nodifi\Money\Money;
use Illuminate\Support\Collection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class LivingExpenseData extends Data
{
    public function __construct(
        public Money $total,
        public Money $ownerOccupiedPropertyMaintenance,
        public Money $ownerOccupiedCouncilRates,
        public Money $investmentPropertyMaintenance,
        public Money $investmentPropertyCouncilRates,
        public Money $bodyCorporateStrataLandTax,
        public Money $electricity,
        public Money $gas,
        public Money $water,
        public Money $phoneAndInternet,
        public Money $payTvAndStreamingServices,
        public Money $homeAndContentsInsurance,
        public Money $motorVehicleInsurance,
        public Money $otherVehicleInsurance,
        public Money $healthInsurance,
        public Money $sicknessAccidentIncomeLifeInsurance,
        public Money $otherInsurance,
        public Money $earlyChildhoodEducation,
        public Money $publicSchooling,
        public Money $privateSchooling,
        public Money $higherEducationAndCourses,
        public Money $motorVehicleRegistration,
        public Money $motorVehicleMaintenance,
        public Money $motorVehicleFuel,
        public Money $otherVehicleRegistration,
        public Money $otherVehicleMaintenance,
        public Money $otherVehicleFuel,
        public Money $groceriesFoodAndAlcohol,
        public Money $clothingAndPersonalCare,
        public Money $medicalAndHealth,
        public Money $recreationAndEntertainment,
        public Money $holidaysAndTravel,
        public Money $gambling,
        public Money $publicTransportAndParking,
        public Money $petCare,
        public Money $familyMaintenance,
        public Money $otherGeneralLiving,
    ) {}

    public static function fromApplication(Application $application): self
    {
        return self::fromExpense($application->expenses->first->isLivingExpense());
    }

    public static function fromPerson(Person $person): self
    {
        $expense = $person->expenses->first->isLivingExpenses();

        /**
         * @var Collection<string, \App\Nodifi\Money\Money>|null $livingExpenses
         */
        $livingExpenses = $expense?->livingExpenses
            ->keyBy('type.value')
            ->map
            ->monthly_amount;

        $getAmount = fn (LivingExpenseType $type) => $livingExpenses?->get($type->value) ?: Money::make(0);

        return new self(
            total: $expense?->monthly_amount ?: Money::make(0),
            ownerOccupiedPropertyMaintenance: $getAmount(LivingExpenseType::OwnerOccupiedPropertyMaintenance),
            ownerOccupiedCouncilRates: $getAmount(LivingExpenseType::OwnerOccupiedCouncilRates),
            investmentPropertyMaintenance: $getAmount(LivingExpenseType::InvestmentPropertyMaintenance),
            investmentPropertyCouncilRates: $getAmount(LivingExpenseType::InvestmentPropertyCouncilRates),
            bodyCorporateStrataLandTax: $getAmount(LivingExpenseType::BodyCorporateStrataLandTax),
            electricity: $getAmount(LivingExpenseType::Electricity),
            gas: $getAmount(LivingExpenseType::Gas),
            water: $getAmount(LivingExpenseType::Water),
            phoneAndInternet: $getAmount(LivingExpenseType::PhoneAndInternet),
            payTvAndStreamingServices: $getAmount(LivingExpenseType::PayTvAndStreamingServices),
            homeAndContentsInsurance: $getAmount(LivingExpenseType::HomeAndContentsInsurance),
            motorVehicleInsurance: $getAmount(LivingExpenseType::MotorVehicleInsurance),
            otherVehicleInsurance: $getAmount(LivingExpenseType::OtherVehicleInsurance),
            healthInsurance: $getAmount(LivingExpenseType::HealthInsurance),
            sicknessAccidentIncomeLifeInsurance: $getAmount(LivingExpenseType::SicknessAccidentIncomeLifeInsurance),
            otherInsurance: $getAmount(LivingExpenseType::OtherInsurance),
            earlyChildhoodEducation: $getAmount(LivingExpenseType::EarlyChildhoodEducation),
            publicSchooling: $getAmount(LivingExpenseType::PublicSchooling),
            privateSchooling: $getAmount(LivingExpenseType::PrivateSchooling),
            higherEducationAndCourses: $getAmount(LivingExpenseType::HigherEducationAndCourses),
            motorVehicleRegistration: $getAmount(LivingExpenseType::MotorVehicleRegistration),
            motorVehicleMaintenance: $getAmount(LivingExpenseType::MotorVehicleMaintenance),
            motorVehicleFuel: $getAmount(LivingExpenseType::MotorVehicleFuel),
            otherVehicleRegistration: $getAmount(LivingExpenseType::OtherVehicleRegistration),
            otherVehicleMaintenance: $getAmount(LivingExpenseType::OtherVehicleMaintenance),
            otherVehicleFuel: $getAmount(LivingExpenseType::OtherVehicleFuel),
            groceriesFoodAndAlcohol: $getAmount(LivingExpenseType::GroceriesFoodAndAlcohol),
            clothingAndPersonalCare: $getAmount(LivingExpenseType::ClothingAndPersonalCare),
            medicalAndHealth: $getAmount(LivingExpenseType::MedicalAndHealth),
            recreationAndEntertainment: $getAmount(LivingExpenseType::RecreationAndEntertainment),
            holidaysAndTravel: $getAmount(LivingExpenseType::HolidaysAndTravel),
            gambling: $getAmount(LivingExpenseType::Gambling),
            publicTransportAndParking: $getAmount(LivingExpenseType::PublicTransportAndParking),
            petCare: $getAmount(LivingExpenseType::PetCare),
            familyMaintenance: $getAmount(LivingExpenseType::FamilyMaintenance),
            otherGeneralLiving: $getAmount(LivingExpenseType::OtherGeneralLiving),
        );
    }

    public static function fromExpense(?Expense $expense): self
    {
        $livingExpenses = $expense?->livingExpenses
            ->keyBy('type.value')
            ->map->monthly_amount;

        $getAmount = fn (LivingExpenseType $type) => $livingExpenses?->get($type->value) ?: Money::make(0);

        return new self(
            total: $expense?->monthly_amount ?: Money::make(0),
            ownerOccupiedPropertyMaintenance: $getAmount(LivingExpenseType::OwnerOccupiedPropertyMaintenance),
            ownerOccupiedCouncilRates: $getAmount(LivingExpenseType::OwnerOccupiedCouncilRates),
            investmentPropertyMaintenance: $getAmount(LivingExpenseType::InvestmentPropertyMaintenance),
            investmentPropertyCouncilRates: $getAmount(LivingExpenseType::InvestmentPropertyCouncilRates),
            bodyCorporateStrataLandTax: $getAmount(LivingExpenseType::BodyCorporateStrataLandTax),
            electricity: $getAmount(LivingExpenseType::Electricity),
            gas: $getAmount(LivingExpenseType::Gas),
            water: $getAmount(LivingExpenseType::Water),
            phoneAndInternet: $getAmount(LivingExpenseType::PhoneAndInternet),
            payTvAndStreamingServices: $getAmount(LivingExpenseType::PayTvAndStreamingServices),
            homeAndContentsInsurance: $getAmount(LivingExpenseType::HomeAndContentsInsurance),
            motorVehicleInsurance: $getAmount(LivingExpenseType::MotorVehicleInsurance),
            otherVehicleInsurance: $getAmount(LivingExpenseType::OtherVehicleInsurance),
            healthInsurance: $getAmount(LivingExpenseType::HealthInsurance),
            sicknessAccidentIncomeLifeInsurance: $getAmount(LivingExpenseType::SicknessAccidentIncomeLifeInsurance),
            otherInsurance: $getAmount(LivingExpenseType::OtherInsurance),
            earlyChildhoodEducation: $getAmount(LivingExpenseType::EarlyChildhoodEducation),
            publicSchooling: $getAmount(LivingExpenseType::PublicSchooling),
            privateSchooling: $getAmount(LivingExpenseType::PrivateSchooling),
            higherEducationAndCourses: $getAmount(LivingExpenseType::HigherEducationAndCourses),
            motorVehicleRegistration: $getAmount(LivingExpenseType::MotorVehicleRegistration),
            motorVehicleMaintenance: $getAmount(LivingExpenseType::MotorVehicleMaintenance),
            motorVehicleFuel: $getAmount(LivingExpenseType::MotorVehicleFuel),
            otherVehicleRegistration: $getAmount(LivingExpenseType::OtherVehicleRegistration),
            otherVehicleMaintenance: $getAmount(LivingExpenseType::OtherVehicleMaintenance),
            otherVehicleFuel: $getAmount(LivingExpenseType::OtherVehicleFuel),
            groceriesFoodAndAlcohol: $getAmount(LivingExpenseType::GroceriesFoodAndAlcohol),
            clothingAndPersonalCare: $getAmount(LivingExpenseType::ClothingAndPersonalCare),
            medicalAndHealth: $getAmount(LivingExpenseType::MedicalAndHealth),
            recreationAndEntertainment: $getAmount(LivingExpenseType::RecreationAndEntertainment),
            holidaysAndTravel: $getAmount(LivingExpenseType::HolidaysAndTravel),
            gambling: $getAmount(LivingExpenseType::Gambling),
            publicTransportAndParking: $getAmount(LivingExpenseType::PublicTransportAndParking),
            petCare: $getAmount(LivingExpenseType::PetCare),
            familyMaintenance: $getAmount(LivingExpenseType::FamilyMaintenance),
            otherGeneralLiving: $getAmount(LivingExpenseType::OtherGeneralLiving),
        );
    }
}
