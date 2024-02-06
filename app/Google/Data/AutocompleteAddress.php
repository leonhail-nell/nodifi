<?php

declare(strict_types=1);

namespace App\Google\Data;

use App\Data\Data;
use App\OpenApi\Builders\PropertiesBuilder;
use App\OpenApi\OpenApi;
use App\OpenApi\Values\Schema;

class AutocompleteAddress extends Data
{
    public function __construct(
        public string $id,
        public ?string $streetNumber,
        public ?string $streetName,
        public ?string $streetType,
        public ?string $suburb,
        public ?string $state,
        public ?string $postcode,
        public ?string $country,
        public ?string $fullAddress,
    ) {
    }

    public static function fromPlace(Place $place): self
    {
        return new self(
            id: $place->id,
            streetNumber: $place->streetNumber(),
            streetName: $place->streetName(),
            streetType: $place->streetType(),
            suburb: $place->suburb(),
            state: $place->component('administrative_area_level_1')?->longText,
            postcode: $place->component('postal_code')?->longText,
            country: $place->component('country')?->longText,
            fullAddress: $place->formattedAddress,
        );
    }

    public static function openApiSchema(): Schema
    {
        return OpenApi::schema(
            class_basename(static::class),
            function (PropertiesBuilder $builder) {
                $builder->body('id')->string()->example('713fb4d32d06149d1b66f3c7a97a8efcd22b9c73')->required();
                $builder->body('streetNumber')->string()->example('123');
                $builder->body('streetName')->string()->example('Fake');
                $builder->body('streetType')->string()->example('Street');
                $builder->body('suburb')->string()->example('Adelaide');
                $builder->body('state')->string()->example('South Australia');
                $builder->body('postcode')->string()->example('5000');
                $builder->body('country')->string()->example('Australia');
                $builder->body('fullAddress')->string()->example('123 Fake Street, Adelaide SA 5000');
            }
        );
    }
}
