<?php

declare(strict_types=1);

namespace App\Data;

use App\Models\Application\Employment;
use Illuminate\Support\Str;

class Person extends Data
{
    public function __construct(
        public string $name,
        public string $mobile,
        public string $phone,
    ) {
    }

    public static function fromPaygEmployment(Employment $employment): self
    {
        return new static(
            name: $employment->employment_contact_person ?: 'N/A',
            mobile: Str::of($employment->contact_person_direct_mobile)->toMobileNumber()->toString() ?: 'N/A',
            phone: Str::of($employment->employment_contact_phone)->toAustralianPhoneNumber(disallowMobile: false)->toString() ?: 'N/A',
        );
    }

    public static function fromSelfEmployment(Employment $employment): self
    {
        return new static(
            name: $employment->person?->fullname() ?: 'N/A',
            mobile: Str::of($employment->person?->mobile_phone)->toString() ?: 'N/A',
            phone: Str::of($employment->person?->other_phone)->toString() ?: 'N/A',
        );
    }
}
