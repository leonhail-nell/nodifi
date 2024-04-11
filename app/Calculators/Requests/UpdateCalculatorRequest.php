<?php

declare(strict_types=1);

namespace App\Calculators\Requests;

use App\Models\Application\Business;
use App\Models\Application\Person;
use App\OpenApi\Builders\PropertiesBuilder;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\OpenApi\OpenApi;
use App\OpenApi\Values\Schema;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
                'required',
                'array',
            ],
            'people' => [
                'sometimes',
                'nullable',
                'array',
            ],
            'people.*' => [
                'integer',
                Rule::exists(Person::class, 'id')->where('application_id', $this->application?->id),
            ],
            'businesses' => [
                'array',
                'sometimes',
                'nullable',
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
