<?php

declare(strict_types=1);

namespace App\MyCRM\Data\Contacts\Entities;

use App\MyCRM\Data;
use App\MyCRM\Enums\EntityType;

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
}
