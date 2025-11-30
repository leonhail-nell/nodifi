<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Data\Responses;

use App\ApplicationForms\Data\Responses\AddressData;
use App\Data\Data;
use App\Models\Application\Person;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PersonalDetailsData extends Data
{
    public function __construct(
        public string $firstName,
        public string $middleName,
        public string $lastName,
        public string $fullName,
        public string $phone,
        public string $email,
        public ?AddressData $address,
        public bool $isSoleTrader,
    ) {}

    public static function fromPerson(Person $person): self
    {
        return new static(
            firstName: $person->first_name ?: '',
            middleName: $person->middle_name ?: '',
            lastName: $person->last_name ?: '',
            fullName: $person->name ?: sprintf('Person %s', $person->id),
            phone: $person->mobile_phone ?: '',
            email: $person->email ?: '',
            address: AddressData::tryFrom($person->current_address),
            isSoleTrader: $person->is_sole_trader,
        );
    }
}
