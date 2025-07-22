<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Requests;

use App\ApplicationForms\Rules\Ruleset;
use Illuminate\Foundation\Http\FormRequest;

class UpdateScenarioRequest extends FormRequest
{
    public function rules()
    {
        return [
            'name' => [
                'nullable',
                'string',
                'max:255',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'securityComments' => [
                'nullable',
                'string',
            ],
            'proposedCreditConditions' => [
                'nullable',
                'string',
            ],
            'proposedPricing' => [
                'nullable',
                'string',
            ],
            'recommendations' => [
                'nullable',
                'string',
            ],
            'isPrimary' => [
                'nullable',
                'boolean',
            ],
            ...Ruleset::debtServicing('', $this->route('application')),
        ];
    }
}
