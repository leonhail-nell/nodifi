<?php

declare(strict_types=1);

namespace App\MyCRM\Data\Contacts\Entities;

use App\MyCRM\Data;
use App\MyCRM\Enums\EntityType;
use App\Salesforce\Data\AccountData;

final class CreateEntityData extends Data
{
    /**
     * @param  \App\MyCRM\Data\AddressData[]  $addresses
     */
    public function __construct(
        public EntityType $type,
        public ?string $businessNumber,
        public ?string $companyNumber,
        public ?string $name,
        public ?string $companyName,
        public ?string $industryCode,
        public ?string $email,
        public ?string $phoneNumber,
        public ?string $notes,
        public int $allocatedAdviserId,
        public array $addresses,
    ) {}

    public static function fromNodifiCrm(AccountData $data): static
    {
        return new self(
            type: EntityType::fromNodifiCrm($data->entityType),
            businessNumber: null,
            companyNumber: null,
            name: $data->name,
            companyName: $data->companyName,
            industryCode: null,
            email: $data->email,
            phoneNumber: $data->phone,
            notes: null,
            allocatedAdviserId: 0,
            addresses: []
        );
    }

    public function withAdviserId(int $adviserId): static
    {
        return tap(clone $this, function (CreateEntityData $data) use ($adviserId) {
            $data->allocatedAdviserId = $adviserId;
        });
    }
}
