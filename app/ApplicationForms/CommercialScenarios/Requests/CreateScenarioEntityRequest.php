<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Requests;

use App\Models\Application\Business;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CreateScenarioEntityRequest extends FormRequest
{
    public function rules()
    {
        return [
            'businessId' => [
                'required',
                'string',
                Rule::exists(Business::class, 'id')->where('application_id', $this->application?->id),
            ],
        ];
    }

    protected function passedValidation()
    {
        $this->ensureBusinessIsValid();
    }

    private function ensureBusinessIsValid(): self
    {
        if (
            $this->missing('businessId')
                || is_null($this->route('application'))
                || is_null($commercialScenario = $this->commercialScenario)
        ) {
            return $this;
        }

        throw_if(
            $commercialScenario->commercialScenarioEntities
                ->first(fn ($entity) => $entity->business_id === $this->input('businessId')),
            ValidationException::withMessages([
                'businessId' => 'The provided business is already used for another commercial scenario entity.',
            ])
        );

        return $this;
    }
}
