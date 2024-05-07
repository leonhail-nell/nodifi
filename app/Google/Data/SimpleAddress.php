<?php

declare(strict_types=1);

namespace App\Google\Data;

use App\Data\Data;
use App\OpenApi\Builders\PropertiesBuilder;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\OpenApi;
use App\OpenApi\Values\Schema;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class SimpleAddress extends Data
{
    use ResolvesOpenApiSchema;

    public function __construct(
        #[MapInputName('place_id')]
        public string $placeId,
        public string $description,
    ) {
    }

    public static function openApiSchema(): Schema
    {
        return OpenApi::schema(
            class_basename(static::class),
            function (PropertiesBuilder $builder) {
                $builder->body('place_id')->string()->example('713fb4d32d06149d1b66f3c7a97a8efcd22b9c73')->required();
                $builder->body('desription')->string()->example('123 Fake Street, Adelaide SA 5000')->required();
            }
        );
    }
}
