<?php

declare(strict_types=1);

namespace App\ApplicationForms\Expenses\Requests;

use App\ApplicationForms\Expenses\Data\LivingExpense;
use App\Enums\LivingExpenseType;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;

class UpdateLivingExpenseRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function rules()
    {
        return [
            'ownerOccupiedPropertyMaintenance' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'ownerOccupiedCouncilRates' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'investmentPropertyMaintenance' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'investmentPropertyCouncilRates' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'bodyCorporateStrataLandTax' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'electricity' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'gas' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'water' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'phoneAndInternet' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'payTvAndStreamingServices' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'homeAndContentsInsurance' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'motorVehicleInsurance' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'otherVehicleInsurance' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'healthInsurance' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'sicknessAccidentIncomeLifeInsurance' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'otherInsurance' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'earlyChildhoodEducation' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'publicSchooling' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'privateSchooling' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'higherEducationAndCourses' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'motorVehicleRegistration' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'motorVehicleMaintenance' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'motorVehicleFuel' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'otherVehicleRegistration' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'otherVehicleMaintenance' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'otherVehicleFuel' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'groceriesFoodAndAlcohol' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'clothingAndPersonalCare' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'medicalAndHealth' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'recreationAndEntertainment' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'holidaysAndTravel' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'gambling' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'publicTransportAndParking' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'petCare' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'familyMaintenance' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
            'otherGeneralLiving' => [
                'sometimes',
                'numeric',
                'min:0',
            ],
        ];
    }

    /**
     * @return \Illuminate\Support\Collection<array-key, \App\ApplicationForms\Expenses\Data\LivingExpense>
     */
    public function toLivingExpenses(): Collection
    {
        return collect($this->rules())
            ->keys()
            ->filter(fn ($key) => $this->has($key))
            ->map(fn ($key) => new LivingExpense(
                frequency: Frequency::monthly(),
                amount: Money::make($this->input($key)),
                type: LivingExpenseType::fromName($key)
            ));
    }
}
