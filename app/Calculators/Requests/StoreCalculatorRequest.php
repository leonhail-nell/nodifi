<?php

declare(strict_types=1);

namespace App\Calculators\Requests;

use App\Calculators\Enums\CalculatorType;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\OpenApi\Builders\PropertiesBuilder;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\OpenApi\OpenApi;
use App\OpenApi\Values\Schema;
use Illuminate\Foundation\Http\FormRequest;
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
            'people' => [
                'array',
                'nullable',
                'sometimes',
            ],
            'people.*' => [
                'integer',
                Rule::exists(Person::class, 'id')->where('application_id', $this->application?->id),
            ],
            'businesses' => [
                'array',
                'nullable',
                'sometimes',
            ],
            'businesses.*' => [
                'integer',
                Rule::exists(Business::class, 'id')->where('application_id', $this->application?->id),
            ],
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
