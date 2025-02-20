<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Data\Responses;

use App\Data\Data;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Country;
use DateTimeImmutable;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PassportData extends Data
{
    public function __construct(
        public string $number,
        public ?Country $countryOfIssue,
        public ?DateTimeImmutable $issueDate,
        public ?DateTimeImmutable $expiryDate,
        public bool $hasPassportInformation,
    ) {}

    public static function fromPerson(Person $person): self
    {
        return new self(
            number: $person->passport_number ?: '',
            countryOfIssue: $person->passport_country_of_issue,
            issueDate: $person->passport_issue_date,
            expiryDate: $person->passport_expiry,
            hasPassportInformation: $person->isPassportPopulated(),
        );
    }
}
