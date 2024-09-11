<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Requests;

use App\ApplicationForms\Rules\Ruleset;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Frequency;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveInvestmentPropertyRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function rules()
    {
        return [
            'value' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'liabilities' => [
                'present',
                'array',
                'max:50',
            ],
            'liabilities.*.kind' => [
                'required_with:liabilities',
                Rule::in([
                    (string) Kinds\Liability::mortgageInvestment(),
                    (string) Kinds\Liability::lineOfCreditSecured(),
                ]),
            ],
            'income' => [
                'nullable',
                'array',
            ],
            'income.start' => [
                'nullable',
                'date',
            ],
            'income.frequency' => [
                'nullable',
                new AcceptedEnum(Frequency::class),
            ],
            'income.amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'income.split.primary.percentage' => [
                'nullable',
                'integer',
                'min:0',
                'max:100',
            ],
            ...Ruleset::assignedTo(
                application: $this->route('application'),
                kind: $this->input('assignedToKind')
            ),
            ...Ruleset::address('address.'),
            ...Ruleset::liability(
                prefix: 'liabilities.*.',
                application: $this->route('application')
            ),
        ];
    }

    public function isForPrimaryPerson(): bool
    {
        return $this->collect('assignedTo')->count() === 1
            && Person::find($this->input('assignedTo.0'))->isPrimaryApplicant();
    }

    public function isForSecondaryPerson(): bool
    {
        return $this->collect('assignedTo')->count() === 1
            && Person::find($this->input('assignedTo.0'))->isSecondaryPerson();
    }
}
