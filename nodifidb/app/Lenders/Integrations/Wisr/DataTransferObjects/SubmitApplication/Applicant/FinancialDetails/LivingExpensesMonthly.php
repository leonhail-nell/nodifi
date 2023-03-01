<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails;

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
        return new static([
            'additionalExpensesOther' => $expense->living_other_living_expenses,
            'carHomeInsurance' => $expense->lender_wisr_living_car_home_insurance,
            'carMotorbikeRegistration' => $expense->lender_wisr_living_car_motorbike_registration,
            'clothing' => $expense->lender_wisr_living_clothing,
            'councilRates' => $expense->lender_wisr_living_council_rates,
            'entertainment' => $expense->lender_wisr_living_entertainment,
            'generalExpensesOther' => $expense->lender_wisr_living_basic,
            'groceriesAlcoholCigarettes' => $expense->lender_wisr_living_household,
            'healthInsurance' => $expense->lender_wisr_living_health_insurance,
            'petrolMaintenance' => $expense->lender_wisr_living_petrol_maintenance,
            'phoneInternet' => $expense->lender_wisr_living_phone_internet,
            'privateEducation' => $expense->living_education,
            'secondCarMotorbike' => $expense->lender_wisr_living_second_car_motorbike,
            'transportationOther' => $expense->lender_wisr_living_transportation_other,
            'utilities' => $expense->lender_wisr_living_utilities,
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
