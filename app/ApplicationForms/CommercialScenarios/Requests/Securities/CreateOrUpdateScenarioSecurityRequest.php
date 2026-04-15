<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Requests\Securities;

use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * @property-read Application $application
 */
class CreateOrUpdateScenarioSecurityRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'businesses' => [
                'array',
            ],
            'businesses.*' => [
                'integer',
                'min:0',
                Rule::exists(Business::class, 'id')->where('application_id', $this->application->id),
            ],
            'people' => [
                'array',
            ],
            'people.*' => [
                'integer',
                'min:0',
                Rule::exists(Person::class, 'id')->where('application_id', $this->application->id),
            ],
            'description' => [
                'nullable',
                'required',
            ],
            'comments' => [
                'nullable',
            ],
        ];
    }
}
