<?php

declare(strict_types=1);

namespace App\MyCRM\Data;

use App\MyCRM\Data;
use App\MyCRM\Enums\AddressType;
use App\MyCRM\Enums\LivingArrangementType;
use App\MyCRM\Enums\StateShortName;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use Symfony\Component\Serializer\Attribute\Context;
use Symfony\Component\Serializer\Normalizer\DateTimeNormalizer;

final class AddressData extends Data
{
    public function __construct(
        public string $streetNumber,
        public string $streetName,
        public string $streetType,
        public string $subLocality,
        public ?StateShortName $stateShortName,
        public string $postalCode,
        public ?AddressType $addressType,
        public bool $useAsPostalAddress,
        #[Context([DateTimeNormalizer::FORMAT_KEY => 'Y-m-d'])]
        public ?CarbonInterface $startDate,
        #[Context([DateTimeNormalizer::FORMAT_KEY => 'Y-m-d'])]
        public ?CarbonInterface $endDate,
        public ?LivingArrangementType $livingArrangementType,
    ) {}

    public static function fromArray(array $parameters): static
    {
        return new self(
            streetNumber: $parameters['streetNumber'] ?? '',
            streetName: $parameters['streetName'] ?? '',
            streetType: $parameters['streetType'] ?? '',
            subLocality: $parameters['subLocality'] ?? '',
            stateShortName: StateShortName::tryFrom($parameters['stateShortName'] ?? ''),
            postalCode: $parameters['postalCode'] ?? '',
            addressType: AddressType::tryFrom($parameters['addressType'] ?? ''),
            useAsPostalAddress: (bool) ($parameters['useAsPostalAddress'] ?? false),
            startDate: ($date = $parameters['startDate'] ?? '') ? Date::parse($parameters['startDate']) : null,
            endDate: ($date = $parameters['endDate'] ?? '') ? Date::parse($date) : null,
            livingArrangementType: LivingArrangementType::tryFrom($parameters['livingArrangementType'] ?? ''),
        );
    }
}
