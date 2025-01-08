<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Requests;

use App\Enums\CommercialLending\Product;
use App\Models\Application\Business;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;
use App\Models\Application\CommercialScenarioFacility;
use App\Models\Application\CommercialScenarioSecurity;
use App\Nodifi\Money\Money;
use App\OpenApi\Concerns\ResolvesOpenApiParameters;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\Rules\BelongsToApplication;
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
                new BelongsToApplication(
                    Business::class,
                    $this->route('application')
                ),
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
                'array',
                'nullable',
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

    public function saveSecurities(
        CommercialScenario $scenario,
        CommercialScenarioEntity $entity,
    ) {
        if ($this->missing('securities')) {
            return;
        }

        $entity
            ->commercialScenarioSecurities()
            ->delete();

        $this
            ->collect('securities')
            ->each(fn (array $security) => $entity
                ->commercialScenarioSecurities()
                ->save(CommercialScenarioSecurity::make([
                    'commercial_scenario_id' => $scenario->id,
                    'business_id' => $entity->business_id,
                    'key' => data_get($security, 'key'),
                    'description' => data_get($security, 'description') ?: '',
                    'comments' => '',
                ]))
            );
    }

    public function saveFacilities(
        CommercialScenarioEntity $entity,
    ) {
        if ($this->missing('facilities')) {
            return;
        }

        $entity
            ->commercialScenarioFacilities()
            ->delete();

        $this
            ->collect('facilities')
            ->each(function (array $facility) use ($entity) {
                $model = $entity
                    ->commercialScenarioFacilities()
                    ->save(CommercialScenarioFacility::make([
                        'key' => data_get($facility, 'key'),
                        'product' => Product::tryFromNull(data_get($facility, 'product')),
                        'existing_loan_amount' => Money::makeWhen(data_get($facility, 'existingLoan')),
                        'existing_loan_repayment' => Money::makeWhen(data_get($facility, 'existingRepayment')),
                        'proposed_loan_amount' => Money::makeWhen(data_get($facility, 'proposedLoan')),
                        'proposed_loan_repayment' => Money::makeWhen(data_get($facility, 'proposedRepayment')),
                        'lender' => data_get($facility, 'lender') ?: '',
                    ]));

                throw_unless($model);

                $model
                    ->commercialScenarioSecurities()
                    ->sync($entity
                        ->commercialScenarioSecurities
                        ->whereIn('key', data_get($facility, 'securedBy') ?: [])
                        ->map->id
                    );
            });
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
