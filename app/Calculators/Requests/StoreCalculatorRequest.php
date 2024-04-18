<?php

declare(strict_types=1);

namespace App\Calculators\Requests;

use App\Calculators\Enums\CalculatorType;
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

class StoreCalculatorRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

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
            'aggregateChildren' => [
                'nullable',
                'sometimes',
                'array',
            ],
            'aggregateChildren.*' => [
                'numeric',
                Rule::exists(Calculator::class, 'id')->where('application_id', $this->application?->id),
            ],
            'parties:kind_id,id' => [
                'array',
                'nullable',
                'sometimes',
            ],
            'parties.*.kind_id' => [
                Rule::enum(Kind::class),
            ],
            'parties.*.id' => Rule::forEach(function (string|null $value, string $attribute, array $data) {
                $position = Str::of($attribute)->beforeLast('.');

                return [
                    'integer',
                    (match ($data["{$position}.kind_id"]) {
                        Kind::Business->value => Rule::exists(Business::class),
                        Kind::Person->value => Rule::exists(Person::class),
                    })->where('application_id', $this->application?->id),
                ];
            }),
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
