<?php

declare(strict_types=1);

namespace App\MyCRM\Data\Contacts\Entities;

use App\MyCRM\Data;
use App\MyCRM\Data\AddressData;
use App\MyCRM\Enums\EntityType;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

final class EntityContactData extends Data
{
    /**
     * @param  \App\MyCRM\Data\AddressData[]  $addresses
     */
    public function __construct(
        public int $id,
        public EntityType $type,
        public string $businessNumber,
        public string $companyNumber,
        public string $name,
        public string $companyName,
        public string $industryCode,
        public array $addresses,
        public ?CarbonInterface $dateIncorporated,
        public ?CarbonInterface $businessStartDate,
        public string $notes,
    ) {}

    public static function fromArray(array $parameters): static
    {
        return new self(
            id: $parameters['entityId'],
            type: EntityType::from($parameters['type'] ?? ''),
            businessNumber: $parameters['businessNumber'] ?? '',
            companyNumber: $parameters['companyNumber'] ?? '',
            name: $parameters['name'] ?? '',
            companyName: $parameters['companyName'] ?? '',
            industryCode: $parameters['industryCode'] ?? '',
            addresses: array_map(AddressData::fromArray(...), $parameters['addresses'] ?? []),
            dateIncorporated: ($date = $parameters['dateIncorporated'] ?? '') ? CarbonImmutable::parse($date) : null,
            businessStartDate: ($date = $parameters['businessStartDate'] ?? '') ? CarbonImmutable::parse($date) : null,
            notes: $parameters['notes'] ?? '',
        );
    }
}
