<?php

declare(strict_types=1);

namespace App\Google\Data;

use App\Data\Data;
use App\OpenApi\Builders\PropertiesBuilder;
use App\OpenApi\OpenApi;
use App\OpenApi\Values\Schema;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class AutocompleteAddress extends Data
{
    public function __construct(
        public string $id,
        public ?string $unitNumber,
        public ?string $streetNumber,
        public ?string $streetName,
        public ?string $streetType,
        public ?string $suburb,
        public ?string $state,
        public ?string $postcode,
        public ?string $country,
        public ?string $countryCode,
        public ?string $fullAddress,
    ) {
    }

    public static function fromPlace(Place $place): self
    {
        return new self(
            id: $place->id,
            unitNumber: $place->component('subpremise')?->longText,
            streetNumber: $place->streetNumber(),
            streetName: $place->streetName(),
            streetType: $place->streetType(),
            suburb: $place->suburb(),
            state: $place->component('administrative_area_level_1')?->longText,
            postcode: $place->component('postal_code')?->longText,
            country: $place->component('country')?->longText,
            countryCode: $place->component('country')?->shortText,
            fullAddress: $place->formattedAddress,
        );
    }

    public static function openApiSchema(): Schema
    {
        return OpenApi::schema(
            class_basename(static::class),
            function (PropertiesBuilder $builder) {
                $builder->body('id')->example('713fb4d32d06149d1b66f3c7a97a8efcd22b9c73')->required();
                $builder->body('unitNumber')->example('56');
                $builder->body('streetNumber')->example('123');
                $builder->body('streetName')->example('Fake');
                $builder->body('streetType')->example('Street');
                $builder->body('suburb')->example('Adelaide');
                $builder->body('state')->example('South Australia');
                $builder->body('postcode')->example('5000');
                $builder->body('country')->example('Australia');
                $builder->body('countryCode')->example('AU');
                $builder->body('fullAddress')->example('123 Fake Street, Adelaide SA 5000');
                $builder->resolve(static::class);
            }
        );
    }
}
