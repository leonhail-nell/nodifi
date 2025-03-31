<?php

declare(strict_types=1);

namespace App\MyCRM\Data\Contacts\Entities;

use App\MyCRM\Data;

final class UpdateEntityData extends Data
{
    public function __construct(
        public ?string $businessNumber,
        public ?string $companyNumber,
        public ?string $name,
        public ?string $companyName,
        public ?string $industryCode,
        public ?string $email,
        public ?string $phoneNumber,
        public ?string $notes,
    ) {}
}
