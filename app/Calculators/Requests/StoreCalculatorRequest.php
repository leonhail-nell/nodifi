<?php

declare(strict_types=1);

namespace App\Calculators\Requests;

use App\Calculators\Enums\CalculatorType;
use App\Enums\Kind;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
use App\Models\Application\Person;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreCalculatorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => [
                'required',
                Rule::enum(CalculatorType::class),
            ],
            'input' => [
                'nullable',
                'sometimes',
                'array',
            ],
            'dataSource' => [
                'string',
                'nullable',
            ],
            'aggregateChildren' => [
                'nullable',
                'sometimes',
                'array',
            ],
            'aggregateChildren.*' => [
                'numeric',
                Rule::exists(Calculator::class, 'id')->where('application_id', $this->application?->id),
            ],
            'parties:kind,id' => [
                'array',
                'nullable',
                'sometimes',
            ],
            'parties.*.kind.id' => [
                Rule::enum(Kind::class),
            ],
            'parties.*.id' => Rule::forEach(function (?string $value, string $attribute, array $data) {
                $position = Str::of($attribute)->beforeLast('.');

                return [
                    'integer',
                    (match ($data["{$position}.kind.id"]) {
                        Kind::Business->value => Rule::exists(Business::class),
                        Kind::Person->value => Rule::exists(Person::class),
                    })->where('application_id', $this->application?->id),
                ];
            }),
        ];
    }
}
