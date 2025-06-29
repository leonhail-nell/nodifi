<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails;

use App\Enums\LivingExpenseType;
use App\Models\Application\Expense;
use App\Nodifi\Money\Money;
use Spatie\DataTransferObject\DataTransferObject;

final class LivingExpensesMonthly extends DataTransferObject
{
    public Money $additionalExpensesOther;

    public Money $carHomeInsurance;

    public Money $carMotorbikeRegistration;

    public Money $clothing;

    public Money $councilRates;

    public Money $entertainment;

    public Money $generalExpensesOther;

    public Money $groceriesAlcoholCigarettes;

    public Money $healthInsurance;

    public Money $petrolMaintenance;

    public Money $phoneInternet;

    public Money $privateEducation;

    public Money $secondCarMotorbike;

    public Money $transportationOther;

    public Money $utilities;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'additionalExpensesOther' => Money::make($parameters['additionalExpensesOther'] ?? null),
            'carHomeInsurance' => Money::make($parameters['carHomeInsurance'] ?? null),
            'carMotorbikeRegistration' => Money::make($parameters['carMotorbikeRegistration'] ?? null),
            'clothing' => Money::make($parameters['clothing'] ?? null),
            'councilRates' => Money::make($parameters['councilRates'] ?? null),
            'entertainment' => Money::make($parameters['entertainment'] ?? null),
            'generalExpensesOther' => Money::make($parameters['generalExpensesOther'] ?? null),
            'groceriesAlcoholCigarettes' => Money::make($parameters['groceriesAlcoholCigarettes'] ?? null),
            'healthInsurance' => Money::make($parameters['healthInsurance'] ?? null),
            'petrolMaintenance' => Money::make($parameters['petrolMaintenance'] ?? null),
            'phoneInternet' => Money::make($parameters['phoneInternet'] ?? null),
            'privateEducation' => Money::make($parameters['privateEducation'] ?? null),
            'secondCarMotorbike' => Money::make($parameters['secondCarMotorbike'] ?? null),
            'transportationOther' => Money::make($parameters['transportationOther'] ?? null),
            'utilities' => Money::make($parameters['utilities'] ?? null),
        ]));
    }

    public static function fromModel(Expense $expense): self
    {
        return new self([
            'additionalExpensesOther' => $expense->sumLivingExpenseTypes([
                LivingExpenseType::PayTvAndStreamingServices,
                LivingExpenseType::SicknessAccidentIncomeLifeInsurance,
                LivingExpenseType::OtherInsurance,
                LivingExpenseType::Gambling,
            ]),
            'carHomeInsurance' => $expense->sumLivingExpenseTypes([
                LivingExpenseType::HomeAndContentsInsurance,
                LivingExpenseType::MotorVehicleInsurance,
                LivingExpenseType::OtherVehicleInsurance,
            ]),
            'carMotorbikeRegistration' => $expense->sumLivingExpenseTypes([
                LivingExpenseType::MotorVehicleRegistration,
            ]),
            'clothing' => $expense->sumLivingExpenseTypes([
                LivingExpenseType::ClothingAndPersonalCare,
            ]),
            'councilRates' => $expense->sumLivingExpenseTypes([
                LivingExpenseType::OwnerOccupiedCouncilRates,
                LivingExpenseType::InvestmentPropertyCouncilRates,
            ]),
            'entertainment' => $expense->sumLivingExpenseTypes([
                LivingExpenseType::RecreationAndEntertainment,
                LivingExpenseType::HolidaysAndTravel,
            ]),
            'generalExpensesOther' => $expense->sumLivingExpenseTypes([
                LivingExpenseType::OwnerOccupiedPropertyMaintenance,
                LivingExpenseType::InvestmentPropertyMaintenance,
                LivingExpenseType::BodyCorporateStrataLandTax,
                LivingExpenseType::MedicalAndHealth,
                LivingExpenseType::PetCare,
                LivingExpenseType::FamilyMaintenance,
                LivingExpenseType::OtherGeneralLiving,
                LivingExpenseType::EarlyChildhoodEducation,
                LivingExpenseType::PublicSchooling,
                LivingExpenseType::HigherEducationAndCourses,
            ]),
            'groceriesAlcoholCigarettes' => $expense->sumLivingExpenseTypes([
                LivingExpenseType::GroceriesFoodAndAlcohol,
            ]),
            'healthInsurance' => $expense->sumLivingExpenseTypes([
                LivingExpenseType::HealthInsurance,
            ]),
            'petrolMaintenance' => $expense->sumLivingExpenseTypes([
                LivingExpenseType::MotorVehicleMaintenance,
                LivingExpenseType::MotorVehicleFuel,
            ]),
            'phoneInternet' => $expense->sumLivingExpenseTypes([
                LivingExpenseType::PhoneAndInternet,
            ]),
            'privateEducation' => $expense->sumLivingExpenseTypes([
                LivingExpenseType::PrivateSchooling,
            ]),
            'secondCarMotorbike' => $expense->sumLivingExpenseTypes([
                LivingExpenseType::OtherVehicleRegistration,
                LivingExpenseType::OtherVehicleMaintenance,
                LivingExpenseType::OtherVehicleFuel,
            ]),
            'transportationOther' => $expense->sumLivingExpenseTypes([
                LivingExpenseType::PublicTransportAndParking,
            ]),
            'utilities' => $expense->sumLivingExpenseTypes([
                LivingExpenseType::Electricity,
                LivingExpenseType::Gas,
                LivingExpenseType::Water,
            ]),
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'additionalExpensesOther' => $this->additionalExpensesOther->toFloat(),
            'carHomeInsurance' => $this->carHomeInsurance->toFloat(),
            'carMotorbikeRegistration' => $this->carMotorbikeRegistration->toFloat(),
            'clothing' => $this->clothing->toFloat(),
            'councilRates' => $this->councilRates->toFloat(),
            'entertainment' => $this->entertainment->toFloat(),
            'generalExpensesOther' => $this->generalExpensesOther->toFloat(),
            'groceriesAlcoholCigarettes' => $this->groceriesAlcoholCigarettes->toFloat(),
            'healthInsurance' => $this->healthInsurance->toFloat(),
            'petrolMaintenance' => $this->petrolMaintenance->toFloat(),
            'phoneInternet' => $this->phoneInternet->toFloat(),
            'privateEducation' => $this->privateEducation->toFloat(),
            'secondCarMotorbike' => $this->secondCarMotorbike->toFloat(),
            'transportationOther' => $this->transportationOther->toFloat(),
            'utilities' => $this->utilities->toFloat(),
        ]);
    }
}
