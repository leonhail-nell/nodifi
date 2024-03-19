<?php

declare(strict_types=1);

namespace App\Data\Leads;

use App\Data\Data;
use App\Models\Application\Lead;

class LeadPerson extends Data
{
    public function __construct(
        public string $firstName,
        public string $lastName,
        public ?string $mobile = null,
        public ?string $phone = null,
        public ?string $email = null,
        public ?string $middleName = null,
    ) {
    }

    public static function fromLead(Lead $lead): static
    {
        return new static(
            firstName: $lead->person_1_first_name,
            middleName: $lead->person_1_middle_name,
            lastName: $lead->person_1_last_name,
            email: $lead->person_1_email,
            mobile: $lead->person_1_mobile,
            phone: $lead->person_1_other_phone,
        );
    }
}
