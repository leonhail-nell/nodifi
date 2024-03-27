<?php

declare(strict_types=1);

namespace App\Data;

use App\Models\Application as Models;
use Illuminate\Support\Str;

class PersonData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public string $mobile,
        public string $phone,
    ) {
    }

    public static function fromPerson(Models\Person $person): self
    {
        return new static(
            id: $person->id,
            name: $person->fullname() ?: '',
            mobile: Str::of($person->mobile_phone)->toMobileNumber()->toString() ?: 'N/A',
            phone: Str::of($person->other_phone)->toString() ?: 'N/A',
        );
    }

    public static function fromPaygEmployment(Models\Employment $employment): self
    {
        return new static(
            id: $employment->person->id,
            name: $employment->employment_contact_person ?: 'N/A',
            mobile: Str::of($employment->contact_person_direct_mobile)->toMobileNumber()->toString() ?: 'N/A',
            phone: Str::of($employment->employment_contact_phone)->toAustralianPhoneNumber(disallowMobile: false)->toString() ?: 'N/A',
        );
    }

    public static function fromSelfEmployment(Models\Employment $employment): self
    {
        return new static(
            id: $employment->person->id,
            name: $employment->person?->fullname() ?: 'N/A',
            mobile: Str::of($employment->person?->mobile_phone)->toString() ?: 'N/A',
            phone: Str::of($employment->person?->other_phone)->toString() ?: 'N/A',
        );
    }
}
