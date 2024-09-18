<?php

declare(strict_types=1);

namespace App\Leads\Data;

use App\Data\Data;
use App\Models\Application\Lead;

class PersonData extends Data
{
    public function __construct(
        public string $firstName,
        public string $lastName,
        public ?string $mobile = null,
        public ?string $phone = null,
        public ?string $email = null,
        public ?string $middleName = null,
    ) {}

    public static function fromLead(Lead $lead): self
    {
        return new self(
            firstName: $lead->person_1_first_name ?? 'Person',
            lastName: $lead->person_1_last_name ?? 'Person',
            mobile: $lead->person_1_mobile,
            phone: $lead->person_1_other_phone,
            email: $lead->person_1_email,
            middleName: $lead->person_1_middle_name,
        );
    }
}
