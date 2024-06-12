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
                'nullable',
            ],
            'ownerOccupiedCouncilRates' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
            ],
            'investmentPropertyMaintenance' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
            ],
            'investmentPropertyCouncilRates' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
            ],
            'bodyCorporateStrataLandTax' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
            ],
            'electricity' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
            ],
            'gas' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
            ],
            'water' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
            ],
            'phoneAndInternet' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
            ],
            'payTvAndStreamingServices' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
            ],
            'homeAndContentsInsurance' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
            ],
            'motorVehicleInsurance' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
            ],
            'otherVehicleInsurance' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
            ],
            'healthInsurance' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
            ],
            'sicknessAccidentIncomeLifeInsurance' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
            ],
            'otherInsurance' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
            ],
            'earlyChildhoodEducation' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
            ],
            'publicSchooling' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
            ],
            'privateSchooling' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
            ],
            'higherEducationAndCourses' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
            ],
            'motorVehicleRegistration' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
            ],
            'motorVehicleMaintenance' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
            ],
            'motorVehicleFuel' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
            ],
            'otherVehicleRegistration' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
            ],
            'otherVehicleMaintenance' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
            ],
            'otherVehicleFuel' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
            ],
            'groceriesFoodAndAlcohol' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
            ],
            'clothingAndPersonalCare' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
            ],
            'medicalAndHealth' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
            ],
            'recreationAndEntertainment' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
            ],
            'holidaysAndTravel' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
            ],
            'gambling' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
            ],
            'publicTransportAndParking' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
            ],
            'petCare' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
            ],
            'familyMaintenance' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
            ],
            'otherGeneralLiving' => [
                'sometimes',
                'numeric',
                'min:0',
                'nullable',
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
