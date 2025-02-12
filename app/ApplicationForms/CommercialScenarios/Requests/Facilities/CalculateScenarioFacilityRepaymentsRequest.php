<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Requests\Facilities;

use App\Enums\CommercialLending\FacilityType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CalculateScenarioFacilityRepaymentsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'type' => [
                'required',
                Rule::enum(FacilityType::class),
            ],
            ...Ruleset::existing($this->enum('type', FacilityType::class)),
            ...Ruleset::proposed($this->enum('type', FacilityType::class)),
        ];
    }
}
