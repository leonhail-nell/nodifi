<?php

declare(strict_types=1);

namespace App\Leads\Data;

use App\Data\Data;

class IntroducerData extends Data
{
    public function __construct(
        public ?string $firstName,
        public ?string $lastName,
        public ?string $email,
        public ?string $phone,
        public ?string $businessName,
        public ?string $businessAbn,
    ) {}
}
