<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Requests;

use App\Enums\CommercialLending\Product;
use App\Models\Application\Business;
use App\OpenApi\Concerns\ResolvesOpenApiParameters;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Validation\ValidationException;

class UpdateScenarioEntityRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiParameters;

    public function rules()
    {
        return [
            'businessId' => [
                'string',
                Rule::exists(Business::class, 'id'),
                Rule::requiredIf(request()->isMethod(Request::METHOD_POST)),
            ],
            'facilities' => [
                'required_with:securities',
            ],
            'facilities.*.key' => [
                'required',
                'string',
            ],
            'facilities.*.product' => [
                'nullable',
                new Enum(Product::class),
            ],
            'facilities.*.lender' => [
                'nullable',
                'string',
            ],
            'facilities.*.existingLoan' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'facilities.*.existingRepayment' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'facilities.*.proposedLoan' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'facilities.*.proposedRepayment' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'facilities.*.securedBy' => [
                'nullable',
                'array',
            ],
            'facilities.*.securedBy.*' => [
                'string',
            ],
            'securities' => [
                'required_with:facilities',
            ],
            'securities.*.key' => [
                'required',
                'string',
            ],
            'securities.*.description' => [
                'nullable',
                'string',
            ],
        ];
    }

    protected function passedValidation()
    {
        $this
            ->ensureBusinessIsValid()
            ->ensureFacilitiesAreValid();
    }

    private function ensureFacilitiesAreValid(): self
    {
        $securityKeys = $this->collect('securities')->map->key;

        throw_if(
            $this
                ->collect('facilities')
                ->flatMap(fn ($facility) => collect(data_get($facility, 'securedBy', [])))
                ->unique()
                ->first(fn ($key) => $securityKeys->doesntContain($key)),
            ValidationException::withMessages([
                'facilities' => 'A facility is secured by a security that doesn\'t exist.',
            ])
        );

        return $this;
    }

    private function ensureBusinessIsValid(): self
    {
        if (
            $this->missing('businessId')
            || is_null($application = $this->route('application'))
            || is_null($commercialScenario = $this->route('commercialScenario'))
        ) {
            return $this;
        }

        throw_unless(
            ($business = Business::find($this->input('businessId')))->application?->is($application),
            ValidationException::withMessages([
                'businessId' => 'The provided business is not linked to this application.',
            ])
        );

        throw_if(
            $commercialScenario->commercialScenarioEntities
                ->first(fn ($entity) => $entity->business_id === $business->id),
            ValidationException::withMessages([
                'businessId' => 'The provided business is already used for another commercial scenario entity.',
            ])
        );

        return $this;
    }
}
