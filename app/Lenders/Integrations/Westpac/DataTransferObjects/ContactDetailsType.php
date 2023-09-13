<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Models\Application\Business;
use App\Models\Application\Person;

final class ContactDetailsType extends DataTransferObject
{
    public ?FixedPhoneType $homePhone;

    public ?FixedPhoneType $workPhone;

    public ?FixedPhoneType $homeFax;

    public ?FixedPhoneType $workFax;

    public ?MobilePhoneType $mobilePhone;

    public ?EmailType $email;

    public ?AddressesType $addresses;

    public static function fromBusinessPerson(Person $person): self
    {
        return new self([
            'workPhone' => $person->other_phone ? FixedPhoneType::fromPhone($person->other_phone) : null,
            'mobilePhone' => $person->mobile_phone ? MobilePhoneType::fromPhone($person->mobile_phone) : null,
            'email' => $person->email ? EmailType::fromPerson($person) : null,
            'addresses' => $person->occupancies->isNotEmpty() ? AddressesType::fromPerson($person) : null,
        ]);
    }

    public static function fromPerson(Person $person): self
    {
        return new self([
            'homePhone' => $person->other_phone ? FixedPhoneType::fromPhone($person->other_phone) : null,
            'mobilePhone' => $person->mobile_phone ? MobilePhoneType::fromPhone($person->mobile_phone) : null,
            'email' => $person->email ? EmailType::fromPerson($person) : null,
            'addresses' => $person->occupancies->isNotEmpty() ? AddressesType::fromPerson($person) : null,
        ]);
    }

    public static function fromBusiness(Business $business): self
    {
        /** @var \App\Models\Application\Person|null */
        $director = $business->directors->first()?->child;

        return new self([
            'workPhone' => filled($phone = $business->business_phone_number ?: $director?->other_phone)
                ? FixedPhoneType::fromPhone($phone)
                : null,
            'mobilePhone' => $director?->mobile_phone ? MobilePhoneType::fromPhone($director->mobile_phone) : null,
            'email' => $director?->email ? EmailType::fromPerson($director) : null,
            'addresses' => $business->addresses->isNotEmpty() ? AddressesType::fromBusiness($business) : null,
        ]);
    }

    public function toArray(): array
    {
        return array_filter(parent::toArray());
    }
}
