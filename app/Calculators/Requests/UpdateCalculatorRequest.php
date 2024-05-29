<?php

declare(strict_types=1);

namespace App\Calculators\Requests;

use App\Enums\Kind;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
use App\Models\Application\Person;
use App\OpenApi\Builders\PropertiesBuilder;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\OpenApi\OpenApi;
use App\OpenApi\Values\Schema;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateCalculatorRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'input' => [
                'sometimes',
                Rule::unless($this->calculator?->isAggregateRoot(), [
                    'array',
                ]),
            ],
            'aggregateChildren' => [
                'sometimes',
                'nullable',
                'array',
            ],
            'aggregateChildren.*' => [
                'numeric',
                Rule::exists(Calculator::class, 'id')->where('application_id', $this->application?->id),
            ],
            'parties:kind,id' => [
                'sometimes',
                'nullable',
                'array',
            ],
            'parties.*.kind.id' => [
                Rule::enum(Kind::class),
                Rule::when($this->calculator?->shouldAggregate(), [
                    'nullable',
                ]),
            ],
            'parties.*.id' => Rule::forEach(function (string|null $value, string $attribute, array $data) {
                $position = Str::of($attribute)->beforeLast('.');

                return [
                    'integer',
                    (match ($data["{$position}.kind.id"]) {
                        Kind::Business->value => Rule::exists(Business::class)->where('application_id', $this->application?->id),
                        Kind::Person->value => Rule::exists(Person::class)->where('application_id', $this->application?->id),
                        default => 'nullable',
                    }),
                ];
            }),
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($this->calculator->isAggregateRoot() && $this->filled('input')) {
                    $validator->errors()->add('calculator', 'You may not update a Financial Scorecard that is automatically updated.');
                }
            },
        ];
    }

    public static function openApiSchema(): Schema
    {
        return OpenApi::schema(class_basename(static::class), function (PropertiesBuilder $builder) {
            $builder->resolve(static::class);

            $builder->body('input')->example(json_encode([
                'some' => 'data',
                'for' => 'persistence',
            ]));
        });
    }
}
