<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\ApplicationForms\People\Data\Responses\DependantsData;
use App\Data\Data;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Gender;
use App\Nodifi\Enum\Values\MaritalStatus;
use DateTimeImmutable;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PersonalDetailsData extends Data
{
    public function __construct(
        public ?string $name,
        public ?string $mobileNumber,
        public ?string $otherPhone,
        public ?string $email,
        public ?DateTimeImmutable $dateOfBirth,
        public ?Gender $gender,
        public ?MaritalStatus $maritalStatus,
        public ?DependantsData $dependants,
    ) {}

    public static function fromPerson(Person $person): self
    {
        return new self(
            name: $person->display_name,
            mobileNumber: $person->mobile_phone,
            otherPhone: $person->other_phone,
            email: $person->email,
            dateOfBirth: $person->date_of_birth,
            gender: Gender::whenFilled($person->gender),
            maritalStatus: MaritalStatus::whenFilled($person->marital_status),
            dependants: DependantsData::from($person),
        );
    }
}
