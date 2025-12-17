<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Requests;

use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CreateScenarioEntityRequest extends FormRequest
{
    public function rules()
    {
        return [
            'businessId' => [
                'required_without:personId',
                'nullable',
                'string',
                'prohibits:personId',
                Rule::exists(Business::class, 'id')->where('application_id', $this->application?->id),
            ],
            'personId' => [
                'required_without:businessId',
                'nullable',
                'string',
                'prohibits:businessId',
                Rule::exists(Person::class, 'id')
                    ->where('application_id', $this->application?->id),
            ],
        ];
    }

    public function isForPerson(): bool
    {
        return $this->filled('personId');
    }

    public function isForBusiness(): bool
    {
        return $this->filled('businessId');
    }

    protected function passedValidation()
    {
        $this->ensureEntityIsValid();
    }

    private function ensureEntityIsValid(): self
    {
        if (is_null($application = $this->route('application'))
            || is_null($commercialScenario = $this->commercialScenario)
        ) {
            return $this;
        }

        throw_if(
            $this->isForBusiness() &&
            $commercialScenario->commercialScenarioEntities
                ->first(fn ($entity) => $entity->business_id === $this->input('businessId')),
            ValidationException::withMessages([
                'businessId' => 'The provided business is already used for another commercial scenario entity.',
            ])
        );

        throw_if(
            $this->isForPerson() &&
            $commercialScenario->commercialScenarioEntities
                ->first(fn ($entity) => $entity->person_id === $this->input('personId')),
            ValidationException::withMessages([
                'personId' => 'The provided person is already used for another commercial scenario entity.',
            ])
        );

        throw_if(
            $this->isForPerson() &&
            Application::whereKey($application)
                ->firstOrFail()
                ->loanOrFail()
                ->childParts
                ->filter->isPeople()
                ->reject->isKeyContact()
                ->doesntContain('child_partable_id', $this->input('personId')),
            ValidationException::withMessages([
                'personId' => 'The provided person is not a root node and cannot be used for a commercial scenario entity.',
            ])
        );

        return $this;
    }
}
