<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Data\Responses;

use App\Data\Data;
use App\Models\Application\Application;
use App\Models\Application\Lead;
use App\Models\Application\Person;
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
    ) {}

    public static function fromLead(Lead $lead): self
    {
        return new self(
            firstName: $lead->person_1_first_name ?: '',
            middleName: $lead->person_1_middle_name ?: '',
            lastName: $lead->person_1_last_name ?: '',
            email: $lead->person_1_email ?: '',
            mobile: $lead->person_1_mobile ?: '',
            phone: $lead->person_1_other_phone ?: '',
            fullName: $lead->leadName ?: '',
        );
    }

    public static function fromPerson(Person $person): self
    {
        return new self(
            firstName: $person->first_name ?: '',
            middleName: $person->middle_name ?: '',
            lastName: $person->last_name ?: '',
            email: $person->email ?: '',
            mobile: $person->mobile_phone ?: '',
            phone: $person->other_phone ?: '',
            fullName: $person->fullname() ?: '',
        );
    }

    public static function fromApplication(Application $application): self
    {
        return match (true) {
            filled($lead = $application->lead) => self::fromLead($lead),
            filled($primary = $application->primaryApplicant()) => self::fromPerson($primary),
            default => new self(
                firstName: '',
                middleName: '',
                lastName: '',
                email: '',
                mobile: '',
                phone: '',
                fullName: $application->name ?: sprintf('Application %s', $application->id),
            ),
        };
    }
}
