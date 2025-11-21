<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Data\Responses;

use App\Data\Data;
use App\Data\KindData;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\Gender;
use App\Nodifi\Enum\Values\MaritalStatus;
use DateTimeImmutable;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Str;

#[TypeScript]
class PersonalDetailsData extends Data
{
    public function __construct(
        public string $firstName,
        public string $middleName,
        public string $lastName,
        public string $otherFirstName,
        public string $otherMiddleName,
        public string $otherLastName,
        public bool $isSoleTrader,
        public bool $knownByPreviousName,
        public ?DateTimeImmutable $dateOfBirth,
        public string $phone,
        public string $otherPhone,
        public string $email,
        public ?Gender $gender,
        public ?MaritalStatus $maritalStatus,
        public ?KindData $employmentType,
        public ?DateTimeImmutable $employmentStartDate,
        public ?EmploymentJobStatus $employmentJobStatus,
    ) {}

    public static function fromPerson(Person $person): self
    {
        $income = $person->currentIncome();

        return new self(
            firstName: $person->first_name ?: '',
            middleName: $person->middle_name ?: '',
            lastName: $person->last_name ?: '',
            otherFirstName: $person->other_first_name ?: '',
            otherMiddleName: $person->other_middle_name ?: '',
            otherLastName: $person->other_last_name ?: '',
            isSoleTrader: $person->is_sole_trader ?: false,
            knownByPreviousName: $person->hasOtherName(),
            dateOfBirth: $person->date_of_birth,
            phone: Str::of($person->mobile_phone ?: '')->toPhoneNumber()->toString(),
            otherPhone: Str::of($person->other_phone ?: '')->toPhoneNumber()->toString(),
            email: $person->email ?: '',
            gender: Gender::whenFilled($person->gender),
            maritalStatus: MaritalStatus::whenFilled($person->marital_status),
            employmentType: KindData::tryFrom($income?->kind),
            employmentStartDate: $income?->start_date,
            employmentJobStatus: EmploymentJobStatus::whenFilled($income?->employment_job_status)
        );
    }
}
