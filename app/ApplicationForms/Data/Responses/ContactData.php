<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Responses;

use App\ApplicationForms\Enums\ContactType;
use App\Data\Data;
use App\Models\Application\Person;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use stdClass;

#[TypeScript]
final class ContactData extends Data
{
    public function __construct(
        public string $id,
        public ContactType $contactType,
        public string $firstName,
        public string $lastName,
        public string $middleName,
        public string $email,
        public string $phone,
    ) {}

    public static function fromRow(stdClass $row): self
    {
        return new self(
            id: (string) $row->id,
            contactType: ContactType::from($row->contact_type),
            firstName: $row->first_name ?? '',
            lastName: $row->last_name ?? '',
            middleName: $row->middle_name ?? '',
            email: $row->email ?? '',
            phone: $row->phone ?? '',
        );
    }

    public static function fromPerson(Person $person): self
    {
        return new self(
            id: (string) $person->id,
            contactType: ContactType::Person,
            firstName: $person->first_name ?? '',
            lastName: $person->last_name ?? '',
            middleName: $person->middle_name ?? '',
            email: $person->email ?? '',
            phone: $person->mobile_phone ?? '',
        );
    }
}
