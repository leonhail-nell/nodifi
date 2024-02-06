<?php

declare(strict_types=1);

namespace App\Google\Requests;

use App\OpenApi\Builders\PropertiesBuilder;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\OpenApi\OpenApi;
use App\OpenApi\Values\Schema;
use Illuminate\Foundation\Http\FormRequest;

class AddressDetailsRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'placeId' => [
                'string',
                'required',
            ],
        ];
    }

    public static function openApiSchema(): Schema
    {
        return OpenApi::schema(
            class_basename(static::class),
            function (PropertiesBuilder $builder) {
                $builder->body('placeId')->string()->example('713fb4d32d06149d1b66f3c7a97a8efcd22b9c73')->required();
            }
        );
    }
}
