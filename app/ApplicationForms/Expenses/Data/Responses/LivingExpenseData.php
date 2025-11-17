<?php

declare(strict_types=1);

namespace App\ApplicationForms\Expenses\Data\Responses;

use App\ApplicationForms\AssetsAndLiabilities\AssetKindsMap;
use App\Data\Data;
use App\Enums\LivingExpenseType;
use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\Person;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds;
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
        public bool $displayOwnerOccupiedExpenses = true,
        public bool $displayInvestmentPropertyExpenses = true,
        public bool $displayVehicleExpenses = true,
        public bool $displayOtherVehicleExpenses = true,
        public bool $displayDependantExpenses = true,
    ) {}

    public static function fromApplication(Application $application): self
    {
        return self::fromExpense($application->expenses->first->isLivingExpense())
            ->withDisplayableExpenses(
                assets: $application->peopleOnPartTree()->flatMap->assets,
                purchases: $application->purchases,
                hasDependents: $application->peopleOnPartTree()->map->number_of_dependants->sum() > 0,
            );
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
        )->withDisplayableExpenses(
            assets: $person->assets,
            purchases: $person->application?->purchases ?: collect(),
            hasDependents: filled($person->number_of_dependants) && $person->number_of_dependants > 0,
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

    /**
     * @param  Collection<array-key, \App\Models\Application\Asset>  $assets
     */
    public function withDisplayableExpenses(Collection $assets, Collection $purchases, bool $hasDependents): self
    {
        return new self(
            total: $this->total,
            ownerOccupiedPropertyMaintenance: $this->ownerOccupiedPropertyMaintenance,
            ownerOccupiedCouncilRates: $this->ownerOccupiedCouncilRates,
            displayOwnerOccupiedExpenses: $assets->filter->hasKind(
                ...AssetKindsMap::ownerOccupiedExpenses()
            )->isNotEmpty()
                || $this->ownerOccupiedPropertyMaintenance->isGreaterThan(0)
                || $this->ownerOccupiedCouncilRates->isGreaterThan(0),
            investmentPropertyMaintenance: $this->investmentPropertyMaintenance,
            investmentPropertyCouncilRates: $this->investmentPropertyCouncilRates,
            displayInvestmentPropertyExpenses: $assets->filter->hasKind(
                ...AssetKindsMap::investmentPropertyExpenses()
            )->isNotEmpty()
                || $this->investmentPropertyMaintenance->isGreaterThan(0)
                || $this->investmentPropertyCouncilRates->isGreaterThan(0),
            bodyCorporateStrataLandTax: $this->bodyCorporateStrataLandTax,
            electricity: $this->electricity,
            gas: $this->gas,
            water: $this->water,
            phoneAndInternet: $this->phoneAndInternet,
            payTvAndStreamingServices: $this->payTvAndStreamingServices,
            homeAndContentsInsurance: $this->homeAndContentsInsurance,
            motorVehicleInsurance: $this->motorVehicleInsurance,
            otherVehicleInsurance: $this->otherVehicleInsurance,
            healthInsurance: $this->healthInsurance,
            sicknessAccidentIncomeLifeInsurance: $this->sicknessAccidentIncomeLifeInsurance,
            otherInsurance: $this->otherInsurance,
            earlyChildhoodEducation: $this->earlyChildhoodEducation,
            publicSchooling: $this->publicSchooling,
            privateSchooling: $this->privateSchooling,
            displayDependantExpenses: $hasDependents
                || $this->earlyChildhoodEducation->isGreaterThan(0)
                || $this->publicSchooling->isGreaterThan(0)
                || $this->privateSchooling->isGreaterThan(0),
            higherEducationAndCourses: $this->higherEducationAndCourses,
            motorVehicleRegistration: $this->motorVehicleRegistration,
            motorVehicleMaintenance: $this->motorVehicleMaintenance,
            motorVehicleFuel: $this->motorVehicleFuel,
            displayVehicleExpenses: $assets->filter->hasKind(
                ...AssetKindsMap::motorVehicleExpenses()
            )->isNotEmpty()
                || $this->hasPurchaseWithKind($purchases, Kinds\Purchase::motorVehicle())
                || $this->motorVehicleRegistration->isGreaterThan(0)
                || $this->motorVehicleMaintenance->isGreaterThan(0)
                || $this->motorVehicleFuel->isGreaterThan(0)
                || $this->motorVehicleInsurance->isGreaterThan(0),
            otherVehicleRegistration: $this->otherVehicleRegistration,
            otherVehicleMaintenance: $this->otherVehicleMaintenance,
            otherVehicleFuel: $this->otherVehicleFuel,
            displayOtherVehicleExpenses: $assets->filter->hasKind(
                ...AssetKindsMap::otherVehicleExpenses()
            )->isNotEmpty()
                || $this->hasPurchaseWithKind($purchases,
                    Kinds\Purchase::heavyVehicles(),
                    Kinds\Purchase::bus(),
                    Kinds\Purchase::crane(),
                    Kinds\Purchase::primeMover(),
                    Kinds\Purchase::rigidTruck45t(),
                    Kinds\Purchase::trailerTruck(),
                    Kinds\Purchase::agriculturalMachinery(),
                    Kinds\Purchase::yellowGoods(),
                    Kinds\Purchase::leisureGoods(),
                    Kinds\Purchase::lightTrailer(),
                    Kinds\Purchase::marineEngine(),
                    Kinds\Purchase::motorbikeRoadRegistered(),
                    Kinds\Purchase::motorhome(),
                    Kinds\Purchase::trailBikeUnregistered(),
                    Kinds\Purchase::boatMoared(),
                    Kinds\Purchase::boatTrailered(),
                    Kinds\Purchase::camperTrailer(),
                    Kinds\Purchase::caravan(),
                    Kinds\Purchase::horseFloat(),
                    Kinds\Purchase::jetski(),
                )
                || $this->otherVehicleRegistration->isGreaterThan(0)
                || $this->otherVehicleMaintenance->isGreaterThan(0)
                || $this->otherVehicleFuel->isGreaterThan(0)
                || $this->otherVehicleInsurance->isGreaterThan(0),
            groceriesFoodAndAlcohol: $this->groceriesFoodAndAlcohol,
            clothingAndPersonalCare: $this->clothingAndPersonalCare,
            medicalAndHealth: $this->medicalAndHealth,
            recreationAndEntertainment: $this->recreationAndEntertainment,
            holidaysAndTravel: $this->holidaysAndTravel,
            gambling: $this->gambling,
            publicTransportAndParking: $this->publicTransportAndParking,
            petCare: $this->petCare,
            familyMaintenance: $this->familyMaintenance,
            otherGeneralLiving: $this->otherGeneralLiving
        );
    }

    private function hasPurchaseWithKind(Collection $purchases, Kinds\Purchase ...$purchaseKind): bool
    {
        return $purchases
            ->contains(fn (Purchase $purchase) => $purchase->hasKind(...$purchaseKind));
    }
}
