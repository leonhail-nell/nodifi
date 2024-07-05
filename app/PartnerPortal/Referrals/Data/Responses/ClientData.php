<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Data\Responses;

use App\Data\Data;
use App\Models\Application\Lead;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ClientData extends Data
{
    public function __construct(
        public string $firstName,
        public string $lastName,
        public string $mobile,
        public string $phone,
        public string $email,
        public string $middleName,
        public string $fullName,
    ) {
    }

    public static function fromLead(Lead $lead): self
    {
        return new static(
            firstName: $lead->person_1_first_name ?: '',
            middleName: $lead->person_1_middle_name ?: '',
            lastName: $lead->person_1_last_name ?: '',
            email: $lead->person_1_email ?: '',
            mobile: $lead->person_1_mobile ?: '',
            phone: $lead->person_1_other_phone ?: '',
            fullName: $lead->leadName ?: '',
        );
    }
}
